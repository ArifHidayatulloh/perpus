<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add new columns
        Schema::table('books', function (Blueprint $table) {
            $table->string('jenis')->nullable()->after('judul');
            $table->json('kelas')->nullable()->after('kategori');
        });

        // Migrate existing kategori into kelas (if present)
        try {
            $books = DB::table('books')->select('id','kategori')->get();
            foreach ($books as $b) {
                if ($b->kategori) {
                    // store as array containing the kategori value
                    DB::table('books')->where('id', $b->id)->update(['kelas' => json_encode([$b->kategori])]);
                }
            }
        } catch (\Exception $e) {
            // ignore if table not exists or column missing during early migrations
        }

        // Drop kategori column if exists
        Schema::table('books', function (Blueprint $table) {
            if (Schema::hasColumn('books', 'kategori')) {
                $table->dropColumn('kategori');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->enum('kategori', ['X','XI','XII'])->nullable()->after('tahun_terbit');
            if (Schema::hasColumn('books', 'kelas')) {
                $table->dropColumn('kelas');
            }
            if (Schema::hasColumn('books', 'jenis')) {
                $table->dropColumn('jenis');
            }
        });
    }
};
