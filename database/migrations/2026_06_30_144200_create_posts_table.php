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
    Schema::create('posts', function (Blueprint $table) {
        $table->id();
        $table->string('title');       // Adds the title column
        $table->string('author');      // Adds the author column
        $table->text('content');       // Adds the content column
        $table->timestamps();          // This automatically handles created_at & updated_at
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
