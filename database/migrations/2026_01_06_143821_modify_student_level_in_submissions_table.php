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
            // Mengubah kolom menjadi string biasa agar tidak terjadi truncation
            $table->string('student_level', 20)->change();
        });
    }

    public function down()
    {
        Schema::table('submissions', function (Blueprint $table) {
            // Jika ingin dikembalikan ke tipe sebelumnya (misal enum)
            $table->string('student_level')->change();
        });
    }
};
