<?php

use App\Models\Partition;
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
        Schema::create('arrangements', function (Blueprint $table) {
            $table->id('arrangement_id');
            $table->string('name',50);
            $table->string('description',500)->nullable();
            $table->string('audio_file')->nullable();
            $table->foreignIdFor(Partition::class, 'partition_id')->constrained('partitions', 'partition_id')->onDelete('cascade');
            $table->foreignIdFor(User::class, 'user_id')->constrained('users','user_id')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arrangements');
    }
};
