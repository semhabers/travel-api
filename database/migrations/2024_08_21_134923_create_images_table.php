<?php

use App\Models\Step;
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
        Schema::create('images', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('filename');
            $table->foreignUuid('step_id')->nullable()->constrained()->onDelete('cascade');
            $table->timestamps();
        });

        Schema::table('journeys', function(Blueprint $table){
            $table->foreignUuid( 'image_id')->nullable()->references('id')->on('images')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('images');
    }
};
