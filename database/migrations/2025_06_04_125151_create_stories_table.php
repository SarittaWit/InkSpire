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
        // migration: create_stories_table.php

        Schema::create('stories', function (Blueprint $table) {
            $table->id(); // story_id
            $table->string('title');
            $table->text('content');
        
            // Foreign Keys
            $table->unsignedBigInteger('user_id');       // auteur
            $table->unsignedBigInteger('category_id');   // category
        
            $table->integer('evaluation_count')->default(0);
            $table->date('published_at')->nullable();
            $table->string('season')->nullable();
            $table->text('description')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('status', ['drafts', 'public'])->default('drafts');
        
            $table->timestamps();
        
            // Foreign Key Constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        });



    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stories');
    }
};
