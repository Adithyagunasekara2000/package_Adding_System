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
        Schema::create('subcategories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained('packages')->onDelete('cascade');
            $table->string('name');
            $table->decimal('price', 8, 2);
            $table->string('limit_type')->nullable(); // quantity, time, both
            $table->integer('quantity')->nullable();
            $table->integer('time_period')->nullable();
            $table->string('pdf_file')->nullable();
            $table->text('video_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
 Schema::table('subcategories', function (Blueprint $table) {
        $table->dropColumn(['pdf_path', 'video_url']);
    });    }
};
