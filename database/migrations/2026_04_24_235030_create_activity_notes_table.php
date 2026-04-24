<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void
    {
        Schema::create('activity_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // author
            $table->text('content');
            $table->morphs('notable'); // Enables attaching log to Contact, Deal, or Company
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_notes');
    }
};
