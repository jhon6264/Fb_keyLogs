<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Drop old users table if exists
        Schema::dropIfExists('users');

        // Create accounts table
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->text('username_encrypted');
            $table->text('password_encrypted');
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('accounts');
    }
};
