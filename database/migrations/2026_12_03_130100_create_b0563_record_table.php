<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0563_record', function (Blueprint $table) {
            $table->id();
            $table->string('folio_no');
            $table->string('room_code');
            $table->boolean('checked_in')->default(false);
            $table->date('opened_on')->nullable();
            $table->string('source_name');
            $table->unsignedInteger('sequence_no')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0563_record');
    }
};
