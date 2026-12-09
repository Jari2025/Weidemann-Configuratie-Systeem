<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('options', function (Blueprint $table) {
            $table->id();
            $table->string('article_number')->unique();
            $table->string('category')->nullable();
            $table->boolean('is_attachment');
            $table->string('name');
            $table->decimal('price', 10, 2);
            $table->string('group')->nullable();
            $table->string('image_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('options');
    }
};