<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('technicians', function (Blueprint $table) {
            if (! Schema::hasColumn('technicians', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            }
        });

        Schema::table('tickets', function (Blueprint $table) {
            if (! Schema::hasColumn('tickets', 'technician_id')) {
                $table->foreignId('technician_id')->nullable()->after('technician_name')->constrained('users')->nullOnDelete();
            }
        });

        // Hubungkan data teknisi yang sudah ada ke akun pengguna ber-role technician
        $technicians = DB::table('technicians')->whereNull('user_id')->get();
        foreach ($technicians as $tech) {
            $slug = Str::slug($tech->name, '.');
            $email = $slug . '@laporfasilitas.test';
            $user = DB::table('users')->where('email', $email)->first();

            if (! $user) {
                $userId = DB::table('users')->insertGetId([
                    'name' => $tech->name,
                    'email' => $email,
                    'password' => Hash::make('password123'),
                    'role' => 'technician',
                    'phone' => $tech->phone,
                    'unit_name' => 'Teknisi — ' . $tech->specialty,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $userId = $user->id;
                DB::table('users')->where('id', $userId)->update(['role' => 'technician']);
            }

            DB::table('technicians')->where('id', $tech->id)->update(['user_id' => $userId]);

            DB::table('tickets')
                ->whereNull('technician_id')
                ->where('technician_name', 'like', $tech->name . '%')
                ->update(['technician_id' => $userId]);
        }
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            if (Schema::hasColumn('tickets', 'technician_id')) {
                $table->dropConstrainedForeignId('technician_id');
            }
        });

        Schema::table('technicians', function (Blueprint $table) {
            if (Schema::hasColumn('technicians', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });
    }
};
