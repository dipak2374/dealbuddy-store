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
        Schema::create('deals', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('image');
            $table->enum('type', ['SALE - ONLINE', 'SALE - IN STORE', 'SALE - ONLINE / IN STORE'])->default('SALE - ONLINE / IN STORE');
            $table->string('description');
            $table->string('location')->nullable();
            $table->integer('expires_in')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deals');
    }
};
