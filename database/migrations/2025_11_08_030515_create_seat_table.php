<?php

use App\Enums\StatusSeatEnum;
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
        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('number');
            $table->foreignId('vehicle_id')->constrained('vehicles', 'id')->onDelete('cascade');
            $table->enum('status', [StatusSeatEnum::SudahDipesan->value, StatusSeatEnum::Tersedia->value]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seats', function (Blueprint $table) {
            $table->dropForeign(['vehicle_id']);
        });
        Schema::dropIfExists('seats');
    }
};
