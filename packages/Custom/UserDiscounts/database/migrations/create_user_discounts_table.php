<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('user_discounts', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->nullable();     
            $table->bigInteger('discount_id')->nullable();
            $table->integer('used_count')->default(0); // Track how many times discount used
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_discounts');
    }
};
