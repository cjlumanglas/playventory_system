<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fix categories
        if (Schema::hasTable('categories')) {
            Schema::table('categories', function (Blueprint $table) {
                if (!Schema::hasColumn('categories', 'name')) {
                    $table->string('name', 100);
                }
                if (!Schema::hasColumn('categories', 'slug')) {
                    $table->string('slug', 100);
                }
                if (!Schema::hasColumn('categories', 'description')) {
                    $table->text('description')->nullable();
                }
                if (!Schema::hasColumn('categories', 'icon')) {
                    $table->string('icon', 50)->nullable();
                }
            });
        } else {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('slug', 100)->unique();
                $table->text('description')->nullable();
                $table->string('icon', 50)->nullable();
                $table->timestamps();
            });
        }

        // Fix items
        if (Schema::hasTable('items')) {
            Schema::table('items', function (Blueprint $table) {
                if (!Schema::hasColumn('items', 'name')) {
                    $table->string('name', 200);
                }
                if (!Schema::hasColumn('items', 'category_id')) {
                    $table->foreignId('category_id')->nullable()->constrained()->onDelete('cascade');
                }
                if (!Schema::hasColumn('items', 'type')) {
                    $table->enum('type', ['game', 'console', 'accessory'])->default('game');
                }
                if (!Schema::hasColumn('items', 'platform')) {
                    $table->string('platform', 50)->nullable();
                }
                if (!Schema::hasColumn('items', 'serial_number')) {
                    $table->string('serial_number', 100)->nullable();
                }
                if (!Schema::hasColumn('items', 'condition')) {
                    $table->enum('condition', ['good', 'fair', 'damaged', 'lost'])->default('good');
                }
                if (!Schema::hasColumn('items', 'status')) {
                    $table->enum('status', ['available', 'borrowed', 'damaged', 'lost', 'under_repair'])->default('available');
                }
                if (!Schema::hasColumn('items', 'replacement_cost')) {
                    $table->decimal('replacement_cost', 10, 2)->default(0.00);
                }
                if (!Schema::hasColumn('items', 'description')) {
                    $table->text('description')->nullable();
                }
                if (!Schema::hasColumn('items', 'borrow_count')) {
                    $table->integer('borrow_count')->default(0);
                }
                if (!Schema::hasColumn('items', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        } else {
            Schema::create('items', function (Blueprint $table) {
                $table->id();
                $table->string('name', 200);
                $table->foreignId('category_id')->constrained()->onDelete('cascade');
                $table->enum('type', ['game', 'console', 'accessory']);
                $table->string('platform', 50)->nullable();
                $table->string('serial_number', 100)->nullable();
                $table->enum('condition', ['good', 'fair', 'damaged', 'lost'])->default('good');
                $table->enum('status', ['available', 'borrowed', 'damaged', 'lost', 'under_repair'])->default('available');
                $table->decimal('replacement_cost', 10, 2)->default(0.00);
                $table->text('description')->nullable();
                $table->integer('borrow_count')->default(0);
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        //
    }
};