<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('responsables')->orderBy('id')->get()->each(function ($responsable) {
            $user = $responsable->user_id
                ? DB::table('users')->where('id', $responsable->user_id)->first()
                : DB::table('users')->where('email', $responsable->email)->first();

            if (!$user) {
                $userId = DB::table('users')->insertGetId([
                    'name' => $responsable->name,
                    'email' => $responsable->email,
                    'password' => $responsable->password,
                    'role' => 'responsable',
                    'created_at' => $responsable->created_at,
                    'updated_at' => $responsable->updated_at,
                ]);
            } else {
                $userId = $user->id;
                DB::table('users')->where('id', $userId)->update([
                    'role' => 'responsable',
                    'updated_at' => now(),
                ]);
            }

            DB::table('responsables')->where('id', $responsable->id)->update([
                'user_id' => $userId,
            ]);
        });

        DB::table('admins')->orderBy('id')->get()->each(function ($admin) {
            $user = DB::table('users')->where('email', $admin->email)->first();

            if (!$user) {
                DB::table('users')->insert([
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'password' => $admin->password,
                    'role' => 'admin',
                    'created_at' => $admin->created_at,
                    'updated_at' => $admin->updated_at,
                ]);
            } else {
                DB::table('users')->where('id', $user->id)->update([
                    'role' => 'admin',
                    'updated_at' => now(),
                ]);
            }
        });
    }

    public function down(): void
    {
        //
    }
};
