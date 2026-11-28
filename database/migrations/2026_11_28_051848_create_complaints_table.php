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
        Schema::create('complaints', function (Blueprint $table) {
    $table->id();
    $table->string('ticket_code', 30)->unique();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('facility_id')->constrained()->restrictOnDelete();
    $table->string('category', 30);
    $table->string('title', 150);
    $table->text('description');
    $table->string('photo_path');
    $table->string('priority', 20)->default('medium');
    $table->string('status', 20)->default('Menunggu');
    $table->timestamps();
    $table->index(['status', 'facility_id']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
