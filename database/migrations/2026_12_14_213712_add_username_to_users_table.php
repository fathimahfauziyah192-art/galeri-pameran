<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
        });

        // Mengisi username untuk akun yang sudah terdaftar
        $users = DB::table('users')->orderBy('id')->get();

        foreach ($users as $user) {
            $username = Str::slug($user->name);

            if (empty($username)) {
                $username = 'user-' . $user->id;
            }

            $original = $username;
            $number = 1;

            while (DB::table('users')->where('username', $username)->exists()) {
                $username = $original . '-' . $number;
                $number++;
            }

            DB::table('users')
                ->where('id', $user->id)
                ->update(['username' => $username]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
