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
        Schema::create('users', function (Blueprint $table) {
            $table->id('user_id');
            $table->char('v_e', 1);
            $table->unsignedInteger('ced');
            $table->string('p_a', 255);
            $table->string('s_a', 255)->nullable();
            $table->string('p_n', 255);
            $table->string('s_n', 255)->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->boolean('active');
            $table->boolean('email_active');
            $table->string('otp', 6)->nullable();
            $table->string('api_token')->nullable();
            $table->string('landline', 11)->nullable();
            $table->string('mobile_phone',11)->nullable();
            $table->boolean('blocked')->nullable();
            $table->rememberToken();
            $table->timestamps();

            $table->unique(['v_e', 'ced'], 'users_v_e_ced_unique');

            $table->foreignId('rol_id')
              ->constrained('roles', 'rol_id') // Indica la tabla y su llave primaria personalizada
              ->onUpdate('cascade');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
