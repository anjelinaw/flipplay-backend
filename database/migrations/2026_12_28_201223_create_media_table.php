<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->enum('type', ['Anime', 'Drama', 'Manga', 'Light Novel']);
            $table->string('genre')->nullable();
            $table->text('description')->nullable();
            $table->decimal('rating', 3, 1)->default(0);
            $table->string('file_path')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('media');
    }
};
