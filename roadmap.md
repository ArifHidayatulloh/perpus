# Roadmap Pengembangan Sistem Perpustakaan Sekolah
## Laravel 10 + Tailwind CSS

---

## TECH STACK

### Backend:
- **Framework**: Laravel 10.x
- **PHP**: 8.1+
- **Database**: MySQL 8.0+
- **Authentication**: Laravel Sanctum (untuk API)
- **Queue**: Laravel Queue (untuk email)

### Frontend:
- **CSS Framework**: Tailwind CSS 3.x
- **JavaScript**: Alpine.js 3.x (untuk interaktivitas ringan)
- **Template Engine**: Blade (Laravel)
- **Icons**: Heroicons / Lucide Icons
- **Charts**: Chart.js / ApexCharts

### Additional Tools:
- **PDF Generation**: Laravel DomPDF / Snappy (wkhtmltopdf)
- **Excel Export**: Laravel Excel (Maatwebsite)
- **Email**: Laravel Mail + Mailtrap (dev) / SMTP (production)
- **Virtual Keyboard**: simple-keyboard.js

### Development Tools:
- **Package Manager**: Composer (PHP) + NPM (JS)
- **Build Tool**: Vite (Laravel default)
- **Version Control**: Git
- **Local Dev**: Laravel Sail / Laragon / XAMPP

---

## PROJECT TIMELINE: 8 MINGGU

```
Week 1-2: Phase 1 (Setup & Foundation)
Week 3-4: Phase 2 (Kiosk Mode - Siswa)
Week 5-6: Phase 3 (Admin Panel)
Week 7: Phase 4 (Reports & Advanced Features)
Week 8: Phase 5 (Testing & Deployment)
```

---

# PHASE 1: SETUP & FOUNDATION
**Durasi: 2 Minggu (Week 1-2)**

## Week 1: Environment & Database Setup

### Day 1-2: Project Initialization

#### 1. Install Laravel
```bash
# Install Laravel 10 via Composer
composer create-project laravel/laravel perpustakaan-sekolah "10.*"
cd perpustakaan-sekolah

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate
```

#### 2. Configure Database
```env
# .env configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan_db
DB_USERNAME=root
DB_PASSWORD=

APP_NAME="Perpustakaan SMA"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000
```

#### 3. Install Tailwind CSS
```bash
# Install Tailwind CSS
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p

# Install Alpine.js
npm install alpinejs

# Install additional packages
npm install @heroicons/vue chart.js simple-keyboard
```

**tailwind.config.js:**
```javascript
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        primary: '#2563eb',
        secondary: '#10b981',
      }
    },
  },
  plugins: [],
}
```

**resources/css/app.css:**
```css
@tailwind base;
@tailwind components;
@tailwind utilities;

/* Custom styles */
@layer components {
  .btn-primary {
    @apply bg-primary text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition;
  }
  
  .btn-secondary {
    @apply bg-secondary text-white px-6 py-3 rounded-lg hover:bg-green-700 transition;
  }
}
```

**resources/js/app.js:**
```javascript
import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// Auto-reset kiosk after idle
let idleTimer;
const IDLE_TIME = 30000; // 30 seconds

function resetIdleTimer() {
    clearTimeout(idleTimer);
    idleTimer = setTimeout(() => {
        if (window.location.pathname !== '/') {
            window.location.href = '/';
        }
    }, IDLE_TIME);
}

document.addEventListener('click', resetIdleTimer);
document.addEventListener('touchstart', resetIdleTimer);
resetIdleTimer();
```

#### 4. Build Assets
```bash
npm run dev
# Atau untuk production
npm run build
```

---

### Day 3-5: Database Design & Migrations

#### 1. Create Migrations

```bash
# Create migration files
php artisan make:migration create_admins_table
php artisan make:migration create_books_table
php artisan make:migration create_guest_books_table
php artisan make:migration create_loans_table
php artisan make:migration create_fines_table
```

#### 2. Define Migration Schemas

**database/migrations/xxxx_create_admins_table.php:**
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->string('nama_lengkap', 100);
            $table->enum('role', ['admin', 'superadmin'])->default('admin');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
```

**database/migrations/xxxx_create_books_table.php:**
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('kode_buku', 20)->unique();
            $table->string('judul', 200);
            $table->string('penerbit', 100);
            $table->year('tahun_terbit');
            $table->enum('kategori', ['X', 'XI', 'XII']);
            $table->integer('stok_total')->default(0);
            $table->integer('stok_tersedia')->default(0);
            $table->text('deskripsi')->nullable();
            $table->string('cover_image')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
```

**database/migrations/xxxx_create_guest_books_table.php:**
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guest_books', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap', 100);
            $table->string('nis', 20);
            $table->string('kelas', 20);
            $table->string('no_hp', 15);
            $table->string('email', 100);
            $table->enum('aktivitas', ['Baca Buku', 'Pinjam Buku', 'Moving Class']);
            $table->foreignId('book_id')->nullable()->constrained('books')->nullOnDelete();
            $table->date('tanggal');
            $table->time('waktu');
            $table->timestamps();
            
            $table->index(['tanggal', 'aktivitas']);
            $table->index('nis');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_books');
    }
};
```

**database/migrations/xxxx_create_loans_table.php:**
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_peminjaman', 30)->unique();
            $table->string('nama_lengkap', 100);
            $table->string('nis', 20);
            $table->string('kelas', 20);
            $table->string('no_hp', 15);
            $table->string('email', 100);
            $table->foreignId('book_id')->constrained('books');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');
            $table->date('tanggal_dikembalikan')->nullable();
            $table->enum('status', ['Dipinjam', 'Dikembalikan'])->default('Dipinjam');
            $table->integer('hari_terlambat')->default(0);
            $table->decimal('denda', 10, 2)->default(0);
            $table->foreignId('admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamps();
            
            $table->index(['status', 'tanggal_kembali']);
            $table->index('nis');
            $table->index('kode_peminjaman');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
```

**database/migrations/xxxx_create_fines_table.php:**
```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fines', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kwitansi', 30)->unique();
            $table->foreignId('loan_id')->constrained('loans');
            $table->string('nama_siswa', 100);
            $table->string('nis', 20);
            $table->decimal('jumlah_denda', 10, 2);
            $table->enum('status_bayar', ['Belum', 'Lunas'])->default('Belum');
            $table->date('tanggal_bayar')->nullable();
            $table->foreignId('admin_id')->constrained('admins');
            $table->timestamps();
            
            $table->index('status_bayar');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fines');
    }
};
```

#### 3. Run Migrations
```bash
php artisan migrate
```

---

### Day 6-7: Models & Seeders

#### 1. Create Models

```bash
php artisan make:model Admin
php artisan make:model Book
php artisan make:model GuestBook
php artisan make:model Loan
php artisan make:model Fine
```

**app/Models/Admin.php:**
```php
<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable
{
    use HasApiTokens, HasFactory;

    protected $fillable = [
        'username',
        'password',
        'nama_lengkap',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];
}
```

**app/Models/Book.php:**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_buku',
        'judul',
        'penerbit',
        'tahun_terbit',
        'kategori',
        'stok_total',
        'stok_tersedia',
        'deskripsi',
        'cover_image',
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function guestBooks()
    {
        return $this->hasMany(GuestBook::class);
    }

    public function isAvailable()
    {
        return $this->stok_tersedia > 0;
    }
}
```

**app/Models/GuestBook.php:**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuestBook extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lengkap',
        'nis',
        'kelas',
        'no_hp',
        'email',
        'aktivitas',
        'book_id',
        'tanggal',
        'waktu',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'waktu' => 'datetime:H:i',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
```

**app/Models/Loan.php:**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_peminjaman',
        'nama_lengkap',
        'nis',
        'kelas',
        'no_hp',
        'email',
        'book_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'tanggal_dikembalikan',
        'status',
        'hari_terlambat',
        'denda',
        'admin_id',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
        'tanggal_dikembalikan' => 'date',
        'denda' => 'decimal:2',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function fine()
    {
        return $this->hasOne(Fine::class);
    }

    public function isOverdue()
    {
        return $this->status === 'Dipinjam' && now()->greaterThan($this->tanggal_kembali);
    }

    public function calculateFine()
    {
        if (!$this->isOverdue()) {
            return 0;
        }

        $daysLate = now()->diffInDays($this->tanggal_kembali);
        $finePerDay = config('library.fine_per_day', 1000);
        
        return $daysLate * $finePerDay;
    }
}
```

**app/Models/Fine.php:**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_kwitansi',
        'loan_id',
        'nama_siswa',
        'nis',
        'jumlah_denda',
        'status_bayar',
        'tanggal_bayar',
        'admin_id',
    ];

    protected $casts = [
        'jumlah_denda' => 'decimal:2',
        'tanggal_bayar' => 'date',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
```

#### 2. Create Config File

**config/library.php:**
```php
<?php

return [
    'fine_per_day' => env('FINE_PER_DAY', 1000),
    'max_loan_days' => env('MAX_LOAN_DAYS', 7),
    'max_loans_per_student' => env('MAX_LOANS_PER_STUDENT', 3),
    'school_name' => env('SCHOOL_NAME', 'SMA Negeri 1'),
];
```

#### 3. Create Seeders

```bash
php artisan make:seeder AdminSeeder
php artisan make:seeder BookSeeder
```

**database/seeders/AdminSeeder.php:**
```php
<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'username' => 'admin',
            'password' => bcrypt('admin123'),
            'nama_lengkap' => 'Administrator',
            'role' => 'superadmin',
        ]);

        Admin::create([
            'username' => 'petugas',
            'password' => bcrypt('petugas123'),
            'nama_lengkap' => 'Petugas Perpustakaan',
            'role' => 'admin',
        ]);
    }
}
```

**database/seeders/BookSeeder.php:**
```php
<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            // Kelas X
            ['kode_buku' => 'BK-001', 'judul' => 'Fisika untuk SMA Kelas X', 'penerbit' => 'Erlangga', 'tahun_terbit' => 2023, 'kategori' => 'X', 'stok_total' => 10, 'stok_tersedia' => 10],
            ['kode_buku' => 'BK-002', 'judul' => 'Matematika Kelas X', 'penerbit' => 'Gramedia', 'tahun_terbit' => 2023, 'kategori' => 'X', 'stok_total' => 15, 'stok_tersedia' => 15],
            ['kode_buku' => 'BK-003', 'judul' => 'Biologi SMA Kelas X', 'penerbit' => 'Erlangga', 'tahun_terbit' => 2024, 'kategori' => 'X', 'stok_total' => 12, 'stok_tersedia' => 12],
            
            // Kelas XI
            ['kode_buku' => 'BK-045', 'judul' => 'Matematika Lanjut XI IPA', 'penerbit' => 'Gramedia', 'tahun_terbit' => 2024, 'kategori' => 'XI', 'stok_total' => 8, 'stok_tersedia' => 8],
            ['kode_buku' => 'BK-046', 'judul' => 'Kimia untuk SMA Kelas XI', 'penerbit' => 'Erlangga', 'tahun_terbit' => 2023, 'kategori' => 'XI', 'stok_total' => 10, 'stok_tersedia' => 10],
            
            // Kelas XII
            ['kode_buku' => 'BK-089', 'judul' => 'Sejarah Indonesia XII', 'penerbit' => 'Balai Pustaka', 'tahun_terbit' => 2023, 'kategori' => 'XII', 'stok_total' => 5, 'stok_tersedia' => 5],
            ['kode_buku' => 'BK-090', 'judul' => 'Bahasa Indonesia XII', 'penerbit' => 'Erlangga', 'tahun_terbit' => 2024, 'kategori' => 'XII', 'stok_total' => 7, 'stok_tersedia' => 7],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}
```

**database/seeders/DatabaseSeeder.php:**
```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            BookSeeder::class,
        ]);
    }
}
```

#### 4. Run Seeders
```bash
php artisan db:seed
```

---

## Week 2: Base Layout & Authentication

### Day 8-10: Layout & Components

#### 1. Create Base Layouts

**resources/views/layouts/app.blade.php:**
```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Perpustakaan') - {{ config('library.school_name') }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-50 antialiased">
    @yield('content')
    
    @stack('scripts')
</body>
</html>
```

**resources/views/layouts/kiosk.blade.php:**
```blade
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-500 to-purple-600">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <header class="text-center text-white mb-8">
            <h1 class="text-4xl font-bold mb-2">🏫 {{ config('library.school_name') }}</h1>
            <p class="text-xl">Perpustakaan Digital</p>
        </header>

        <!-- Main Content -->
        <main class="bg-white rounded-2xl shadow-2xl p-8 min-h-[600px]">
            @yield('kiosk-content')
        </main>

        <!-- Footer -->
        <footer class="text-center text-white mt-8">
            <p class="text-sm">&copy; {{ date('Y') }} {{ config('library.school_name') }}. All rights reserved.</p>
        </footer>
    </div>

    <!-- Admin Access Button -->
    <a href="{{ route('admin.login') }}" class="fixed bottom-4 right-4 bg-gray-800 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-700 transition">
        Admin
    </a>
</div>
@endsection
```

**resources/views/layouts/admin.blade.php:**
```blade
@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-gray-100">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg">
        <div class="p-6">
            <h2 class="text-2xl font-bold text-gray-800">Admin Panel</h2>
            <p class="text-sm text-gray-600">{{ config('library.school_name') }}</p>
        </div>

        <nav class="mt-6">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            <a href="{{ route('admin.books.index') }}" class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition {{ request()->routeIs('admin.books.*') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                Daftar Buku
            </a>

            <a href="{{ route('admin.loans.index') }}" class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition {{ request()->routeIs('admin.loans.*') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Pengembalian
            </a>

            <a href="{{ route('admin.reports.index') }}" class="flex items-center px-6 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-600 transition {{ request()->routeIs('admin.reports.*') ? 'bg-blue-50 text-blue-600 border-r-4 border-blue-600' : '' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                Laporan
            </a>
        </nav>

        <div class="absolute bottom-0 w-64 p-6">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 overflow-y-auto">
        <!-- Top Bar -->
        <header class="bg-white shadow-sm">
            <div class="px-8 py-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-semibold text-gray-800">@yield('page-title')</h1>
                    <div class="flex items-center">
                        <span class="text-sm text-gray-600 mr-2">{{ auth('admin')->user()->nama_lengkap }}</span>
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
                            {{ substr(auth('admin')->user()->nama_lengkap, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-8">
            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            @yield('admin-content')
        </main>
    </div>
</div>
@endsection
```

### Day 11-14: Authentication System

#### 1. Create Controllers

```bash
php artisan make:controller Admin/AuthController
```

**app/Http/Controllers/Admin/AuthController.php:**
```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('admin.login');
    }
}
```

#### 2. Configure Auth Guard

**config/auth.php:** (Tambahkan di guards dan providers)
```php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],
    
    'admin' => [
        'driver' => 'session',
        'provider' => 'admins',
    ],
],

'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => App\Models\User::class,
    ],
    
    'admins' => [
        'driver' => 'eloquent',
        'model' => App\Models\Admin::class,
    ],
],
```

#### 3. Create Middleware

```bash
php artisan make:middleware AdminAuthenticate
```

**app/Http/Middleware/AdminAuthenticate.php:**
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthenticate
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('admin')->check()) {
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
```

**app/Http/Kernel.php:** (Register middleware)
```php
protected $middlewareAliases = [
    // ... existing middleware
    'admin.auth' => \App\Http\Middleware\AdminAuthenticate::class,
];
```

#### 4. Create Login View

**resources/views/admin/auth/login.blade.php:**
```blade
@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-600 to-purple-700">
    <div class="max-w-md w-full bg-white rounded-xl shadow-2xl p-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Admin Panel</h1>
            <p class="text-gray-600">{{ config('library.school_name') }}</p>
        </div>

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf

            <div class="mb-4">
                <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                <input type="text" name="username" id="username" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('username') border-red-500 @enderror" 
                       value="{{ old('username') }}" 
                       required autofocus>
                @error('username')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <input type="password" name="password" id="password" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('password') border-red-500 @enderror" 
                       required>
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                Login
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('kiosk.home') }}" class="text-sm text-blue-600 hover:underline">
                ← Kembali ke Kiosk
            </a>
        </div>
    </div>
</div>
@endsection
```

#### 5. Setup Routes

**routes/web.php:**
```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;

// Kiosk Routes (Public)
Route::prefix('/')->name('kiosk.')->group(function () {
    Route::get('/', function () {
        return view('kiosk.home');
    })->name('home');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    // Auth Routes (Guest only)
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
    });

    // Protected Admin Routes
    Route::middleware('admin.auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');
    });
});
```

---

# PHASE 2: KIOSK MODE - FITUR SISWA
**Durasi: 2 Minggu (Week 3-4)**

## Week 3: Halaman Utama & Daftar Buku

### Day 15-17: Kiosk Home & Book List

#### 1. Create Controllers

```bash
php artisan make:controller Kiosk/HomeController
php artisan make:controller Kiosk/BookController
```

**app/Http/Controllers/Kiosk/HomeController.php:**
```php
<?php

namespace App\Http\Controllers\Kiosk;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        return view('kiosk.home');
    }
}
```

**app/Http/Controllers/Kiosk/BookController.php:**
```php
<?php

namespace App\Http\Controllers\Kiosk;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        // Filter by category
        if ($request->filled('kategori') && $request->kategori !== 'Semua') {
            $query->where('kategori', $request->kategori);
        }

        // Search by title
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $books = $query->orderBy('judul')->paginate(12);

        return view('kiosk.books.index', compact('books'));
    }

    public function show(Book $book)
    {
        return view('kiosk.books.show', compact('book'));
    }
}
```

#### 2. Create Views

**resources/views/kiosk/home.blade.php:**
```blade
@extends('layouts.kiosk')

@section('title', 'Beranda')

@section('kiosk-content')
<div class="text-center py-12">
    <h2 class="text-3xl font-bold text-gray-800 mb-4">Selamat Datang di Perpustakaan!</h2>
    <p class="text-gray-600 mb-12">Silakan pilih aktivitas Anda:</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
        <!-- Baca Buku -->
        <a href="{{ route('kiosk.books.index', ['aktivitas' => 'Baca Buku']) }}" 
           class="group bg-gradient-to-br from-blue-500 to-blue-600 p-8 rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition duration-300">
            <div class="text-white">
                <div class="text-6xl mb-4">📖</div>
                <h3 class="text-2xl font-bold mb-2">BACA BUKU</h3>
                <p class="text-blue-100">Membaca buku di perpustakaan</p>
            </div>
        </a>

        <!-- Pinjam Buku -->
        <a href="{{ route('kiosk.books.index', ['aktivitas' => 'Pinjam Buku']) }}" 
           class="group bg-gradient-to-br from-green-500 to-green-600 p-8 rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition duration-300">
            <div class="text-white">
                <div class="text-6xl mb-4">📚</div>
                <h3 class="text-2xl font-bold mb-2">PINJAM BUKU</h3>
                <p class="text-green-100">Meminjam buku untuk dibawa pulang</p>
            </div>
        </a>

        <!-- Moving Class -->
        <a href="{{ route('kiosk.guest-book.create', ['aktivitas' => 'Moving Class']) }}" 
           class="group bg-gradient-to-br from-purple-500 to-purple-600 p-8 rounded-2xl shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition duration-300">
            <div class="text-white">
                <div class="text-6xl mb-4">🚶</div>
                <h3 class="text-2xl font-bold mb-2">MOVING CLASS</h3>
                <p class="text-purple-100">Kegiatan moving class</p>
            </div>
        </a>
    </div>

    <p class="mt-12 text-gray-500 text-sm">
        Sentuh tombol untuk memulai
    </p>
</div>
@endsection
```

**resources/views/kiosk/books/index.blade.php:**
```blade
@extends('layouts.kiosk')

@section('title', 'Daftar Buku')

@section('kiosk-content')
<div class="mb-6">
    <a href="{{ route('kiosk.home') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
    </a>
</div>

<h2 class="text-3xl font-bold text-gray-800 mb-6">Daftar Buku</h2>

<!-- Filter & Search -->
<div class="bg-gray-50 p-6 rounded-lg mb-8">
    <form method="GET" action="{{ route('kiosk.books.index') }}" class="flex flex-col md:flex-row gap-4">
        <input type="hidden" name="aktivitas" value="{{ request('aktivitas') }}">
        
        <!-- Category Filter -->
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori Kelas</label>
            <div class="flex gap-2">
                <button type="submit" name="kategori" value="Semua" 
                        class="px-4 py-2 rounded-lg {{ !request('kategori') || request('kategori') === 'Semua' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border' }}">
                    Semua
                </button>
                <button type="submit" name="kategori" value="X" 
                        class="px-4 py-2 rounded-lg {{ request('kategori') === 'X' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border' }}">
                    Kelas X
                </button>
                <button type="submit" name="kategori" value="XI" 
                        class="px-4 py-2 rounded-lg {{ request('kategori') === 'XI' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border' }}">
                    Kelas XI
                </button>
                <button type="submit" name="kategori" value="XII" 
                        class="px-4 py-2 rounded-lg {{ request('kategori') === 'XII' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border' }}">
                    Kelas XII
                </button>
            </div>
        </div>

        <!-- Search -->
        <div class="flex-1">
            <label class="block text-sm font-medium text-gray-700 mb-2">Cari Judul Buku</label>
            <div class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Ketik judul buku..." 
                       class="flex-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    🔍 Cari
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Books Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($books as $book)
        <div class="bg-white border rounded-xl shadow-sm hover:shadow-md transition p-6">
            <div class="flex items-start justify-between mb-4">
                <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                    Kelas {{ $book->kategori }}
                </span>
                <span class="text-xs text-gray-500">{{ $book->kode_buku }}</span>
            </div>

            <h3 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2">{{ $book->judul }}</h3>
            <p class="text-sm text-gray-600 mb-1">{{ $book->penerbit }}</p>
            <p class="text-sm text-gray-500 mb-4">Tahun: {{ $book->tahun_terbit }}</p>

            <div class="flex items-center justify-between pt-4 border-t">
                <div>
                    @if($book->stok_tersedia > 0)
                        <span class="text-green-600 font-semibold">✓ Tersedia: {{ $book->stok_tersedia }}</span>
                    @else
                        <span class="text-red-600 font-semibold">✗ Stok Habis</span>
                    @endif
                </div>

                @if($book->stok_tersedia > 0)
                    <a href="{{ route('kiosk.guest-book.create', ['aktivitas' => request('aktivitas'), 'book_id' => $book->id]) }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium">
                        Pilih
                    </a>
                @else
                    <button disabled class="px-4 py-2 bg-gray-300 text-gray-500 rounded-lg cursor-not-allowed text-sm">
                        Tidak Tersedia
                    </button>
                @endif
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12">
            <div class="text-6xl mb-4">📚</div>
            <p class="text-gray-600">Tidak ada buku ditemukan</p>
        </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-8">
    {{ $books->links() }}
</div>
@endsection
```

### Day 18-21: Form Data Siswa & Guest Book

#### 1. Create Controllers

```bash
php artisan make:controller Kiosk/GuestBookController
```

**app/Http/Controllers/Kiosk/GuestBookController.php:**
```php
<?php

namespace App\Http\Controllers\Kiosk;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\GuestBook;
use Illuminate\Http\Request;

class GuestBookController extends Controller
{
    public function create(Request $request)
    {
        $aktivitas = $request->aktivitas;
        $book = null;

        if ($request->filled('book_id')) {
            $book = Book::findOrFail($request->book_id);
        }

        return view('kiosk.guest-book.create', compact('aktivitas', 'book'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'nis' => 'required|string|max:20',
            'kelas' => 'required|string|max:20',
            'no_hp' => 'required|string|max:15|regex:/^08[0-9]{8,11}$/',
            'email' => 'required|email|max:100',
            'aktivitas' => 'required|in:Baca Buku,Pinjam Buku,Moving Class',
            'book_id' => 'nullable|exists:books,id',
        ], [
            'no_hp.regex' => 'Nomor HP harus diawali 08 dan terdiri dari 10-13 digit',
        ]);

        $validated['tanggal'] = now()->toDateString();
        $validated['waktu'] = now()->toTimeString();

        // Create guest book entry
        $guestBook = GuestBook::create($validated);

        // If activity is "Pinjam Buku", redirect to loan process
        if ($validated['aktivitas'] === 'Pinjam Buku') {
            return redirect()->route('kiosk.loans.create', [
                'guest_book_id' => $guestBook->id,
                'book_id' => $validated['book_id'],
            ]);
        }

        // For other activities, show success message
        return redirect()->route('kiosk.guest-book.success', $guestBook->id);
    }

    public function success(GuestBook $guestBook)
    {
        return view('kiosk.guest-book.success', compact('guestBook'));
    }
}
```

#### 2. Create Views

**resources/views/kiosk/guest-book/create.blade.php:**
```blade
@extends('layouts.kiosk')

@section('title', 'Isi Data Diri')

@section('kiosk-content')
<div class="mb-6">
    <a href="{{ route('kiosk.home') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Kembali
    </a>
</div>

<h2 class="text-3xl font-bold text-gray-800 mb-2">Isi Data Diri</h2>
<p class="text-gray-600 mb-8">Aktivitas: <strong>{{ $aktivitas }}</strong></p>

@if($book)
<div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
    <h3 class="font-semibold text-gray-800 mb-2">Buku yang Dipilih:</h3>
    <p class="text-lg font-bold text-blue-600">📚 {{ $book->judul }}</p>
    <p class="text-sm text-gray-600">Kode: {{ $book->kode_buku }}</p>
</div>
@endif

<form method="POST" action="{{ route('kiosk.guest-book.store') }}" class="max-w-2xl mx-auto">
    @csrf
    <input type="hidden" name="aktivitas" value="{{ $aktivitas }}">
    @if($book)
        <input type="hidden" name="book_id" value="{{ $book->id }}">
    @endif

    <div class="space-y-6">
        <!-- Nama Lengkap -->
        <div>
            <label for="nama_lengkap" class="block text-sm font-medium text-gray-700 mb-2">
                Nama Lengkap <span class="text-red-500">*</span>
            </label>
            <input type="text" name="nama_lengkap" id="nama_lengkap" 
                   class="w-full px-4 py-3 text-lg border rounded-lg focus:ring-2 focus:ring-blue-500 @error('nama_lengkap') border-red-500 @enderror" 
                   value="{{ old('nama_lengkap') }}" required>
            @error('nama_lengkap')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- NIS -->
        <div>
            <label for="nis" class="block text-sm font-medium text-gray-700 mb-2">
                Nomor Induk Siswa (NIS) <span class="text-red-500">*</span>
            </label>
            <input type="text" name="nis" id="nis" 
                   class="w-full px-4 py-3 text-lg border rounded-lg focus:ring-2 focus:ring-blue-500 @error('nis') border-red-500 @enderror" 
                   value="{{ old('nis') }}" required>
            @error('nis')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Kelas -->
        <div>
            <label for="kelas" class="block text-sm font-medium text-gray-700 mb-2">
                Kelas <span class="text-red-500">*</span>
            </label>
            <select name="kelas" id="kelas" 
                    class="w-full px-4 py-3 text-lg border rounded-lg focus:ring-2 focus:ring-blue-500 @error('kelas') border-red-500 @enderror" 
                    required>
                <option value="">-- Pilih Kelas --</option>
                <optgroup label="Kelas X">
                    <option value="X MIPA 1">X MIPA 1</option>
                    <option value="X MIPA 2">X MIPA 2</option>
                    <option value="X IPS 1">X IPS 1</option>
                    <option value="X IPS 2">X IPS 2</option>
                </optgroup>
                <optgroup label="Kelas XI">
                    <option value="XI MIPA 1">XI MIPA 1</option>
                    <option value="XI MIPA 2">XI MIPA 2</option>
                    <option value="XI IPS 1">XI IPS 1</option>
                    <option value="XI IPS 2">XI IPS 2</option>
                </optgroup>
                <optgroup label="Kelas XII">
                    <option value="XII MIPA 1">XII MIPA 1</option>
                    <option value="XII MIPA 2">XII MIPA 2</option>
                    <option value="XII IPS 1">XII IPS 1</option>
                    <option value="XII IPS 2">XII IPS 2</option>
                </optgroup>
            </select>
            @error('kelas')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- No HP -->
        <div>
            <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-2">
                Nomor HP <span class="text-red-500">*</span>
            </label>
            <input type="tel" name="no_hp" id="no_hp" placeholder="08xxxxxxxxxx"
                   class="w-full px-4 py-3 text-lg border rounded-lg focus:ring-2 focus:ring-blue-500 @error('no_hp') border-red-500 @enderror" 
                   value="{{ old('no_hp') }}" required>
            @error('no_hp')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                Email <span class="text-red-500">*</span>
            </label>
            <input type="email" name="email" id="email" placeholder="nama@email.com"
                   class="w-full px-4 py-3 text-lg border rounded-lg focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror" 
                   value="{{ old('email') }}" required>
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="mt-8 flex gap-4">
        <a href="{{ route('kiosk.home') }}" class="flex-1 px-6 py-4 bg-gray-300 text-gray-700 rounded-lg text-center font-semibold hover:bg-gray-400 transition">
            Batal
        </a>
        <button type="submit" class="flex-1 px-6 py-4 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
            Konfirmasi
        </button>
    </div>

    <p class="mt-4 text-sm text-gray-500 text-center">
        <span class="text-red-500">*</span> Semua field wajib diisi
    </p>
</form>
@endsection
```

**resources/views/kiosk/guest-book/success.blade.php:**
```blade
@extends('layouts.kiosk')

@section('title', 'Terima Kasih')

@section('kiosk-content')
<div class="text-center py-12">
    <div class="text-8xl mb-6">✅</div>
    <h2 class="text-4xl font-bold text-green-600 mb-4">Terima Kasih!</h2>
    <p class="text-xl text-gray-700 mb-8">Data Anda telah berhasil dicatat</p>

    <div class="bg-gray-50 rounded-lg p-8 max-w-md mx-auto mb-8">
        <p class="text-gray-600 mb-2">Nama: <strong>{{ $guestBook->nama_lengkap }}</strong></p>
        <p class="text-gray-600 mb-2">Kelas: <strong>{{ $guestBook->kelas }}</strong></p>
        <p class="text-gray-600 mb-2">Aktivitas: <strong>{{ $guestBook->aktivitas }}</strong></p>
        <p class="text-gray-600">Waktu: <strong>{{ $guestBook->waktu->format('H:i') }}</strong></p>
    </div>

    <p class="text-gray-600 mb-8">
        @if($guestBook->aktivitas === 'Baca Buku')
            Selamat membaca! 📖
        @elseif($guestBook->aktivitas === 'Moving Class')
            Selamat belajar! 📚
        @endif
    </p>

    <p class="text-sm text-gray-500 mb-4">Kembali ke menu utama dalam <span id="countdown">5</span> detik...</p>
</div>

@push('scripts')
<script>
    let countdown = 5;
    const countdownEl = document.getElementById('countdown');
    
    const timer = setInterval(() => {
        countdown--;
        countdownEl.textContent = countdown;
        
        if (countdown <= 0) {
            clearInterval(timer);
            window.location.href = '{{ route('kiosk.home') }}';
        }
    }, 1000);
</script>
@endpush
@endsection
```

---

## Week 4: Fitur Peminjaman Buku

### Day 22-25: Loan Process & Receipt

#### 1. Create Controller

```bash
php artisan make:controller Kiosk/LoanController
```

**app/Http/Controllers/Kiosk/LoanController.php:**
```php
<?php

namespace App\Http\Controllers\Kiosk;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\GuestBook;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function create(Request $request)
    {
        $guestBook = GuestBook::findOrFail($request->guest_book_id);
        $book = Book::findOrFail($request->book_id);

        // Check if book is still available
        if ($book->stok_tersedia <= 0) {
            return redirect()->route('kiosk.home')
                ->with('error', 'Maaf, buku tidak tersedia');
        }

        // Check max loans per student
        $activeLoanCount = Loan::where('nis', $guestBook->nis)
            ->where('status', 'Dipinjam')
            ->count();

        if ($activeLoanCount >= config('library.max_loans_per_student')) {
            return redirect()->route('kiosk.home')
                ->with('error', 'Anda sudah mencapai batas maksimal peminjaman (3 buku)');
        }

        return view('kiosk.loans.create', compact('guestBook', 'book'));
    }

    public function store(Request $request)
    {
        $guestBook = GuestBook::findOrFail($request->guest_book_id);
        $book = Book::findOrFail($request->book_id);

        DB::beginTransaction();
        try {
            // Check stock again
            if ($book->stok_tersedia <= 0) {
                throw new \Exception('Buku tidak tersedia');
            }

            // Generate loan code
            $today = now()->format('Ymd');
            $count = Loan::whereDate('created_at', today())->count() + 1;
            $kodePeminjaman = 'PM-' . $today . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

            // Create loan
            $loan = Loan::create([
                'kode_peminjaman' => $kodePeminjaman,
                'nama_lengkap' => $guestBook->nama_lengkap,
                'nis' => $guestBook->nis,
                'kelas' => $guestBook->kelas,
                'no_hp' => $guestBook->no_hp,
                'email' => $guestBook->email,
                'book_id' => $book->id,
                'tanggal_pinjam' => now()->toDateString(),
                'tanggal_kembali' => now()->addDays(config('library.max_loan_days'))->toDateString(),
                'status' => 'Dipinjam',
            ]);

            // Update book stock
            $book->decrement('stok_tersedia');

            DB::commit();

            // Send email (optional - queue this)
            // Mail::to($loan->email)->send(new LoanReceiptMail($loan));

            return redirect()->route('kiosk.loans.receipt', $loan->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('kiosk.home')
                ->with('error', 'Gagal melakukan peminjaman: ' . $e->getMessage());
        }
    }

    public function receipt(Loan $loan)
    {
        return view('kiosk.loans.receipt', compact('loan'));
    }
}
```

#### 2. Create Views

**resources/views/kiosk/loans/create.blade.php:**
```blade
@extends('layouts.kiosk')

@section('title', 'Konfirmasi Peminjaman')

@section('kiosk-content')
<div class="max-w-2xl mx-auto">
    <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Konfirmasi Peminjaman Buku</h2>

    <div class="bg-blue-50 border-2 border-blue-200 rounded-xl p-8 mb-8">
        <h3 class="text-xl font-bold text-gray-800 mb-4">📚 Informasi Buku</h3>
        <div class="space-y-2">
            <p><span class="text-gray-600">Judul:</span> <strong>{{ $book->judul }}</strong></p>
            <p><span class="text-gray-600">Kode Buku:</span> <strong>{{ $book->kode_buku }}</strong></p>
            <p><span class="text-gray-600">Penerbit:</span> {{ $book->penerbit }}</p>
            <p><span class="text-gray-600">Tahun:</span> {{ $book->tahun_terbit }}</p>
        </div>
    </div>

    <div class="bg-gray-50 border rounded-xl p-8 mb-8">
        <h3 class="text-xl font-bold text-gray-800 mb-4">👤 Data Peminjam</h3>
        <div class="space-y-2">
            <p><span class="text-gray-600">Nama:</span> <strong>{{ $guestBook->nama_lengkap }}</strong></p>
            <p><span class="text-gray-600">NIS:</span> {{ $guestBook->nis }}</p>
            <p><span class="text-gray-600">Kelas:</span> {{ $guestBook->kelas }}</p>
            <p><span class="text-gray-600">No HP:</span> {{ $guestBook->no_hp }}</p>
            <p><span class="text-gray-600">Email:</span> {{ $guestBook->email }}</p>
        </div>
    </div>

    <div class="bg-yellow-50 border-2 border-yellow-300 rounded-xl p-6 mb-8">
        <h3 class="text-lg font-bold text-gray-800 mb-3">📅 Jadwal Peminjaman</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-600">Tanggal Pinjam</p>
                <p class="text-xl font-bold text-blue-600">{{ now()->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Tanggal Kembali</p>
                <p class="text-xl font-bold text-red-600">{{ now()->addDays(config('library.max_loan_days'))->format('d M Y') }}</p>
            </div>
        </div>
        <p class="text-sm text-gray-600 mt-3">Maksimal: {{ config('library.max_loan_days') }} hari</p>
    </div>

    <div class="bg-red-50 border-2 border-red-200 rounded-xl p-6 mb-8">
        <h3 class="text-lg font-bold text-red-700 mb-2">⚠️ PERHATIAN</h3>
        <ul class="text-sm text-gray-700 space-y-1 list-disc list-inside">
            <li>Keterlambatan pengembalian dikenakan denda <strong>Rp {{ number_format(config('library.fine_per_day'), 0, ',', '.') }}/hari</strong></li>
            <li>Simpan bukti peminjaman untuk pengembalian</li>
            <li>Maksimal peminjaman: {{ config('library.max_loans_per_student') }} buku</li>
            <li>Jaga kondisi buku dengan baik</li>
        </ul>
    </div>

    <form method="POST" action="{{ route('kiosk.loans.store') }}" class="flex gap-4">
        @csrf
        <input type="hidden" name="guest_book_id" value="{{ $guestBook->id }}">
        <input type="hidden" name="book_id" value="{{ $book->id }}">

        <a href="{{ route('kiosk.home') }}" class="flex-1 px-6 py-4 bg-gray-300 text-gray-700 rounded-lg text-center font-semibold hover:bg-gray-400 transition">
            Batal
        </a>
        <button type="submit" class="flex-1 px-6 py-4 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition">
            Konfirmasi Pinjam
        </button>
    </form>
</div>
@endsection
```

**resources/views/kiosk/loans/receipt.blade.php:**
```blade
@extends('layouts.kiosk')

@section('title', 'Bukti Peminjaman')

@section('kiosk-content')
<div class="max-w-2xl mx-auto">
    <div class="text-center mb-8">
        <div class="text-8xl mb-4">✅</div>
        <h2 class="text-4xl font-bold text-green-600 mb-2">Peminjaman Berhasil!</h2>
        <p class="text-gray-600">Simpan bukti ini untuk pengembalian buku</p>
    </div>

    <div id="receipt" class="bg-white border-4 border-gray-800 rounded-xl p-8 mb-8">
        <div class="text-center border-b-2 border-dashed border-gray-300 pb-6 mb-6">
            <h3 class="text-2xl font-bold text-gray-800 mb-1">📄 BUKTI PEMINJAMAN BUKU</h3>
            <p class="text-sm text-gray-600">{{ config('library.school_name') }}</p>
        </div>

        <div class="space-y-4 mb-6">
            <div class="bg-blue-50 px-4 py-3 rounded-lg">
                <p class="text-sm text-gray-600">Kode Peminjaman</p>
                <p class="text-2xl font-bold text-blue-600">{{ $loan->kode_peminjaman }}</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Nama</p>
                    <p class="font-semibold">{{ $loan->nama_lengkap }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">NIS</p>
                    <p class="font-semibold">{{ $loan->nis }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Kelas</p>
                    <p class="font-semibold">{{ $loan->kelas }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">No HP</p>
                    <p class="font-semibold">{{ $loan->no_hp }}</p>
                </div>
            </div>
        </div>

        <div class="border-t-2 border-dashed border-gray-300 pt-6 mb-6">
            <h4 class="font-bold text-gray-800 mb-3">Buku yang Dipinjam:</h4>
            <div class="bg-gray-50 p-4 rounded-lg">
                <p class="text-lg font-bold text-gray-800">📚 {{ $loan->book->judul }}</p>
                <p class="text-sm text-gray-600">Kode: {{ $loan->book->kode_buku }}</p>
            </div>
        </div>

        <div class="border-t-2 border-dashed border-gray-300 pt-6 mb-6">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">📅 Tanggal Pinjam</p>
                    <p class="text-lg font-bold">{{ $loan->tanggal_pinjam->format('d F Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">📅 Tanggal Kembali</p>
                    <p class="text-lg font-bold text-red-600">{{ $loan->tanggal_kembali->format('d F Y') }}</p>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-2">(Maksimal {{ config('library.max_loan_days') }} hari)</p>
        </div>

        <div class="bg-red-50 border-2 border-red-200 rounded-lg p-4">
            <p class="text-sm font-bold text-red-700 mb-2">⚠️ PENTING:</p>
            <ul class="text-xs text-gray-700 space-y-1">
                <li>• Keterlambatan dikenakan denda Rp {{ number_format(config('library.fine_per_day'), 0, ',', '.') }}/hari</li>
                <li>• Simpan bukti ini untuk pengembalian</li>
            </ul>
        </div>

        <div class="border-t-2 border-dashed border-gray-300 mt-6 pt-4 text-center">
            <p class="text-xs text-gray-500">Tanggal Cetak: {{ now()->format('d M Y H:i') }}</p>
        </div>
    </div>

    <div class="flex gap-4 mb-8">
        <button onclick="printReceipt()" class="flex-1 px-6 py-4 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition">
            📸 Screenshot Bukti
        </button>
        <button onclick="sendEmail()" class="flex-1 px-6 py-4 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition">
            📧 Kirim ke Email
        </button>
    </div>

    <p class="text-center text-gray-500 mb-4">
        Kembali ke menu utama dalam <span id="countdown">15</span> detik...
    </p>
</div>

@push('scripts')
<script>
    let countdown = 15;
    const countdownEl = document.getElementById('countdown');
    
    const timer = setInterval(() => {
        countdown--;
        countdownEl.textContent = countdown;
        
        if (countdown <= 0) {
            clearInterval(timer);
            window.location.href = '{{ route('kiosk.home') }}';
        }
    }, 1000);

    function printReceipt() {
        window.print();
    }

    function sendEmail() {
        alert('Bukti peminjaman telah dikirim ke email: {{ $loan->email }}');
        // In production, implement actual email sending via AJAX
    }
</script>
@endpush

@push('styles')
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #receipt, #receipt * {
            visibility: visible;
        }
        #receipt {
            position: absolute;
            left: 0;
            top: 0;
        }
    }
</style>
@endpush
@endsection
```

#### 3. Update Routes

**routes/web.php:**
```php
// Kiosk Routes
Route::prefix('/')->name('kiosk.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    
    // Books
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
    
    // Guest Book
    Route::get('/guest-book/create', [GuestBookController::class, 'create'])->name('guest-book.create');
    Route::post('/guest-book', [GuestBookController::class, 'store'])->name('guest-book.store');
    Route::get('/guest-book/{guestBook}/success', [GuestBookController::class, 'success'])->name('guest-book.success');
    
    // Loans
    Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
    Route::get('/loans/{loan}/receipt', [LoanController::class, 'receipt'])->name('loans.receipt');
});
```

---

# PHASE 3: ADMIN PANEL
**Durasi: 2 Minggu (Week 5-6)**

## Week 5: CRUD Buku & Dashboard

### Day 26-28: Book Management (CRUD)

#### 1. Create Controller

```bash
php artisan make:controller Admin/BookController --resource
```

**app/Http/Controllers/Admin/BookController.php:**
```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_buku', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $books = $query->orderBy('judul')->paginate(15);

        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_buku' => 'required|string|max:20|unique:books',
            'judul' => 'required|string|max:200',
            'penerbit' => 'required|string|max:100',
            'tahun_terbit' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'kategori' => 'required|in:X,XI,XII',
            'stok_total' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['stok_tersedia'] = $validated['stok_total'];

        Book::create($validated);

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'kode_buku' => 'required|string|max:20|unique:books,kode_buku,' . $book->id,
            'judul' => 'required|string|max:200',
            'penerbit' => 'required|string|max:100',
            'tahun_terbit' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'kategori' => 'required|in:X,XI,XII',
            'stok_total' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ]);

        // Adjust stok_tersedia if stok_total changed
        $stokDiff = $validated['stok_total'] - $book->stok_total;
        $validated['stok_tersedia'] = $book->stok_tersedia + $stokDiff;

        $book->update($validated);

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy(Book $book)
    {
        // Check if book has active loans
        if ($book->loans()->where('status', 'Dipinjam')->exists()) {
            return back()->with('error', 'Tidak dapat menghapus buku yang sedang dipinjam');
        }

        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus');
    }
}
```

#### 2. Create Views

**resources/views/admin/books/index.blade.php:**
```blade
@extends('layouts.admin')

@section('page-title', 'Daftar Buku')

@section('admin-content')
<div class="mb-6 flex justify-between items-center">
    <div class="flex gap-4">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="Cari judul atau kode buku..." 
                   class="px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
            
            <select name="kategori" class="px-4 py-2 border rounded-lg">
                <option value="">Semua Kategori</option>
                <option value="X" {{ request('kategori') === 'X' ? 'selected' : '' }}>Kelas X</option>
                <option value="XI" {{ request('kategori') === 'XI' ? 'selected' : '' }}>Kelas XI</option>
                <option value="XII" {{ request('kategori') === 'XII' ? 'selected' : '' }}>Kelas XII</option>
            </select>
            
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Cari
            </button>
        </form>
    </div>

    <a href="{{ route('admin.books.create') }}" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
        + Tambah Buku
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Penerbit</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tahun</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stok</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($books as $book)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                    {{ $book->kode_buku }}
                </td>
                <td class="px-6 py-4 text-sm text-gray-900">{{ $book->judul }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $book->penerbit }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $book->tahun_terbit }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                        Kelas {{ $book->kategori }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ $book->stok_tersedia }} / {{ $book->stok_total }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <a href="{{ route('admin.books.edit', $book) }}" class="text-blue-600 hover:text-blue-900 mr-3">
                        Edit
                    </a>
                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900" 
                                onclick="return confirm('Yakin ingin menghapus buku ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                    Tidak ada data buku
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $books->links() }}
</div>
@endsection
```

**resources/views/admin/books/create.blade.php:**
```blade
@extends('layouts.admin')

@section('page-title', 'Tambah Buku Baru')

@section('admin-content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.books.store') }}" class="bg-white rounded-lg shadow p-8">
        @csrf

        <div class="space-y-6">
            <div>
                <label for="kode_buku" class="block text-sm font-medium text-gray-700 mb-2">Kode Buku *</label>
                <input type="text" name="kode_buku" id="kode_buku" value="{{ old('kode_buku') }}"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('kode_buku') border-red-500 @enderror" 
                       placeholder="BK-001" required>
                @error('kode_buku')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="judul" class="block text-sm font-medium text-gray-700 mb-2">Judul Buku *</label>
                <input type="text" name="judul" id="judul" value="{{ old('judul') }}"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('judul') border-red-500 @enderror" 
                       required>
                @error('judul')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="penerbit" class="block text-sm font-medium text-gray-700 mb-2">Penerbit *</label>
                    <input type="text" name="penerbit" id="penerbit" value="{{ old('penerbit') }}"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('penerbit') border-red-500 @enderror" 
                           required>
                    @error('penerbit')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tahun_terbit" class="block text-sm font-medium text-gray-700 mb-2">Tahun Terbit *</label>
                    <input type="number" name="tahun_terbit" id="tahun_terbit" value="{{ old('tahun_terbit', date('Y')) }}"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('tahun_terbit') border-red-500 @enderror" 
                           required>
                    @error('tahun_terbit')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="kategori" class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                    <select name="kategori" id="kategori"
                            class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('kategori') border-red-500 @enderror" 
                            required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="X" {{ old('kategori') === 'X' ? 'selected' : '' }}>Kelas X</option>
                        <option value="XI" {{ old('kategori') === 'XI' ? 'selected' : '' }}>Kelas XI</option>
                        <option value="XII" {{ old('kategori') === 'XII' ? 'selected' : '' }}>Kelas XII</option>
                    </select>
                    @error('kategori')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stok_total" class="block text-sm font-medium text-gray-700 mb-2">Jumlah Stok *</label>
                    <input type="number" name="stok_total" id="stok_total" value="{{ old('stok_total', 0) }}" min="0"
                           class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('stok_total') border-red-500 @enderror" 
                           required>
                    @error('stok_total')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" id="deskripsi" rows="4"
                          class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 @error('deskripsi') border-red-500 @enderror">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-8 flex gap-4">
            <a href="{{ route('admin.books.index') }}" class="flex-1 px-6 py-3 bg-gray-300 text-gray-700 text-center rounded-lg hover:bg-gray-400">
                Batal
            </a>
            <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
```

**resources/views/admin/books/edit.blade.php:** (Similar to create, just change form action and method)

### Day 29-31: Admin Dashboard

#### 1. Create Controller

```bash
php artisan make:controller Admin/DashboardController
```

**app/Http/Controllers/Admin/DashboardController.php:**
```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuestBook;
use App\Models\Loan;
use App\Models\Book;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Today's statistics
        $todayVisits = GuestBook::whereDate('tanggal', today())->count();
        $todayLoans = Loan::whereDate('tanggal_pinjam', today())->count();
        
        // Overdue loans
        $overdueLoans = Loan::where('status', 'Dipinjam')
            ->where('tanggal_kembali', '<', today())
            ->count();
        
        // Loans due today
        $dueToday = Loan::where('status', 'Dipinjam')
            ->whereDate('tanggal_kembali', today())
            ->with('book')
            ->limit(5)
            ->get();
        
        // Overdue list
        $overdueList = Loan::where('status', 'Dipinjam')
            ->where('tanggal_kembali', '<', today())
            ->with('book')
            ->orderBy('tanggal_kembali', 'asc')
            ->limit(5)
            ->get();
        
        // Weekly visits chart data
        $weeklyVisits = GuestBook::where('tanggal', '>=', now()->subDays(7))
            ->select(DB::raw('DATE(tanggal) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard', compact(
            'todayVisits',
            'todayLoans',
            'overdueLoans',
            'dueToday',
            'overdueList',
            'weeklyVisits'
        ));
    }
}
```

#### 2. Create Dashboard View

**resources/views/admin/dashboard.blade.php:**
```blade
@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('admin-content')
<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Kunjungan Hari Ini</p>
                <p class="text-3xl font-bold text-gray-800">{{ $todayVisits }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Peminjaman Hari Ini</p>
                <p class="text-3xl font-bold text-gray-800">{{ $todayLoans }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Terlambat</p>
                <p class="text-3xl font-bold text-red-600">{{ $overdueLoans }}</p>
            </div>
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Chart -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">📈 Grafik Kunjungan 7 Hari Terakhir</h3>
    <canvas id="visitsChart" height="80"></canvas>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Due Today -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">⚠️ Jatuh Tempo Hari Ini ({{ $dueToday->count() }})</h3>
        </div>
        <div class="p-6">
            @forelse($dueToday as $loan)
                <div class="flex items-center justify-between py-3 border-b">
                    <div>
                        <p class="font-medium text-gray-800">{{ $loan->nama_lengkap }}</p>
                        <p class="text-sm text-gray-600">{{ $loan->book->judul }}</p>
                    </div>
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-semibold rounded-full">
                        Hari Ini
                    </span>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">Tidak ada peminjaman jatuh tempo hari ini</p>
            @endforelse
        </div>
    </div>

    <!-- Overdue -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">🚨 Peminjaman Terlambat ({{ $overdueLoans }})</h3>
        </div>
        <div class="p-6">
            @forelse($overdueList as $loan)
                <div class="flex items-center justify-between py-3 border-b">
                    <div>
                        <p class="font-medium text-gray-800">{{ $loan->nama_lengkap }}</p>
                        <p class="text-sm text-gray-600">{{ $loan->book->judul }}</p>
                    </div>
                    <span class="px-3 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full">
                        {{ now()->diffInDays($loan->tanggal_kembali) }} hari
                    </span>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">Tidak ada peminjaman terlambat</p>
            @endforelse
            
            @if($overdueLoans > 5)
                <a href="{{ route('admin.loans.index', ['filter' => 'overdue']) }}" class="block text-center text-blue-600 hover:underline mt-4">
                    Lihat Semua →
                </a>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('visitsChart').getContext('2d');
    const visitsChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($weeklyVisits->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M'))) !!},
            datasets: [{
                label: 'Kunjungan',
                data: {!! json_encode($weeklyVisits->pluck('count')) !!},
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>
@endpush
```

#### 3. Update Routes

**routes/web.php:**
```php
// Admin Routes - Protected
Route::middleware('admin.auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Books CRUD
    Route::resource('books', BookController::class);
});
```

---

## Week 6: Pengembalian Buku & Denda

### Day 32-35: Return Process & Fine Management

#### 1. Create Controller

```bash
php artisan make:controller Admin/LoanReturnController
```

**app/Http/Controllers/Admin/LoanReturnController.php:**
```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Models\Fine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class LoanReturnController extends Controller
{
    public function index(Request $request)
    {
        $query = Loan::with('book')->where('status', 'Dipinjam');

        // Filter
        if ($request->filter === 'overdue') {
            $query->where('tanggal_kembali', '<', today());
        } elseif ($request->filter === 'due_today') {
            $query->whereDate('tanggal_kembali', today());
        }

        // Search
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nis', 'like', '%' . $request->search . '%')
                  ->orWhere('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('kode_peminjaman', 'like', '%' . $request->search . '%');
            });
        }

        $loans = $query->orderBy('tanggal_kembali', 'asc')->paginate(15);

        return view('admin.loans.index', compact('loans'));
    }

    public function show(Loan $loan)
    {
        $loan->load('book');
        
        $daysLate = 0;
        $fine = 0;
        
        if (now()->greaterThan($loan->tanggal_kembali)) {
            $daysLate = now()->diffInDays($loan->tanggal_kembali);
            $fine = $daysLate * config('library.fine_per_day');
        }

        return view('admin.loans.show', compact('loan', 'daysLate', 'fine'));
    }

    public function processReturn(Request $request, Loan $loan)
    {
        DB::beginTransaction();
        try {
            $now = now();
            $daysLate = 0;
            $fine = 0;

            // Calculate fine if overdue
            if ($now->greaterThan($loan->tanggal_kembali)) {
                $daysLate = $now->diffInDays($loan->tanggal_kembali);
                $fine = $daysLate * config('library.fine_per_day');
            }

            // Update loan
            $loan->update([
                'tanggal_dikembalikan' => $now->toDateString(),
                'status' => 'Dikembalikan',
                'hari_terlambat' => $daysLate,
                'denda' => $fine,
                'admin_id' => auth('admin')->id(),
            ]);

            // Update book stock
            $loan->book->increment('stok_tersedia');

            // Create fine record if late
            $fineRecord = null;
            if ($fine > 0) {
                $kodeKwitansi = 'KW-' . now()->format('YmdHis');
                
                $fineRecord = Fine::create([
                    'kode_kwitansi' => $kodeKwitansi,
                    'loan_id' => $loan->id,
                    'nama_siswa' => $loan->nama_lengkap,
                    'nis' => $loan->nis,
                    'jumlah_denda' => $fine,
                    'status_bayar' => 'Belum',
                    'admin_id' => auth('admin')->id(),
                ]);
            }

            DB::commit();

            if ($fineRecord) {
                return redirect()->route('admin.loans.fine-receipt', $fineRecord->id)
                    ->with('success', 'Pengembalian berhasil diproses. Denda: Rp ' . number_format($fine, 0, ',', '.'));
            }

            return redirect()->route('admin.loans.index')
                ->with('success', 'Pengembalian berhasil diproses');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }

    public function fineReceipt(Fine $fine)
    {
        $fine->load('loan.book');
        return view('admin.loans.fine-receipt', compact('fine'));
    }

    public function printFineReceipt(Fine $fine)
    {
        $fine->load('loan.book', 'admin');
        
        $pdf = Pdf::loadView('admin.loans.fine-receipt-pdf', compact('fine'));
        
        return $pdf->download('kwitansi-' . $fine->kode_kwitansi . '.pdf');
    }
}
```

#### 2. Install DomPDF

```bash
composer require barryvdh/laravel-dompdf
```

#### 3. Create Views

**resources/views/admin/loans/index.blade.php:**
```blade
@extends('layouts.admin')

@section('page-title', 'Pengembalian Buku')

@section('admin-content')
<div class="mb-6">
    <div class="flex gap-4 mb-4">
        <a href="{{ route('admin.loans.index') }}" 
           class="px-4 py-2 rounded-lg {{ !request('filter') ? 'bg-blue-600 text-white' : 'bg-white border' }}">
            Semua
        </a>
        <a href="{{ route('admin.loans.index', ['filter' => 'overdue']) }}" 
           class="px-4 py-2 rounded-lg {{ request('filter') === 'overdue' ? 'bg-red-600 text-white' : 'bg-white border' }}">
            Terlambat
        </a>
        <a href="{{ route('admin.loans.index', ['filter' => 'due_today']) }}" 
           class="px-4 py-2 rounded-lg {{ request('filter') === 'due_today' ? 'bg-yellow-600 text-white' : 'bg-white border' }}">
            Jatuh Tempo Hari Ini
        </a>
    </div>

    <form method="GET" class="flex gap-2">
        <input type="hidden" name="filter" value="{{ request('filter') }}">
        <input type="text" name="search" value="{{ request('search') }}" 
               placeholder="Cari NIS, nama, atau kode peminjaman..." 
               class="flex-1 px-4 py-2 border rounded-lg">
        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Cari
        </button>
    </form>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Siswa</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Buku</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Pinjam</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Kembali</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($loans as $loan)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    {{ $loan->kode_peminjaman }}
                </td>
                <td class="px-6 py-4 text-sm">
                    <p class="font-medium text-gray-900">{{ $loan->nama_lengkap }}</p>
                    <p class="text-gray-500">{{ $loan->nis }} - {{ $loan->kelas }}</p>
                </td>
                <td class="px-6 py-4 text-sm">
                    <p class="text-gray-900">{{ $loan->book->judul }}</p>
                    <p class="text-gray-500">{{ $loan->book->kode_buku }}</p>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    {{ $loan->tanggal_pinjam->format('d M Y') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    {{ $loan->tanggal_kembali->format('d M Y') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if(now()->greaterThan($loan->tanggal_kembali))
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                            🔴 Terlambat {{ now()->diffInDays($loan->tanggal_kembali) }} hari
                        </span>
                    @elseif(now()->isSameDay($loan->tanggal_kembali))
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                            🟡 Jatuh Tempo Hari Ini
                        </span>
                    @else
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                            🟢 Normal
                        </span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    <a href="{{ route('admin.loans.show', $loan) }}" 
                       class="text-blue-600 hover:text-blue-900 font-medium">
                        Proses Pengembalian →
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                    Tidak ada peminjaman aktif
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $loans->links() }}
</div>
@endsection
```

**resources/views/admin/loans/show.blade.php:**
```blade
@extends('layouts.admin')

@section('page-title', 'Detail Peminjaman')

@section('admin-content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow p-8 mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Detail Peminjaman</h2>

        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <h3 class="font-semibold text-gray-800 mb-3">Data Siswa</h3>
                <dl class="space-y-2">
                    <div>
                        <dt class="text-sm text-gray-600">Nama</dt>
                        <dd class="font-medium">{{ $loan->nama_lengkap }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-600">NIS</dt>
                        <dd class="font-medium">{{ $loan->nis }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-600">Kelas</dt>
                        <dd class="font-medium">{{ $loan->kelas }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-600">No HP</dt>
                        <dd class="font-medium">{{ $loan->no_hp }}</dd>
                    </div>
                </dl>
            </div>

            <div>
                <h3 class="font-semibold text-gray-800 mb-3">Data Buku</h3>
                <dl class="space-y-2">
                    <div>
                        <dt class="text-sm text-gray-600">Judul</dt>
                        <dd class="font-medium">{{ $loan->book->judul }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-600">Kode Buku</dt>
                        <dd class="font-medium">{{ $loan->book->kode_buku }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-600">Kode Peminjaman</dt>
                        <dd class="font-medium">{{ $loan->kode_peminjaman }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="border-t pt-6">
            <h3 class="font-semibold text-gray-800 mb-3">Jadwal Peminjaman</h3>
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <dt class="text-sm text-gray-600">Tanggal Pinjam</dt>
                    <dd class="text-lg font-bold">{{ $loan->tanggal_pinjam->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-600">Tanggal Kembali</dt>
                    <dd class="text-lg font-bold">{{ $loan->tanggal_kembali->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-600">Tanggal Dikembalikan</dt>
                    <dd class="text-lg font-bold">{{ now()->format('d M Y') }}</dd>
                </div>
            </div>
        </div>

        @if($daysLate > 0)
        <div class="mt-6 bg-red-50 border-2 border-red-200 rounded-lg p-6">
            <h3 class="text-lg font-bold text-red-700 mb-4">⚠️ PEMINJAMAN TERLAMBAT</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Keterlambatan</p>
                    <p class="text-2xl font-bold text-red-600">{{ $daysLate }} hari</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Total Denda</p>
                    <p class="text-2xl font-bold text-red-600">Rp {{ number_format($fine, 0, ',', '.') }}</p>
                </div>
            </div>
            <p class="text-sm text-gray-600 mt-3">
                (Rp {{ number_format(config('library.fine_per_day'), 0, ',', '.') }} × {{ $daysLate }} hari)
            </p>
        </div>
        @else
        <div class="mt-6 bg-green-50 border-2 border-green-200 rounded-lg p-6">
            <h3 class="text-lg font-bold text-green-700">✅ PENGEMBALIAN TEPAT WAKTU</h3>
            <p class="text-sm text-gray-600 mt-2">Tidak ada denda yang dikenakan</p>
        </div>
        @endif
    </div>

    <div class="flex gap-4">
        <a href="{{ route('admin.loans.index') }}" class="flex-1 px-6 py-3 bg-gray-300 text-gray-700 text-center rounded-lg hover:bg-gray-400">
            Batal
        </a>
        <form method="POST" action="{{ route('admin.loans.process-return', $loan) }}" class="flex-1">
            @csrf
            <button type="submit" class="w-full px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold"
                    onclick="return confirm('Konfirmasi pengembalian buku ini?')">
                Konfirmasi Pengembalian
            </button>
        </form>
    </div>
</div>
@endsection
```

**resources/views/admin/loans/fine-receipt.blade.php:**
```blade
@extends('layouts.admin')

@section('page-title', 'Kwitansi Denda')

@section('admin-content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-8" id="kwitansi">
        <div class="text-center border-b-2 border-dashed pb-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-1">KWITANSI DENDA</h2>
            <p class="text-sm text-gray-600">PERPUSTAKAAN {{ strtoupper(config('library.school_name')) }}</p>
        </div>

        <div class="space-y-4 mb-6">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">No. Kwitansi</p>
                    <p class="font-bold">{{ $fine->kode_kwitansi }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Tanggal</p>
                    <p class="font-bold">{{ $fine->created_at->format('d M Y') }}</p>
                </div>
            </div>

            <div class="border-t pt-4">
                <h3 class="font-semibold text-gray-800 mb-2">Data Siswa</h3>
                <dl class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm text-gray-600">Nama</dt>
                        <dd class="font-medium">{{ $fine->nama_siswa }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-600">NIS</dt>
                        <dd class="font-medium">{{ $fine->nis }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-600">Kelas</dt>
                        <dd class="font-medium">{{ $fine->loan->kelas }}</dd>
                    </div>
                </dl>
            </div>

            <div class="border-t pt-4">
                <h3 class="font-semibold text-gray-800 mb-2">Data Buku</h3>
                <p class="font-medium">{{ $fine->loan->book->judul }}</p>
                <p class="text-sm text-gray-600">Kode: {{ $fine->loan->book->kode_buku }}</p>
            </div>

            <div class="border-t pt-4">
                <h3 class="font-semibold text-gray-800 mb-2">Detail Peminjaman</h3>
                <dl class="grid grid-cols-3 gap-4">
                    <div>
                        <dt class="text-sm text-gray-600">Tgl Pinjam</dt>
                        <dd class="font-medium">{{ $fine->loan->tanggal_pinjam->format('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-600">Tgl Kembali</dt>
                        <dd class="font-medium">{{ $fine->loan->tanggal_kembali->format('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-600">Tgl Dikembalikan</dt>
                        <dd class="font-medium">{{ $fine->loan->tanggal_dikembalikan->format('d M Y') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="border-t pt-4">
                <div class="bg-red-50 border-2 border-red-200 rounded-lg p-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Keterlambatan</p>
                            <p class="text-2xl font-bold text-red-600">{{ $fine->loan->hari_terlambat }} hari</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Total Denda</p>
                            <p class="text-2xl font-bold text-red-600">Rp {{ number_format($fine->jumlah_denda, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t pt-4">
                <p class="text-sm text-gray-600 mb-4">Petugas: {{ $fine->admin->nama_lengkap }}</p>
                
                <div class="mt-8 text-center">
                    <p class="text-sm text-gray-600 mb-16">Tanda Tangan Siswa</p>
                    <div class="border-t-2 border-black w-48 mx-auto mb-2"></div>
                    <p class="text-sm text-gray-600">{{ $fine->nama_siswa }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 flex gap-4">
        <a href="{{ route('admin.loans.index') }}" class="flex-1 px-6 py-3 bg-gray-300 text-gray-700 text-center rounded-lg hover:bg-gray-400">
            Kembali
        </a>
        <a href="{{ route('admin.loans.print-fine-receipt', $fine) }}" target="_blank"
           class="flex-1 px-6 py-3 bg-blue-600 text-white text-center rounded-lg hover:bg-blue-700">
            🖨️ Cetak Kwitansi
        </a>
    </div>
</div>
@endsection

@push('styles')
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #kwitansi, #kwitansi * {
            visibility: visible;
        }
        #kwitansi {
            position: absolute;
            left: 0;
            top: 0;
        }
    }
</style>
@endpush
```

#### 4. Update Routes

**routes/web.php:**
```php
// Admin Loans
Route::get('loans', [LoanReturnController::class, 'index'])->name('loans.index');
Route::get('loans/{loan}', [LoanReturnController::class, 'show'])->name('loans.show');
Route::post('loans/{loan}/process-return', [LoanReturnController::class, 'processReturn'])->name('loans.process-return');
Route::get('fines/{fine}/receipt', [LoanReturnController::class, 'fineReceipt'])->name('loans.fine-receipt');
Route::get('fines/{fine}/print', [LoanReturnController::class, 'printFineReceipt'])->name('loans.print-fine-receipt');
```

---

# PHASE 4: REPORTS & ADVANCED FEATURES
**Durasi: 1 Minggu (Week 7)**

### Day 36-42: Reporting System

#### 1. Create Controller

```bash
php artisan make:controller Admin/ReportController
```

**app/Http/Controllers/Admin/ReportController.php:**
```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuestBook;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GuestBookReportExport;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function guestBook(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);
        $kelas = $request->input('kelas', 'Semua');

        $query = GuestBook::whereMonth('tanggal', $month)
            ->whereYear('tanggal', $year);

        if ($kelas !== 'Semua') {
            $query->where('kelas', 'like', $kelas . '%');
        }

        // Total visits
        $totalVisits = $query->count();

        // Breakdown by activity
        $activityBreakdown = (clone $query)
            ->select('aktivitas', DB::raw('count(*) as total'))
            ->groupBy('aktivitas')
            ->get();

        // Daily trend
        $dailyTrend = (clone $query)
            ->select(DB::raw('DATE(tanggal) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top students
        $topStudents = (clone $query)
            ->select('nis', 'nama_lengkap', 'kelas', DB::raw('COUNT(*) as total_kunjungan'))
            ->groupBy('nis', 'nama_lengkap', 'kelas')
            ->orderBy('total_kunjungan', 'desc')
            ->limit(10)
            ->get();

        return view('admin.reports.guest-book', compact(
            'month',
            'year',
            'kelas',
            'totalVisits',
            'activityBreakdown',
            'dailyTrend',
            'topStudents'
        ));
    }

    public function exportGuestBook(Request $request)
    {
        $month = $request->input('month');
        $year = $request->input('year');
        $format = $request->input('format', 'excel');

        if ($format === 'excel') {
            return Excel::download(
                new GuestBookReportExport($month, $year),
                "laporan-buku-tamu-{$year}-{$month}.xlsx"
            );
        } else {
            // PDF export
            $data = $this->prepareGuestBookData($month, $year);
            $pdf = Pdf::loadView('admin.reports.guest-book-pdf', $data);
            return $pdf->download("laporan-buku-tamu-{$year}-{$month}.pdf");
        }
    }

    private function prepareGuestBookData($month, $year)
    {
        $query = GuestBook::whereMonth('tanggal', $month)
            ->whereYear('tanggal', $year);

        return [
            'month' => $month,
            'year' => $year,
            'totalVisits' => $query->count(),
            'activityBreakdown' => $query->select('aktivitas', DB::raw('count(*) as total'))
                ->groupBy('aktivitas')
                ->get(),
            'topStudents' => $query->select('nis', 'nama_lengkap', 'kelas', DB::raw('COUNT(*) as total_kunjungan'))
                ->groupBy('nis', 'nama_lengkap', 'kelas')
                ->orderBy('total_kunjungan', 'desc')
                ->limit(10)
                ->get(),
        ];
    }
}
```

#### 2. Install Laravel Excel

```bash
composer require maatwebsite/excel
```

#### 3. Create Export Class

```bash
php artisan make:export GuestBookReportExport
```

**app/Exports/GuestBookReportExport.php:**
```php
<?php

namespace App\Exports;

use App\Models\GuestBook;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class GuestBookReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $month;
    protected $year;

    public function __construct($month, $year)
    {
        $this->month = $month;
        $this->year = $year;
    }

    public function collection()
    {
        return GuestBook::with('book')
            ->whereMonth('tanggal', $this->month)
            ->whereYear('tanggal', $this->year)
            ->orderBy('tanggal')
            ->orderBy('waktu')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Waktu',
            'Nama',
            'NIS',
            'Kelas',
            'Aktivitas',
            'Buku',
            'No HP',
            'Email',
        ];
    }

    public function map($guestBook): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $guestBook->tanggal->format('d/m/Y'),
            $guestBook->waktu->format('H:i'),
            $guestBook->nama_lengkap,
            $guestBook->nis,
            $guestBook->kelas,
            $guestBook->aktivitas,
            $guestBook->book ? $guestBook->book->judul : '-',
            $guestBook->no_hp,
            $guestBook->email,
        ];
    }
}
```

#### 4. Create Views

**resources/views/admin/reports/index.blade.php:**
```blade
@extends('layouts.admin')

@section('page-title', 'Laporan')

@section('admin-content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <a href="{{ route('admin.reports.guest-book') }}" class="bg-white rounded-lg shadow hover:shadow-lg transition p-8">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">📊 Laporan Buku Tamu</h3>
                <p class="text-gray-600">Laporan kunjungan dan aktivitas siswa</p>
            </div>
            <div class="text-4xl">→</div>
        </div>
    </a>

    <a href="{{ route('admin.reports.loans') }}" class="bg-white rounded-lg shadow hover:shadow-lg transition p-8">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">📚 Laporan Peminjaman</h3>
                <p class="text-gray-600">Laporan peminjaman dan denda</p>
            </div>
            <div class="text-4xl">→</div>
        </div>
    </a>
</div>
@endsection
```

**resources/views/admin/reports/guest-book.blade.php:**
```blade
@extends('layouts.admin')

@section('page-title', 'Laporan Buku Tamu')

@section('admin-content')
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <form method="GET" class="flex gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Bulan</label>
            <select name="month" class="px-4 py-2 border rounded-lg">
                @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
            <select name="year" class="px-4 py-2 border rounded-lg">
                @foreach(range(now()->year - 2, now()->year) as $y)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Kelas</label>
            <select name="kelas" class="px-4 py-2 border rounded-lg">
                <option value="Semua">Semua Kelas</option>
                <option value="X" {{ $kelas === 'X' ? 'selected' : '' }}>Kelas X</option>
                <option value="XI" {{ $kelas === 'XI' ? 'selected' : '' }}>Kelas XI</option>
                <option value="XII" {{ $kelas === 'XII' ? 'selected' : '' }}>Kelas XII</option>
            </select>
        </div>

        <div class="flex items-end">
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Tampilkan
            </button>
        </div>
    </form>
</div>

<!-- Statistics -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-600 mb-1">Total Kunjungan</p>
        <p class="text-3xl font-bold text-blue-600">{{ $totalVisits }}</p>
    </div>

    @foreach($activityBreakdown as $activity)
    <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-600 mb-1">{{ $activity->aktivitas }}</p>
        <p class="text-3xl font-bold text-gray-800">{{ $activity->total }}</p>
        <p class="text-xs text-gray-500">{{ number_format(($activity->total / $totalVisits) * 100, 1) }}%</p>
    </div>
    @endforeach
</div>

<!-- Chart -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Trend Kunjungan Harian</h3>
    <canvas id="dailyChart"></canvas>
</div>

<!-- Top Students -->
<div class="bg-white rounded-lg shadow p-6 mb-8">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">🏆 10 Siswa Paling Aktif</h3>
    <table class="min-w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ranking</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIS</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kelas</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Kunjungan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach($topStudents as $index => $student)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="text-2xl">
                        @if($index === 0) 🥇
                        @elseif($index === 1) 🥈
                        @elseif($index === 2) 🥉
                        @else {{ $index + 1 }}
                        @endif
                    </span>
                </td>
                <td class="px-6 py-4 font-medium">{{ $student->nama_lengkap }}</td>
                <td class="px-6 py-4">{{ $student->nis }}</td>
                <td class="px-6 py-4">{{ $student->kelas }}</td>
                <td class="px-6 py-4 font-bold text-blue-600">{{ $student->total_kunjungan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Export Buttons -->
<div class="flex gap-4">
    <form method="GET" action="{{ route('admin.reports.export-guest-book') }}" class="flex-1">
        <input type="hidden" name="month" value="{{ $month }}">
        <input type="hidden" name="year" value="{{ $year }}">
        <input type="hidden" name="format" value="excel">
        <button type="submit" class="w-full px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700">
            📊 Export Excel
        </button>
    </form>

    <form method="GET" action="{{ route('admin.reports.export-guest-book') }}" class="flex-1">
        <input type="hidden" name="month" value="{{ $month }}">
        <input type="hidden" name="year" value="{{ $year }}">
        <input type="hidden" name="format" value="pdf">
        <button type="submit" class="w-full px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700">
            📄 Export PDF
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('dailyChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($dailyTrend->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M'))) !!},
            datasets: [{
                label: 'Kunjungan',
                data: {!! json_encode($dailyTrend->pluck('count')) !!},
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
@endpush
```

---

# PHASE 5: TESTING & DEPLOYMENT
**Durasi: 1 Minggu (Week 8)**

### Day 43-45: Testing

#### Testing Checklist:

```markdown
## Functional Testing

### Kiosk Mode
- [ ] Halaman home tampil dengan benar
- [ ] Navigasi antar menu berfungsi
- [ ] Filter kategori buku bekerja
- [ ] Search buku berfungsi
- [ ] Form data siswa validasi bekerja
- [ ] Peminjaman buku berhasil
- [ ] Stok buku update real-time
- [ ] Bukti peminjaman tampil
- [ ] Auto-redirect setelah idle

### Admin Panel
- [ ] Login admin berhasil
- [ ] Dashboard menampilkan statistik
- [ ] CRUD buku berfungsi
- [ ] Pencarian peminjaman bekerja
- [ ] Proses pengembalian berhasil
- [ ] Kalkulasi denda akurat
- [ ] Kwitansi denda generate
- [ ] Laporan tampil dengan benar
- [ ] Export Excel/PDF berfungsi
- [ ] Logout berhasil

### Database
- [ ] Semua migrasi running
- [ ] Seeders mengisi data sample
- [ ] Relasi foreign key bekerja
- [ ] Transaction rollback berfungsi

### Performance
- [ ] Load time < 3 detik
- [ ] Query optimization
- [ ] N+1 query resolved
```

### Day 46-49: Deployment

#### 1. Persiapan Production

**.env.production:**
```env
APP_NAME="Perpustakaan SMA"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://perpus.sekolah.sch.id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan_prod
DB_USERNAME=perpus_user
DB_PASSWORD=strong_password_here

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@sekolah.sch.id
MAIL_FROM_NAME="${APP_NAME}"

FINE_PER_DAY=1000
MAX_LOAN_DAYS=7
MAX_LOANS_PER_STUDENT=3
SCHOOL_NAME="SMA Negeri 1"
```

#### 2. Deployment Steps

```bash
# 1. Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 2. Build Assets
npm run build

# 3. Set Permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# 4. Migrate Database
php artisan migrate --force

# 5. Seed Initial Data
php artisan db:seed --class=AdminSeeder
php artisan db:seed --class=BookSeeder
```

#### 3. Nginx Configuration

**/etc/nginx/sites-available/perpustakaan:**
```nginx
server {
    listen 80;
    server_name perpus.sekolah.sch.id;
    root /var/www/perpustakaan/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## POST-DEPLOYMENT MAINTENANCE

### Daily Tasks:
```bash
# Backup database
mysqldump -u perpus_user -p perpustakaan_prod > backup_$(date +%Y%m%d).sql

# Check logs
tail -f storage/logs/laravel.log

# Monitor disk space
df -h
```

### Weekly Tasks:
```bash
# Clear old logs
php artisan log:clear

# Optimize database
php artisan optimize:clear
php artisan optimize
```

---

## KESIMPULAN

Roadmap ini memberikan panduan step-by-step lengkap untuk mengembangkan sistem perpustakaan sekolah menggunakan Laravel 10 + Tailwind CSS dalam 8 minggu.

### Total Estimasi Waktu: 8 Minggu
- **Week 1-2**: Setup & Foundation
- **Week 3-4**: Kiosk Mode (Siswa)
- **Week 5-6**: Admin Panel
- **Week 7**: Reports & Advanced Features
- **Week 8**: Testing & Deployment

### Key Technologies:
- Laravel 10 + PHP 8.1+
- Tailwind CSS 3.x
- Alpine.js
- MySQL 8.0+
- Chart.js
- DomPDF
- Laravel Excel

Selamat mengembangkan! 🚀