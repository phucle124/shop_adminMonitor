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
        Schema::create('log_activity_khach', function (Blueprint $table) {
            $table->id('malog_act_khach')->autoIncrement();
            $table->unsignedBigInteger('makh');
            $table->enum('loai_hanhdong',['LOGIN_SUCCESS','LOGIN_FAILED'])->nullable();
  
            $table->foreign('makh')->references('makh')->on('khachhang');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_activity_khach');
    }
};
