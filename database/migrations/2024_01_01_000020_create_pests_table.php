<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crop_id')->constrained('crops')->onDelete('cascade');
            $table->string('name_en');
            $table->string('name_hi');
            $table->string('name_pa');
            $table->string('scientific_name')->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_hi')->nullable();
            $table->text('description_pa')->nullable();
            $table->text('symptoms_en')->nullable();
            $table->text('symptoms_hi')->nullable();
            $table->text('symptoms_pa')->nullable();
            $table->string('image')->nullable();
            $table->enum('severity', ['low', 'medium', 'high'])->default('medium');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pests');
    }
};
