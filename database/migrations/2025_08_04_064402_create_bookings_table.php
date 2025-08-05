<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->string('nama_ruangan');
        $table->string('nama_pengguna');
        $table->text('keperluan');
        $table->dateTime('mulai');
        $table->dateTime('selesai');
        $table->string('status')->default('pending');
        $table->timestamps();
    });
}

};
