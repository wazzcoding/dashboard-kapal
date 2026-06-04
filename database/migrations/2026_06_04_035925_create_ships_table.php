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
        Schema::create('ships', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pt');  //bikin table dengan nama nama_pt
            $table->string('nama_kapal');
            $table->boolean('is_checked')->default(false);
            $table->string('type')->nullable();
            $table->string('pic')->nullable();
            $table->enum('status_pembayaran', ['paid', 'unpaid'])->default('unpaid');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ships');
    }
};
