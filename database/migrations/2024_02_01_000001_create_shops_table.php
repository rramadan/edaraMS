<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shops', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم النشاط التجاري
            $table->string('owner_name'); // اسم المالك
            $table->string('activity_type'); // نوع النشاط (مواد غذائية، عطارة، إلخ)
            $table->string('logo')->nullable();
            $table->string('tax_number')->nullable(); // الرقم الضريبي
            $table->string('commercial_record')->nullable(); // السجل التجاري
            $table->string('slug')->nullable(); // السجل التجاري
            $table->boolean('is_active')->default(true); // حالة الحساب
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};