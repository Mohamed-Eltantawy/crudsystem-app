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
        Schema::create('employees', function (Blueprint $table) {
         $table->id();
         $table->string('name');
         $table->string('phone', 20);
         $table->foreignId('branch_id')->constrained()->restrictOnDelete();
         $table->foreignId('department_id')->constrained()->restrictOnDelete();
         $table->foreignId('job_title_id')->constrained()->restrictOnDelete();
         $table->string('photo')->nullable();
         $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
