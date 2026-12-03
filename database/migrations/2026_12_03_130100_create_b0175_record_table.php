<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0175_record', function (Blueprint $table) {
            $table->id();
            $table->string('budget_name');
            $table->string('period_label');
            $table->decimal('planned_amt', 12, 2)->default(0);
            $table->unsignedInteger('qty_good')->default(0);
            $table->decimal('unit_cost', 12, 2)->default(0);
            $table->boolean('released')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0175_record');
    }
};
