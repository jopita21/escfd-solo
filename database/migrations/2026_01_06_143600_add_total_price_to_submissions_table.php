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
        // Menambahkan kolom harga (maksimal 12 digit, 2 angka di belakang koma)
        $table->decimal('total_price', 12, 2)->default(0)->after('package_id');

        // Menambahkan kolom status pembayaran
        $table->enum('payment_status', ['unpaid', 'paid'])->default('unpaid')->after('total_price');
    });
}

public function down()
{
    Schema::table('submissions', function (Blueprint $table) {
        $table->dropColumn(['total_price', 'payment_status']);
    });
}
};
