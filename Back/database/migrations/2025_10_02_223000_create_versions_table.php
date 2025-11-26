<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void{

        Schema::create('versions', function (Blueprint $table) {
            $table->id();

            $table->string('entity_type'); // course, diploma, module
            $table->unsignedBigInteger('entity_id'); // id of the element in its own table

            $table->unsignedBigInteger('parent_version_id')->nullable(); // direct parent version
            $table->unsignedBigInteger('base_version_id')->nullable();   // root version of the branch

            $table->string('version_number'); // e.g. 1, 1.1, 1.2.1
            $table->string('status')->default('draft'); // draft, published, archived

            $table->timestamps();

            $table->foreign('parent_version_id')->references('id')->on('versions')->nullOnDelete();
            $table->foreign('base_version_id')->references('id')->on('versions')->nullOnDelete();

            $table->index(['entity_type', 'entity_id']); // faster queries by entity
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void{
        Schema::dropIfExists('versions');
    }
};