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
        Schema::create('uploads', function (Blueprint $table) {
            $table->id();
            $table->uuid('upload_key')->unique();
            $table->string('original_name')->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->string('mime')->nullable();
            $table->unsignedInteger('total_chunks')->default(0);
            $table->json('received_chunks')->nullable(); // array of ints
            $table->string('status')->nullable();
            $table->string('checksum')->nullable(); // sha256 of full file
            $table->string('storage_path')->nullable(); // final path of the original
            $table->string('chunks_dir')->nullable(); // directory for chunk files
            $table->text('error_message')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('uploads');
    }
};
