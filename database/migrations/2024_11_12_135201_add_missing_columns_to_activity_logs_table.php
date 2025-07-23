<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', static function (Blueprint $table) {
            $table->string('url')->after('description')->nullable();
            $table->string('model_class')->nullable()->after('url');
            $table->string('model_id')->nullable()->after('model_class');
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', static function (Blueprint $table) {
            $table->dropColumn(['url', 'model_class', 'model_id']);
        });
    }
};
