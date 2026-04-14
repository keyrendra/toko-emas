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
    Schema::table('orders', function (Blueprint $table) {
        $table->string('phone');
        $table->string('postcode');
        $table->text('address_detail'); // Alamat spesifik (Jalan, No Rumah)
        $table->char('province_id', 2);
        $table->char('regency_id', 4);
        $table->char('district_id', 7);
        $table->char('village_id', 10);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            //
        });
    }
};
