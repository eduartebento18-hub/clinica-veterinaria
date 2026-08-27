<?php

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
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        
            $table->foreignId('animal_id')
                  ->constrained('animals')
                  ->onDelete('cascade');

            $table->string('title');
            $table->date('issue_date');
            $table->string('file-path');
            $table->text('notes')->nullable();

            $table->timestamps();
        
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
