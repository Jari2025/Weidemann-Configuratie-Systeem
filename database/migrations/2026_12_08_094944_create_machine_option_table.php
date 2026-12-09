<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('machine_option', function (Blueprint $table) {
            $table->foreignId('option_id')->constrained('options')->cascadeOnDelete();
            $table->foreignId('machine_id')->constrained('machines')->cascadeOnDelete();
            $table->boolean('is_standard')->default(false);
            $table->decimal('price', 12, 2)->nullable();
            $table->primary(['option_id', 'machine_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('machine_option');
    }
};