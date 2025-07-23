<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', static function (Blueprint $table) {
            $table->string('latitude')->nullable()->after('model_id');
            $table->string('longitude')->nullable()->after('latitude');
            $table->string('user_agent')->nullable()->after('longitude');
            $table->string('referer')->nullable()->after('user_agent');
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', static function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'user_agent', 'referer']);
        });
    }
};
