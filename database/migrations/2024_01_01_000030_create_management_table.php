<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('management', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pest_id')->constrained('pests')->onDelete('cascade');
            $table->enum('method_type', ['chemical', 'biological', 'cultural']);
            $table->text('recommendation_en');
            $table->text('recommendation_hi');
            $table->text('recommendation_pa');
            $table->string('dosage')->nullable();
            $table->text('precautions_en')->nullable();
            $table->text('precautions_hi')->nullable();
            $table->text('precautions_pa')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('management');
    }
};
