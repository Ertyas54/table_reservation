<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waiter_halls', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('restaurant_id')->constrained('restaurants')->cascadeOnDelete();
            $t->string('hall', 50);
            $t->timestampsTz();

            $t->unique(['user_id', 'restaurant_id', 'hall']);
            $t->index(['restaurant_id', 'hall']);   // для быстрой выборки «кто в зале»
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waiter_halls');
    }
};
