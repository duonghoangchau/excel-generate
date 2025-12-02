<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('qrcode', 16)->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->enum('type', ['nhom_1', 'nhom_2', 'nhom_3', 'nhom_4']);
            $table->string('position');
            $table->string('company');
            $table->enum('region', ['miền nam', 'miền trung', 'miền bắc']);
            $table->string('phone', 10);
            $table->string('address');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('employees');
    }
};