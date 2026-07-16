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
    Schema::create('jobs', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Job ka naam - SSC GD, Bihar Police
        $table->string('department'); // Department
        $table->text('description')->nullable(); // Details
        $table->string('last_date'); // Last Date
        $table->string('apply_link'); // Apply karne ka link
        $table->enum('status', ['active', 'closed'])->default('active');
        $table->timestamps();
    });
}
     

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
