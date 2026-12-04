<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('contact_person')->nullable();
            $t->string('email')->nullable();
            $t->string('phone')->nullable();
            $t->text('address')->nullable();
            $t->timestamps();
        });

        Schema::create('projects', function (Blueprint $t) {
            $t->id();
            $t->foreignId('customer_id')->constrained()->noActionOnDelete();
            $t->string('name');
            $t->string('vessel_name');
            $t->decimal('vessel_loa', 8, 2)->nullable();   // length overall in meters
            $t->date('planned_start');
            $t->date('planned_end');
            $t->string('status')->default('planned');       // planned | ongoing | completed | on_hold
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        // Services added to a project. Description/UOM/rate are copied (snapshot) from the tariff
        // so later tariff changes never alter quotations of existing projects.
        Schema::create('project_services', function (Blueprint $t) {
            $t->id();
            $t->foreignId('project_id')->constrained()->cascadeOnDelete();
            $t->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $t->string('category_name');
            $t->string('description', 500);
            $t->string('uom', 50)->nullable();
            $t->decimal('qty', 12, 2)->default(1);
            $t->decimal('rate', 14, 2)->default(0);

            $t->date('planned_start');
            $t->date('planned_end');
            $t->date('actual_start')->nullable();
            $t->date('actual_end')->nullable();
            $t->unsignedTinyInteger('percent_complete')->default(0);
            $t->text('remarks')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_services');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('customers');
    }
};