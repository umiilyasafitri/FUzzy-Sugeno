<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMembershipsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('symptom_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['low', 'medium', 'high']);
            $table->float('min_val');
            $table->float('max_val');
            $table->timestamps();

            // Each symptom should only have one membership of each type
            $table->unique(['symptom_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('memberships');
    }
}
