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
        Schema::create('images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('upload_id')->constrained('uploads')->cascadeOnDelete();
            $table->string('model_type'); // e.g., App\\Models\\Product
            $table->unsignedBigInteger('model_id');
            $table->boolean('is_primary')->default(false)->index();
            $table->json('variants')->nullable(); // {"256": "path/to.jpg", "512": "..."}
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('mime')->nullable();
            $table->unsignedBigInteger('bytes')->nullable();
            $table->timestamps();


            $table->unique(['model_type','model_id','upload_id'], 'unique_model_upload');
            $table->index(['model_type', 'model_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
