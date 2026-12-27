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
        Schema::create('log_chiso', function (Blueprint $table) {
            $table->id('malog_chiso')->autoIncrement();
            $table->string('ma_dichvu',191)->nullable();
            $table->string('ma_nhom', 191)->nullable();
            $table->enum('loai_chiso',['TOCDO_XULY_DH', 'RESPONSE_TIME_VQR_API']);
            $table->decimal('giatri', 7, 2);     //Do tối đa cho phép chỉ có 99s => 99000 milis =>99000.00 milis
            $table->enum('donvi',['MS'])->default('MS');
            $table->timestamps();

            // Heavy Write => [Light Read] cho yêu cầu của "nghiệp vụ đọc log"
            $table->index(['loai_chiso', 'ma_dichvu'], 'idx_log_loai_chiso');
            $table->index('created_at', 'idx_log_chiso_created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_chiso');
    }
};
