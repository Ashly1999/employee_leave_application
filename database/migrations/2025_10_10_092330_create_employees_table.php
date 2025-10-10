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
            $table->string('employee_code')->unique();
            $table->string('gender');
            $table->date('birthdate');
            $table->string('first_name');
            $table->string('last_name');
            $table->foreignId('department_id')->constrained('departments')->onDelete('cascade');
            $table->string('address');
            $table->string('email')->unique();
            $table->string('city');
            $table->string('Country');
            $table->string('password');
            $table->string('number');
            $table->string('cpassword');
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
