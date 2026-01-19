<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('game_rates', function(Blueprint $table){
            $table->id();
            $table->foreignId('game_id')->constrained('games')->cascadeOnDelete();
            $table->string('type');
            $table->string('rate');
            $table->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('game_rates'); }
};