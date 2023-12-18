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
        Schema::create('announcement', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('username');
            $table->string('email');
            $table->string('phone', 20)->nullable();
            $table->unsignedBigInteger('category');
            $table->unsignedBigInteger('city');
            $table->string('title');
            $table->text('description');
            $table->float('price');
            $table->string('picture_1');
            $table->string('picture_2')->nullable();
            $table->string('picture_3')->nullable();
            $table->string('picture_4')->nullable();
            $table->string('picture_5')->nullable();
            $table->boolean('is_validated')->default(false);
            $table->foreign('category')->references('id')->on('category')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('city')->references('id')->on('city')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcement');
    }
};
