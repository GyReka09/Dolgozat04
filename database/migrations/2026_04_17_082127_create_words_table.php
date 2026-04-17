<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Word;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('words', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained();
            $table->string('english');
            $table->string('hungarian');
            $table->timestamps();
        });
        Word::create(['category_id'=> 1, 'english' => 'apple', 'hungarian' => 'alma']);
        Word::create(['category_id'=> 1, 'english' => 'pineapple', 'hungarian' => 'ananász']);
        Word::create(['category_id'=> 2, 'english' => 'milk', 'hungarian' => 'tej']);
        Word::create(['category_id'=> 2, 'english' => 'water', 'hungarian' => 'víz']);
        Word::create(['category_id'=> 3, 'english' => 'red', 'hungarian' => 'piros']);
        Word::create(['category_id'=> 3, 'english' => 'blue', 'hungarian' => 'kék']);
        Word::create(['category_id'=> 3, 'english' => 'green', 'hungarian' => 'zöld']);
        Word::create(['category_id'=> 3, 'english' => 'purple', 'hungarian' => 'lila']);
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('words');
    }
};