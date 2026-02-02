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
          Schema::create('inquiry', function (Blueprint $table) {
            $table->id();
            $table->string('intrested');
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->text('state');
            $table->text('city');
            $table->text('reply')->nullable();  // Reply field, allowing null values if no reply is provided.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::dropIfExists('inquiry');
    }
};
