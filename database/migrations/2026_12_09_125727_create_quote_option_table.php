<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('quote_option', function (Blueprint $table) {
            $table->foreignId('quote_machine_id')->constrained('quote_machines')->cascadeOnDelete();
            $table->foreignId('option_id')->constrained('options');
            $table->decimal('unit_price', 10, 2);
            $table->primary(['quote_machine_id', 'option_id']);
        });

        DB::statement('ALTER TABLE quote_option ADD CONSTRAINT chk_quote_option_unit_price CHECK (unit_price >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_option');
    }
};