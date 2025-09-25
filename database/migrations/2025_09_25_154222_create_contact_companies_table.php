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
        Schema::create('contact_companies', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('identification', 80);
            $table->string('email', 50);
            $table->string('extra', 50);
            $table->foreignId('contact_genreal_id')->onDelete('cascade');
            $table->enum('choices',['advert', 'post', 'movie', 'other']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_companies');
    }
};
