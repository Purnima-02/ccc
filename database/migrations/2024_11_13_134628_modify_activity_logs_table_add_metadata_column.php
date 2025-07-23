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
        Schema::table('activity_logs', static function (Blueprint $table) {
            $table->jsonb('metadata')->nullable()->after('ip_address');

            $table->dropColumn(['latitude', 'longitude', 'city', 'country', 'referer']);
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', static function (Blueprint $table) {
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->string('referer')->nullable();

            $table->dropColumn('metadata');
        });
    }
};
