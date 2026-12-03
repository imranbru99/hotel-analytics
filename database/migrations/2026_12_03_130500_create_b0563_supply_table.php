<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0563_supply', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->unsignedInteger('pack_qty')->default(0);
            $table->date('next_delivery')->nullable();
            $table->date('contract_until')->nullable();
            $table->string('warehouse_name');
            $table->string('tax_number');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0563_supply');
    }
};
