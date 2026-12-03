<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logs', function (Blueprint $table) {
            $table->increments('LogID');
            $table->integer('UserID');
            $table->string('Username', 50);
            $table->string('Activity', 255); // e.g., "Added Movie", "Login"
            $table->date('LogDate');
            $table->time('LogTime');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logs');
    }
};