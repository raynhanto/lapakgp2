<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('category', ['preloved', 'jualan', 'jasa']);
            $table->string('subcategory');
            $table->string('title', 100);
            $table->text('description');
            $table->bigInteger('price')->nullable();
            $table->string('price_label', 50)->nullable();
            $table->enum('status', ['active', 'sold', 'deleted'])->default('active');
            $table->string('contact_wa', 20);
            $table->boolean('is_approved')->default(false);
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('sold_at')->nullable();
            $table->string('api_token', 64)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
