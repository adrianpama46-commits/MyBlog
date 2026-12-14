<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user', function (Blueprint $table) {
            foreach (['name', 'email'] as $column) {
                if (!Schema::hasColumn('user', $column)) {
                    $table->string($column)->nullable();
                }
            }

            if (!Schema::hasColumn('user', 'created_at')) {
                $table->timestamps();
            }
        });
    }

    public function down(): void
    {
        //
    }
};
