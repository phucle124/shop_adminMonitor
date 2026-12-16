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
        Schema::create('log_hethong', function (Blueprint $table) {

            $table->id('malog_hethong')->autoIncrement();

            //Định danh UNIQUE mỗi bảng log con khác nhau
            $table->string('ma_log', 50)->unique();
            $table->string('loai_log', 20);

            $table->string('ma_doituong', 191)->nullable();
            $table->unsignedBigInteger('makh')->nullable();

            // Dữ liệu log chỉ số + trạng thái
            $table->decimal('thoigian_xuly', 10, 2)->nullable();
            $table->string('donvi', 20)->nullable();
            $table->string('trangthai_dh', 50)->nullable();
            $table->string('trangthai_tt', 50)->nullable();
            $table->string('thong_diep', 255)->nullable();

            $table->timestamps();

      //Nhóm index lại để lọc nhanh (nếu có filter) lấy ra select * [các table log con] để sắp xếp giảm theo thứ tự xảy ra sự kiện
            $table->index(['loai_log', 'created_at'], 'idx_log_dinhdanh_log_con_theo_created');

            $table->index('makh', 'idx_log_hethong_makh');
            $table->index('created_at', 'idx_log_hethong_created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_hethong');
    }
};
