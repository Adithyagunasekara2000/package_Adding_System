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
        Schema::create('package_extension_requests', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('user_id');
    $table->unsignedBigInteger('user_package_limitation_id'); // refers to purchased package
    $table->enum('extend_type', ['time', 'quantity', 'both']);
    $table->integer('additional_quantity')->nullable();
    $table->integer('additional_time')->nullable();
    $table->enum('time_unit', ['minutes', 'hours', 'days'])->nullable();
    $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
    $table->timestamps();

    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    $table->foreign('user_package_limitation_id')->references('id')->on('user_package_limitations')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('package_extension_requests');
    }
};
