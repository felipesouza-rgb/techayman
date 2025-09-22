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
        Schema::create('backlogs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained()->onDelete('cascade');
    $table->string('task_name');
    $table->text('description')->nullable();
    $table->enum('type', ['feature', 'bugfix', 'new screen']);
    $table->enum('status', ['pending', 'in progress', 'done'])->default('pending');
    $table->foreignId('assigned_to')->constrained('users')->onDelete('set null')->nullable();
    $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('backlogs');
    }
};
