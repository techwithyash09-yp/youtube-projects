<?php

namespace Database\Seeders;

use App\Services\PasswordService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        PasswordService::seed();
    }
}
