<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = ['lab_plain_users', 'lab_sha_users', 'lab_salted_users'];

    public function up(): void
    {
        foreach ($this->tables as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('password'); // what the server SAVES (plain, sha256 or bcrypt)
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $name) {
            Schema::dropIfExists($name);
        }
    }
};
