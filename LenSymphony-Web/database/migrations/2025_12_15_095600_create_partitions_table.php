<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('partitions', function (Blueprint $table) {
            $table->id('partition_id');

            $table->string('title', 50);
            $table->string('composer', 50);
            $table->text('description')->nullable();
            $table->string('genre', 20);
            $table->string('musicxml_file');
            $table->string('pdf_file')->nullable();
            $table->foreignId('user_id')->constrained('users', 'user_id')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partitions');
    }
};
