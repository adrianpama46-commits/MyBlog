<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('statuses')) {
            Schema::create('statuses', function (Blueprint $table) {
                $table->id();
                $table->string('display_name');
                $table->timestamps();
            });

            DB::table('statuses')->insert([
                ['display_name' => 'Active'],
                ['display_name' => 'Inactive'],
            ]);
        }

        if (!Schema::hasTable('user')) {
            Schema::create('user', function (Blueprint $table) {
                $table->id();
                $table->string('last_name')->nullable();
                $table->string('password')->nullable();
                $table->unsignedBigInteger('status_id')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user');
        Schema::dropIfExists('statuses');
    }
};