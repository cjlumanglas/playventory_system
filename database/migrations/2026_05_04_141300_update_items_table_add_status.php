<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            if (!Schema::hasColumn('items', 'status')) {
                $table->enum('status', ['available', 'borrowed', 'damaged', 'lost', 'under_repair'])->default('available');
            }
            if (!Schema::hasColumn('items', 'condition')) {
                $table->enum('condition', ['good', 'fair', 'damaged', 'lost'])->default('good');
            }
            if (!Schema::hasColumn('items', 'type')) {
                $table->enum('type', ['game', 'console', 'accessory'])->default('game');
            }
            if (!Schema::hasColumn('items', 'platform')) {
                $table->string('platform', 50)->nullable();
            }
            if (!Schema::hasColumn('items', 'serial_number')) {
                $table->string('serial_number', 100)->unique()->nullable();
            }
            if (!Schema::hasColumn('items', 'replacement_cost')) {
                $table->decimal('replacement_cost', 10, 2)->default(0.00);
            }
            if (!Schema::hasColumn('items', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('items', 'image')) {
                $table->string('image')->nullable();
            }
            if (!Schema::hasColumn('items', 'borrow_count')) {
                $table->integer('borrow_count')->default(0);
            }
            if (!Schema::hasColumn('items', 'max_borrow_days')) {
                $table->integer('max_borrow_days')->default(3);
            }
            if (!Schema::hasColumn('items', 'late_fee_per_day')) {
                $table->decimal('late_fee_per_day', 8, 2)->default(50.00);
            }
            if (!Schema::hasColumn('items', 'notes')) {
                $table->text('notes')->nullable();
            }
            if (!Schema::hasColumn('items', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn([
                'status', 'condition', 'type', 'platform', 'serial_number',
                'replacement_cost', 'description', 'image', 'borrow_count',
                'max_borrow_days', 'late_fee_per_day', 'notes', 'deleted_at'
            ]);
        });
    }
};