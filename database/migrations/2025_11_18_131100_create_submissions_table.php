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
    Schema::create('submissions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Pemohon
        $table->foreignId('package_id')->constrained();
        $table->foreignId('speaker_id')->nullable()->constrained(); // Ditunjuk oleh Admin

        $table->string('applicant_name'); // Nama Pemohon/Instansi
        $table->enum('student_level', ['TK-SD', 'SMP', 'SMA']);
        $table->integer('student_count'); // Jumlah Siswa

        $table->date('date');
        $table->string('session', 20); // String panjang 20 karakter (cukup untuk '08:00')
        $table->string('location'); // Lokasi sosialisasi

        $table->enum('status', ['pending', 'admin_approved', 'pimpinan_approved', 'rejected'])->default('pending');
        $table->text('rejection_reason')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
