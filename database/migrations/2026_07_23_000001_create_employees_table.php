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
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // Identity
            $table->string('staff_no', 20)->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone', 30)->nullable();
            $table->string('ic_passport', 30)->nullable();

            // Personal
            $table->date('birthday')->nullable();
            $table->string('gender', 20)->nullable();
            $table->string('marital_status', 20)->nullable();
            $table->string('race', 50)->nullable();
            $table->string('religion', 50)->nullable();
            $table->string('nationality', 50)->default('Malaysian');

            // Employment
            $table->string('department')->nullable();
            $table->string('position')->nullable();
            $table->string('job_grade', 20)->nullable();
            $table->string('category')->nullable(); // Permanent, Contract, etc.
            $table->string('employment_status', 20)->default('Active');
            $table->date('date_join')->nullable();
            $table->string('supervisor_staff_no', 20)->nullable();
            $table->string('campus')->nullable();

            // Statutory
            $table->string('epf_number', 30)->nullable();
            $table->string('socso_number', 30)->nullable();
            $table->string('income_tax_number', 30)->nullable();

            // Portal access flags
            $table->boolean('can_access_hepa')->default(false);
            $table->boolean('can_access_admin')->default(false);
            $table->boolean('can_lecture')->default(false);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['department', 'employment_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
