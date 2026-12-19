<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('full_name');
            $table->string('headline')->nullable();
            $table->string('photo_url', 2048)->nullable();
            $table->text('bio')->nullable();
            $table->text('education')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('profiles'); }
};
