<?php

use App\Support\Check;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Modul akun dan kendaraan: roles, role_user, addresses,
 * vehicle_types, vehicle_brands, vehicle_models, user_vehicles.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 30)->unique();
            $table->string('label', 50);
        });

        Schema::create('role_user', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('role_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->nullable();
            $table->primary(['user_id', 'role_id']);
        });

        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('label', 50);
            $table->string('recipient_name', 100);
            $table->string('phone', 20);
            $table->string('street');
            $table->string('district', 100);
            $table->string('city', 100);
            $table->string('province', 100);
            $table->char('postal_code', 5);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });

        Schema::create('vehicle_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 20)->unique();
        });

        Schema::create('vehicle_brands', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60)->unique();
        });

        Schema::create('vehicle_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_type_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('vehicle_brand_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->string('name', 80);
            $table->unsignedSmallInteger('year_start');
            $table->unsignedSmallInteger('year_end')->nullable();
            $table->unique(['vehicle_brand_id', 'vehicle_type_id', 'name'], 'uq_vehicle_models_brand_type_name');
        });
        Check::add('vehicle_models', 'ck_vehicle_models_1', 'year_end IS NULL OR year_end >= year_start');

        Schema::create('user_vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('vehicle_model_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedSmallInteger('year');
            $table->string('nickname', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_vehicles');
        Schema::dropIfExists('vehicle_models');
        Schema::dropIfExists('vehicle_brands');
        Schema::dropIfExists('vehicle_types');
        Schema::dropIfExists('addresses');
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('roles');
    }
};
