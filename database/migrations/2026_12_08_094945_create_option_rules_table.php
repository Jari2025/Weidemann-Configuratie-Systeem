<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('option_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('machine_id')->constrained('machines')->cascadeOnDelete();
            $table->foreignId('trigger_option_id')->constrained('options')->cascadeOnDelete();
            $table->foreignId('target_option_id')->constrained('options')->cascadeOnDelete();
            $table->enum('rule_type', ['excludes', 'requires']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('option_rules');
    }
};