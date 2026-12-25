<?php

use App\Support\Check;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Modul verifikasi pembeli dan sistem: conformities, conformity_photos,
 * complaints, reviews, notifications, admin_activity_logs, settings.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conformities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->boolean('is_conform');
            $table->text('reason')->nullable();
            $table->timestamp('created_at')->nullable();
        });
        Check::add('conformities', 'ck_conformities_1', 'is_conform = 1 OR reason IS NOT NULL');

        Schema::create('conformity_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conformity_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('path');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conformity_id')->unique()->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('status', ['terbuka', 'diterima', 'ditolak'])->default('terbuka')->index();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->string('decision_note')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->timestamps();
        });
        Check::add('reviews', 'ck_reviews_1', 'rating BETWEEN 1 AND 5');

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('admin_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('action', 60);
            $table->string('subject_type', 100);
            $table->unsignedBigInteger('subject_id');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index(['admin_id', 'created_at']);
            $table->index(['subject_type', 'subject_id']);
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 60)->primary();
            $table->string('value');
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('admin_activity_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('conformity_photos');
        Schema::dropIfExists('conformities');
    }
};
