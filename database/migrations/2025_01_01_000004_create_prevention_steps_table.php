<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prevention_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('disease_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('step_order');
            $table->string('title');
            $table->text('description');
            $table->timestamps();
            $table->unique(['disease_id', 'step_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prevention_steps');
    }
};
