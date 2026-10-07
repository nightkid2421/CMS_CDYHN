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
        Schema::table('admission_fees', function (Blueprint $table) {
            $table->string('tuition_receipt_number', 50)->nullable()->after('receipt_number');
            $table->string('other_fee_receipt_number', 50)->nullable()->after('tuition_receipt_number');
            
            $table->boolean('tuition_paid')->default(false)->after('tuition_fee');
            $table->dateTime('tuition_paid_at')->nullable()->after('tuition_paid');
            $table->string('tuition_payment_method', 50)->nullable()->after('tuition_paid_at');
            
            $table->boolean('other_fee_paid')->default(false)->after('insurance_fee');
            $table->dateTime('other_fee_paid_at')->nullable()->after('other_fee_paid');
            $table->string('other_fee_payment_method', 50)->nullable()->after('other_fee_paid_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admission_fees', function (Blueprint $table) {
            $table->dropColumn([
                'tuition_receipt_number',
                'other_fee_receipt_number',
                'tuition_paid',
                'tuition_paid_at',
                'tuition_payment_method',
                'other_fee_paid',
                'other_fee_paid_at',
                'other_fee_payment_method',
            ]);
        });
    }
};
