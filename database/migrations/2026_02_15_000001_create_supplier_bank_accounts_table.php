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
        Schema::create('supplier_bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->string('bank_name')->nullable(); // اسم البنك
            $table->string('branch_name')->nullable(); // اسم الفرع
            $table->string('account_number')->nullable(); // رقم الحساب البنكي
            $table->string('iban')->nullable(); // رقم IBAN
            $table->string('account_holder_name')->nullable(); // اسم صاحب الحساب
            $table->string('swift_code')->nullable(); // كود السويفت
            $table->string('currency', 10)->default('SAR'); // عملة الحساب
            $table->text('notes')->nullable(); // ملاحظات
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supplier_bank_accounts');
    }
};
