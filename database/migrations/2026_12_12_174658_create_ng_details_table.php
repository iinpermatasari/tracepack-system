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
        Schema::create('ng_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blister_insert_id')->constrained('blister_inserts')->cascadeOnDelete();
            $table->string('jenis_ng');
            $table->integer('jumlah_ng');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ng_details');
    }
};
