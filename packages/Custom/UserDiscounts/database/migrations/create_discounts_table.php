<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->string('name');                // Discount name
            $table->decimal('percentage', 5, 2);  // Discount % value
            $table->boolean('active')->default(true);
            $table->integer('usage_limit')->nullable();  // Optional usage limit per user
            $table->dateTime('expires_at')->nullable();  // Expiry date
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('discounts');
    }
};
