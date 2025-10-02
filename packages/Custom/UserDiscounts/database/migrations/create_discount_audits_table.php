<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('discount_audits', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->nullable();     
            $table->bigInteger('discount_id')->nullable();
            $table->string('action'); // assigned, revoked, applied
            $table->decimal('applied_percentage', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('discount_audits');
    }
};
