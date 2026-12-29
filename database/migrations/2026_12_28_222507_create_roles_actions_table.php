<?php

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
        Schema::create('roles_actions', function (Blueprint $table) {
            $table->timestamps();

            $table->foreignId('rol_id')
                  ->constrained('roles', 'rol_id')
                  ->onUpdate('cascade');

            $table->foreignId('action_id')
                  ->constrained('actions', 'action_id')
                  ->onUpdate('cascade');

            $table->primary(['rol_id', 'action_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles_actions');
    }
};
