<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom is_active
        if (!Schema::hasColumn('users', 'is_active')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_active')->default(true);
            });
        }

        // Migrasi role lama ke role baru
        if (Schema::hasColumn('users', 'role')) {
            DB::table('users')
                ->where('role', 'bendahara')
                ->update(['role' => 'pengurus']);

            DB::table('users')
                ->where('role', 'anggota')
                ->update(['role' => 'user']);

            // Nilai bawaan akun baru: user (sebelumnya anggota)
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 30)->default('user')->change();
            });
        }
    }

    public function down(): void
    {
        // Tidak mengembalikan role lama agar tidak mengubah
        // hak akses pengguna secara tidak sengaja.
    }
};