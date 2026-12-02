<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('japji_plays', function (Blueprint $table) {
            $table->id();
            $table->string('reciter_name');
            $table->date('heard_on')->nullable();
            $table->unsignedInteger('paused_pauri')->default(0);
            $table->boolean('finished')->default(false);
            $table->boolean('at_amrit_vela')->default(false);
            $table->string('source_name');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('japji_plays');
    }
};
