<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('places', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category', 50);
            $table->decimal('lat', 10, 7);
            $table->decimal('lng', 10, 7);
            $table->string('type', 30)->default('pink');
            $table->string('icon', 50)->default('music');
            $table->text('description');
            $table->string('hours');
            $table->string('mio');
            $table->text('image_url')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
