<?php

use App\Support\Check;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Modul toko dan katalog: stores, seller_verifications, categories, products,
 * product_images, product_compatibilities, listing_moderations, wishlists.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->text('description')->nullable();
            $table->string('city', 100);
            $table->string('address');
            $table->string('whatsapp', 20);
            $table->boolean('cod_enabled')->default(false);
            $table->unsignedInteger('shipping_fee')->default(0);
            $table->enum('verification_status', ['belum_mengajukan', 'menunggu', 'disetujui', 'ditolak', 'ditangguhkan'])
                ->default('belum_mengajukan')->index();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('seller_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('ktp_name', 100);
            $table->string('ktp_photo_path');
            $table->string('phone', 20);
            $table->string('address');
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->string('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
        Check::add('seller_verifications', 'ck_seller_verifications_1', "status <> 'ditolak' OR rejection_reason IS NOT NULL");

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('name', 80);
            $table->string('slug', 100)->unique();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('category_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->string('part_brand', 80)->nullable();
            $table->string('part_number', 60)->nullable();
            $table->text('description');
            $table->unsignedInteger('price');
            $table->unsignedSmallInteger('stock')->default(1);
            $table->enum('condition_grade', ['bekas_sangat_baik', 'bekas_baik', 'bekas_cukup', 'perlu_perbaikan', 'rekondisi']);
            $table->boolean('has_defects');
            $table->text('defect_notes')->nullable();
            $table->string('completeness');
            $table->enum('functional_status', ['berfungsi_normal', 'berfungsi_sebagian', 'tidak_berfungsi', 'belum_diuji']);
            $table->enum('status', ['draf', 'menunggu_moderasi', 'tayang', 'ditolak', 'nonaktif', 'habis', 'diturunkan'])->default('draf');
            $table->timestamp('published_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'category_id']);
            $table->index(['store_id', 'status']);
            $table->index(['status', 'price']);
        });
        Check::add('products', 'ck_products_1', 'has_defects = 0 OR defect_notes IS NOT NULL');
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            Schema::table('products', fn (Blueprint $table) => $table->fullText(['name', 'description'], 'ft_products_name_description'));
        }

        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('path');
            $table->enum('angle', ['depan', 'belakang_samping', 'detail', 'lainnya']);
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->unsignedSmallInteger('width')->nullable();
            $table->unsignedSmallInteger('height')->nullable();
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('product_compatibilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('vehicle_model_id')->constrained()->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedSmallInteger('year_start');
            $table->unsignedSmallInteger('year_end')->nullable();
            $table->unique(['product_id', 'vehicle_model_id', 'year_start'], 'uq_product_compat_product_model_year');
            $table->index(['vehicle_model_id', 'year_start', 'year_end'], 'idx_product_compat_model_years');
        });
        Check::add('product_compatibilities', 'ck_product_compatibilities_1', 'year_end IS NULL OR year_end >= year_start');

        Schema::create('listing_moderations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('admin_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('decision', ['disetujui', 'ditolak']);
            $table->enum('reason_code', ['foto_tidak_asli', 'deskripsi_tidak_cocok', 'data_kendaraan_salah', 'barang_terlarang', 'lainnya'])->nullable();
            $table->string('note')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index(['product_id', 'created_at']);
        });
        Check::add('listing_moderations', 'ck_listing_moderations_1', "decision = 'disetujui' OR reason_code IS NOT NULL");

        Schema::create('wishlists', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamp('created_at')->nullable();
            $table->primary(['user_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
        Schema::dropIfExists('listing_moderations');
        Schema::dropIfExists('product_compatibilities');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('seller_verifications');
        Schema::dropIfExists('stores');
    }
};
