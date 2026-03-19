<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('matricule')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('position'); // poste
            $table->foreignId('department_id')->constrained('departments');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('hire_date');
            $table->integer('annual_leave_balance')->default(30);
            $table->integer('remaining_leave_balance')->default(30);
            $table->string('gender')->default('M'); // M, F
            $table->text('address')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
