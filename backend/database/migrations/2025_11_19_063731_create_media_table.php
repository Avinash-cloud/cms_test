<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->string('mime');
            $table->string('disk')->default('public');
            $table->unsignedInteger('size')->nullable();

            // Polymorphic: mediable_type + mediable_id
            $table->nullableMorphs('mediable');

            // Optional alt/title text
            $table->string('alt_text')->nullable();
            $table->string('title')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
