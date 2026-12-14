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
        Schema::create('borrowing_evidence', function (Blueprint $table) {
            $table->id();
            $table->foreignId('borrowing_id')->constrained();
            $table->enum('type', ['handover', 'return']);
            $table->string('photo_path');
            $table->text('condition_note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowing_evidence');
    }
};
