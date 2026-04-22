<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audits', function (Blueprint $table) {
            $table->id();

            // Who made the change (polymorphic to support multiple guard user models)
            $table->nullableMorphs('user');

            // Which model was changed
            $table->morphs('auditable');

            // What happened
            $table->string('event'); // created, updated, deleted, restored

            // What changed (null-safe for created/deleted events)
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();

            // Optional context
            $table->text('reason')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            $table->timestamps();

            // Common query patterns
            $table->index(['auditable_type', 'auditable_id', 'created_at']);
            $table->index(['user_id', 'user_type']);
            $table->index('event');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audits');
    }
};
