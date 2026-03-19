<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('employee_id')->constrained('employees');
            $table->foreignId('leave_type_id')->constrained('leave_types');
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('working_days')->default(0);
            $table->date('return_date')->nullable();
            $table->text('reason')->nullable();
            // Workflow status
            $table->string('status')->default('pending');
            // pending, chef_approved, chef_rejected, chef_returned,
            // rh_chef_approved, rh_chef_rejected, rh_chef_returned,
            // daf_approved, daf_rejected, generated
            $table->string('current_step')->default('chef'); // chef, rh_chef, daf
            // Validator assignments
            $table->foreignId('chef_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            // QR code token
            $table->string('qr_token')->nullable()->unique();
            // PDF path
            $table->string('pdf_path')->nullable();
            // Generated at
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};
