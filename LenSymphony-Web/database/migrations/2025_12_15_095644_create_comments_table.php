<?php

use App\Models\Arrangement;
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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->integer('rating');
            $table->dateTime('publication_date')->default('CURRENT_TIMESTAMP');
            $table->foreignIdFor(User::class, 'user_id')->constrained('users','user_id')->onDelete('cascade');
            $table->foreignIdFor(Arrangement::class,'arrangement_id')->constrained('arrangements', 'arrangement_id')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
