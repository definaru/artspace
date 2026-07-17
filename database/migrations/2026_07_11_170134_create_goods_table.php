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
        Schema::create('goods', function (Blueprint $table) {
            $table->id();
            $table->string('article')->unique();
            $table->string('barcode')->nullable();            
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('metadata')->nullable();
            $table->string('image')->nullable();
            $table->string('age')->nullable();
            $table->integer('quantity')->default(0);
            $table->timestamp('due_pay')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('sale', 10, 2)->nullable(); // скидка
            $table->string('promo')->nullable();
            $table->timestamp('event_datetime')->nullable();
            $table->integer('type');
            $table->integer('duration')->nullable();
            $table->integer('status')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goods');
    }
};
