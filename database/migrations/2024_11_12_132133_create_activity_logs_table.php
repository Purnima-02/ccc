<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', static function (Blueprint $table) {
            $table->uuid('id')->unique()->primary();
            $table->string('action_type');
            $table->text('description')->nullable();
            $table->string('ip_address', 45);
            $table->foreignIdFor(User::class, 'user_id')->constrained('users');
            $table->foreignIdFor(User::class, 'modified_by')->constrained('users');
            $table->foreignIdFor(User::class, 'added_by')->constrained('users');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
