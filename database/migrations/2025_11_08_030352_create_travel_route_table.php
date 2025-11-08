<?php

use App\Enums\StatusTravelRouteEnum;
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
        Schema::create('travel_routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained('destinations', 'id')->onDelete('cascade');
            $table->timeTz('departure_time');
            $table->date('departure_date');
            $table->foreignId('vehicle_id')->constrained('vehicles', 'id')->onDelete('cascade');
            $table->enum('status', [StatusTravelRouteEnum::Tersedia->value, StatusTravelRouteEnum::TidakTersedia->value]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('travel_routes', function (Blueprint $table) {
            $table->dropForeign(['destination_id']);
            $table->dropForeign(['vehicle_id']);
        });
        Schema::dropIfExists('travel_routes');
    }
};
