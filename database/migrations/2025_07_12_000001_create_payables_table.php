<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payables', function (Blueprint $table) {
            $table->id();
            $table->string('matric_no');
            $table->string('student_name');
            $table->string('category');           // Summon, Discipline, Saman, Other Fees, Tuition, Hostel, etc.
            $table->string('title');              // e.g. "Saman Paparan Lampu 16/03/2026"
            $table->text('description')->nullable();
            $table->decimal('amount', 10, 2);     // RM
            $table->enum('status', ['unpaid', 'pending', 'paid', 'failed', 'cancelled'])->default('unpaid');
            $table->string('bill_code')->nullable();       // ToyyibPay bill code
            $table->string('ref_no')->nullable();          // External reference no
            $table->string('transaction_id')->nullable();  // ToyyibPay transaction ID
            $table->timestamp('paid_at')->nullable();
            $table->json('payment_details')->nullable();   // Full callback payload
            $table->foreignId('created_by')->nullable();  // HEPA staff who created it
            $table->timestamps();

            $table->index(['matric_no', 'status']);
            $table->index('bill_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payables');
    }
};
