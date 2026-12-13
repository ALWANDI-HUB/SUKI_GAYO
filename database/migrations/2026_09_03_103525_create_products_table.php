<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->string('variety')->nullable();
            $table->string('origin')->nullable();
            $table->string('farm')->nullable();
            $table->string('farmer')->nullable();
            $table->string('elevation')->nullable();
            $table->string('processing')->nullable();
            $table->string('harvest')->nullable();
            $table->text('flavor_notes')->nullable();
            $table->decimal('sca_score', 5, 2)->nullable();
            $table->string('lot_number')->nullable();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
