<?php

return [
    // Default fine per day (fallback to env if not set)
    'fine_per_day' => env('FINE_PER_DAY', 1000),

    // Default max loan days
    'max_loan_days' => env('MAX_LOAN_DAYS', 7),

    // Default max loans per student
    'max_loans_per_student' => env('MAX_LOANS_PER_STUDENT', 3),

    // School name
    'school_name' => env('SCHOOL_NAME', 'SMA Negeri 1'),
];
