<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certifications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('original_filename')->unique();
            $table->string('path');
            $table->string('thumbnail_path')->nullable();
            $table->string('ext', 10);
            $table->unsignedBigInteger('size')->default(0);
            $table->unsignedBigInteger('mtime')->default(0);
            $table->string('category')->default('Other');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certifications');
    }
};
