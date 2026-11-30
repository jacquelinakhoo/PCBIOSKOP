<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->increments('SettingID');
            $table->string('BusinessName', 100);
            $table->string('Owner', 100);
            $table->text('Address');
            $table->string('Logo', 100)->nullable(); // Stores the filename
            $table->string('Icon', 100)->nullable(); // Stores the filename
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};