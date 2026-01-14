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
        Schema::table('events', function (Blueprint $table) {
            // Rename columns
            $table->renameColumn('name', 'title');
            $table->renameColumn('event_date', 'start_date');
            $table->renameColumn('quota', 'max_participants');
            
            // Add new columns
            $table->dateTime('end_date')->after('start_date');
            $table->string('banner_image')->nullable()->after('description');
            
            // Drop columns that are not needed
            $table->dropColumn(['registration_start', 'registration_end', 'remaining_quota', 'price']);
            
            // Update status enum to include 'cancelled'
            $table->dropColumn('status');
        });
        
        Schema::table('events', function (Blueprint $table) {
            $table->enum('status', ['draft', 'published', 'cancelled'])->default('draft');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Reverse the changes
            $table->renameColumn('title', 'name');
            $table->renameColumn('start_date', 'event_date');
            $table->renameColumn('max_participants', 'quota');
            
            $table->dropColumn(['end_date', 'banner_image', 'status']);
            
            $table->dateTime('registration_start');
            $table->dateTime('registration_end');
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('remaining_quota');
            $table->enum('status', ['draft', 'published'])->default('draft');
        });
    }
};
