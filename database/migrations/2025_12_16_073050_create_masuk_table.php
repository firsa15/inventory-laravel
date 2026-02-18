<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('masuk', function (Blueprint $table) {
            $table->id('idmasuk');
            $table->unsignedBigInteger('idbarang');
            $table->timestamp('tanggal')->useCurrent();
            $table->string('keterangan', 25)->nullable();
            $table->integer('qty');

            $table->foreign('idbarang')
                  ->references('idbarang')
                  ->on('stock')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('masuk');
    }
};
