<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (app()->environment() === 'production') {
            $users = User::role('service_provider')->get();

            foreach ($users as $user) {
                $user->removeRole('service_provider');
                $user->assignRole('admin');
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (app()->environment() === 'production') {
            $users = User::role('admin')->get();

            foreach ($users as $user) {
                $user->removeRole('admin');
                $user->assignRole('service_provider');
            }
        }
    }
};
