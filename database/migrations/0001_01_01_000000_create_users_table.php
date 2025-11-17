<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class createUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('image')->nullable();
            $table->string('banner')->nullable();
            $table->text('about')->nullable();
            $table->text('description')->nullable();
            $table->text('address')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('wa_number')->nullable();
            $table->boolean('status')->default(true); // true = aktif
            $table->string('status_display')->nullable(); // opsional: "Aktif", "Nonaktif"
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};