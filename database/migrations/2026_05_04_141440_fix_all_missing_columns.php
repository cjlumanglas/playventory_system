<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fix items table
        if (Schema::hasTable('items')) {
            Schema::table('items', function (Blueprint $table) {
                if (!Schema::hasColumn('items', 'category_id')) {
                    $table->foreignId('category_id')->nullable()->constrained()->onDelete('cascade');
                }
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
                    $table->string('serial_number', 100)->nullable();
                }
                if (!Schema::hasColumn('items', 'replacement_cost')) {
                    $table->decimal('replacement_cost', 10, 2)->default(0.00);
                }
                if (!Schema::hasColumn('items', 'borrow_count')) {
                    $table->integer('borrow_count')->default(0);
                }
                if (!Schema::hasColumn('items', 'deleted_at')) {
                    $table->softDeletes();
                }
            });
        }

        // Fix borrow_requests table
        if (Schema::hasTable('borrow_requests')) {
            Schema::table('borrow_requests', function (Blueprint $table) {
                if (!Schema::hasColumn('borrow_requests', 'user_id')) {
                    $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
                }
                if (!Schema::hasColumn('borrow_requests', 'item_id')) {
                    $table->foreignId('item_id')->nullable()->constrained()->onDelete('cascade');
                }
                if (!Schema::hasColumn('borrow_requests', 'approved_by')) {
                    $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
                }
                if (!Schema::hasColumn('borrow_requests', 'status')) {
                    $table->enum('status', ['pending', 'approved', 'rejected', 'borrowed', 'returned', 'overdue', 'cancelled'])->default('pending');
                }
                if (!Schema::hasColumn('borrow_requests', 'due_date')) {
                    $table->date('due_date')->nullable();
                }
                if (!Schema::hasColumn('borrow_requests', 'returned_at')) {
                    $table->timestamp('returned_at')->nullable();
                }
                if (!Schema::hasColumn('borrow_requests', 'condition_before')) {
                    $table->string('condition_before')->nullable();
                }
                if (!Schema::hasColumn('borrow_requests', 'condition_after')) {
                    $table->string('condition_after')->nullable();
                }
                if (!Schema::hasColumn('borrow_requests', 'rejection_reason')) {
                    $table->text('rejection_reason')->nullable();
                }
                if (!Schema::hasColumn('borrow_requests', 'notes')) {
                    $table->text('notes')->nullable();
                }
                if (!Schema::hasColumn('borrow_requests', 'requested_at')) {
                    $table->timestamp('requested_at')->nullable();
                }
                if (!Schema::hasColumn('borrow_requests', 'approved_at')) {
                    $table->timestamp('approved_at')->nullable();
                }
                if (!Schema::hasColumn('borrow_requests', 'rejected_at')) {
                    $table->timestamp('rejected_at')->nullable();
                }
            });
        }

        // Fix penalties table
        if (Schema::hasTable('penalties')) {
            Schema::table('penalties', function (Blueprint $table) {
                if (!Schema::hasColumn('penalties', 'borrow_request_id')) {
                    $table->foreignId('borrow_request_id')->nullable()->constrained()->onDelete('cascade');
                }
                if (!Schema::hasColumn('penalties', 'user_id')) {
                    $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
                }
                if (!Schema::hasColumn('penalties', 'issued_by')) {
                    $table->foreignId('issued_by')->nullable()->constrained('users')->onDelete('set null');
                }
                if (!Schema::hasColumn('penalties', 'type')) {
                    $table->enum('type', ['overdue', 'damaged', 'lost'])->nullable();
                }
                if (!Schema::hasColumn('penalties', 'amount')) {
                    $table->decimal('amount', 10, 2)->default(0);
                }
                if (!Schema::hasColumn('penalties', 'reason')) {
                    $table->text('reason')->nullable();
                }
                if (!Schema::hasColumn('penalties', 'status')) {
                    $table->enum('status', ['unpaid', 'paid', 'waived', 'disputed'])->default('unpaid');
                }
                if (!Schema::hasColumn('penalties', 'paid_at')) {
                    $table->timestamp('paid_at')->nullable();
                }
                if (!Schema::hasColumn('penalties', 'payment_method')) {
                    $table->string('payment_method', 50)->nullable();
                }
                if (!Schema::hasColumn('penalties', 'payment_reference')) {
                    $table->string('payment_reference', 100)->nullable();
                }
                if (!Schema::hasColumn('penalties', 'admin_notes')) {
                    $table->text('admin_notes')->nullable();
                }
                if (!Schema::hasColumn('penalties', 'damage_severity')) {
                    $table->enum('damage_severity', ['minor', 'severe'])->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        //
    }
};