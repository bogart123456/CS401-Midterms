<?php

// Boot Laravel and reset books table and sqlite sequence (development only)
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Delete all rows
DB::table('books')->delete();

// Reset sqlite sequence if present
try {
    DB::statement("DELETE FROM sqlite_sequence WHERE name='books'");
} catch (Exception $e) {
    // ignore if sqlite_sequence not present or not sqlite
}

echo "books table cleared and sequence reset.\n";
