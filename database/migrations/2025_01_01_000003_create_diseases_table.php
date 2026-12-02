<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diseases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('summary');
            $table->longText('causes')->nullable();
            $table->longText('transmission')->nullable();
            $table->longText('symptoms')->nullable();
            $table->longText('risk_groups')->nullable();
            $table->longText('when_to_see_doctor')->nullable();
            $table->enum('urgency_level', ['rendah', 'sedang', 'tinggi'])->default('sedang');
            $table->string('image')->nullable();
            $table->unsignedBigInteger('views')->default(0);
            $table->enum('status', ['draft', 'published'])->default('draft')->index();
            $table->json('references')->nullable();
            $table->timestamps();
            $table->index(['category_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diseases');
    }
};
