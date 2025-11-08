<?php

use App\Enums\StatusBookingEnum;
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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('travel_route_id')->constrained('travel_routes', 'id')->onDelete('cascade');
            $table->foreignId('seat_id')->constrained('seats', 'id')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users', 'id')->onDelete('cascade');
            $table->string('proof_of_transfer');
            $table->enum('status', [StatusBookingEnum::Berhasil->value, StatusBookingEnum::dibatalkan->value, StatusBookingEnum::Ditolak->value, StatusBookingEnum::Pending->value]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['travel_route_id']);
            $table->dropForeign(['seat_id']);
            $table->dropForeign(['user_id']);
        });
        Schema::dropIfExists('bookings');
    }
};
