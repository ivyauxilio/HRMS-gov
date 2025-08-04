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
        Schema::create('undertime_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('created_by');

            $table->enum('leave_type', ['vacation', 'sick']);
            $table->enum('pay_type', ['with_pay', 'without_pay']);

            $table->time('undertime_duration'); // Format: HH:MM:SS
            $table->integer('undertime_seconds'); // Total duration in seconds
            $table->date('date_of_leave');

            $table->timestamps();

            // Optional: foreign key if you have a users table
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('undertime_requests');
    }
};