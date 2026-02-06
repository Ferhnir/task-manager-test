<?php

use App\Models\Project;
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
        Schema::create(table: 'tasks', callback: function (Blueprint $table) {
            $table->bigIncrements(column: 'id');
            $table->uuid();

            $table->foreignIdFor(model: Project::class)
                ->constrained()
                ->onDelete('cascade');

            $table->string(column: 'name');
            $table->integer(column: 'order');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['uuid', 'name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
