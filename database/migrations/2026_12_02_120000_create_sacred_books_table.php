<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sacred_books', function (Blueprint $table) {
            $table->id();
            $table->string('book_title');
            $table->string('tradition');
            $table->string('translation');
            $table->date('borrowed_on')->nullable();
            $table->string('borrower');
            $table->boolean('returned')->default(false);
            $table->text('care_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sacred_books');
    }
};
