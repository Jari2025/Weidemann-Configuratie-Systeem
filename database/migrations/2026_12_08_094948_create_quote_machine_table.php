<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('quote_machine', function (Blueprint $table) {
            $table->foreignId('machine_id')->constrained('machines')->cascadeOnDelete();
            $table->foreignId('quote_id')->constrained('quotes')->cascadeOnDelete();
            $table->decimal('unit_price', 12, 2);
            $table->integer('quantity')->default(1);
            $table->primary(['machine_id', 'quote_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_machine');
    }
};