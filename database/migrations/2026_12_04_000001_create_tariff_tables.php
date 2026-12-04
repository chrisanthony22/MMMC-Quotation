<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->text('note')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained()->noActionOnDelete();
            $t->text('sub_category')->nullable();
            $t->text('description');
            $t->string('uom', 50)->nullable();
            $t->decimal('rate', 14, 2)->nullable();      // null = "actual cost" / "prevailing cost" etc.
            $t->text('rate_note')->nullable();            // e.g. "Additional 100% on the above rates"
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->index(['category_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
        Schema::dropIfExists('categories');
    }
};