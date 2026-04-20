<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
    {
        Schema::table('submissions', function (Blueprint $table) {
            // Menambahkan kolom untuk menyimpan nama file/path dokumen
            $table->string('ktp_path')->nullable()->after('location');
            $table->string('surat_permohonan_path')->nullable()->after('ktp_path');
        });
    }

    public function down()
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn(['ktp_path', 'surat_permohonan_path']);
        });
    }
};
