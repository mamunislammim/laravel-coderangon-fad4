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
        Schema::create('students', function (Blueprint $table) {
            $table->id(); // Auto increment primary key

            // 🧩 Student info columns
            $table->string('name');                // Student's full name
            $table->string('student_id')->unique(); // Unique ID like ST001
            $table->string('phone')->nullable();    // Phone number (optional)
            $table->string('email')->unique();      // Unique email
            $table->string('batch');                // Batch name or number
            $table->string('course');               // Course name
            $table->string('password');             // Encrypted password

            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
