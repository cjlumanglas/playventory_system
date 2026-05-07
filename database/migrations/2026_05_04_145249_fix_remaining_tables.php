<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fix borrow_requests table
        if (!Schema::hasTable('borrow_requests')) {
            Schema::create('borrow_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('item_id')->constrained()->onDelete('cascade');
                $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
                $table->enum('status', ['pending', 'approved', 'rejected', 'borrowed', 'returned', 'overdue', 'cancelled'])->default('pending');
                $table->date('due_date')->nullable();
                $table->timestamp('returned_at')->nullable();
                $table->string('condition_before')->nullable();
                $table->string('condition_after')->nullable();
                $table->text('rejection_reason')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('borrow_requests', function (Blueprint $table) {
                if (!Schema::hasColumn('borrow_requests', 'user_id')) $table->foreignId('user_id')->constrained()->onDelete('cascade');
                if (!Schema::hasColumn('borrow_requests', 'item_id')) $table->foreignId('item_id')->constrained()->onDelete('cascade');
                if (!Schema::hasColumn('borrow_requests', 'status')) $table->enum('status', ['pending', 'approved', 'rejected', 'borrowed', 'returned', 'overdue', 'cancelled'])->default('pending');
                if (!Schema::hasColumn('borrow_requests', 'due_date')) $table->date('due_date')->nullable();
                if (!Schema::hasColumn('borrow_requests', 'returned_at')) $table->timestamp('returned_at')->nullable();
                if (!Schema::hasColumn('borrow_requests', 'condition_before')) $table->string('condition_before')->nullable();
                if (!Schema::hasColumn('borrow_requests', 'condition_after')) $table->string('condition_after')->nullable();
                if (!Schema::hasColumn('borrow_requests', 'rejection_reason')) $table->text('rejection_reason')->nullable();
                if (!Schema::hasColumn('borrow_requests', 'notes')) $table->text('notes')->nullable();
                if (!Schema::hasColumn('borrow_requests', 'approved_by')) $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            });
        }

        // Fix penalties table
        if (!Schema::hasTable('penalties')) {
            Schema::create('penalties', function (Blueprint $table) {
                $table->id();
                $table->foreignId('borrow_request_id')->nullable()->constrained()->onDelete('cascade');
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('issued_by')->nullable()->constrained('users')->onDelete('set null');
                $table->enum('type', ['overdue', 'damaged', 'lost']);
                $table->enum('damage_severity', ['minor', 'severe'])->nullable();
                $table->decimal('amount', 10, 2);
                $table->text('reason')->nullable();
                $table->text('admin_notes')->nullable();
                $table->enum('status', ['unpaid', 'paid', 'waived', 'disputed'])->default('unpaid');
                $table->timestamp('paid_at')->nullable();
                $table->string('payment_method', 50)->nullable();
                $table->string('payment_reference', 100)->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('penalties', function (Blueprint $table) {
                if (!Schema::hasColumn('penalties', 'user_id')) $table->foreignId('user_id')->constrained()->onDelete('cascade');
                if (!Schema::hasColumn('penalties', 'type')) $table->enum('type', ['overdue', 'damaged', 'lost']);
                if (!Schema::hasColumn('penalties', 'amount')) $table->decimal('amount', 10, 2);
                if (!Schema::hasColumn('penalties', 'status')) $table->enum('status', ['unpaid', 'paid', 'waived', 'disputed'])->default('unpaid');
                if (!Schema::hasColumn('penalties', 'reason')) $table->text('reason')->nullable();
                if (!Schema::hasColumn('penalties', 'borrow_request_id')) $table->foreignId('borrow_request_id')->nullable()->constrained()->onDelete('cascade');
                if (!Schema::hasColumn('penalties', 'issued_by')) $table->foreignId('issued_by')->nullable()->constrained('users')->onDelete('set null');
            });
        }

        // Fix activity_logs table
        if (!Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('action', 100);
                $table->text('description')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('activity_logs', function (Blueprint $table) {
                if (!Schema::hasColumn('activity_logs', 'user_id')) $table->foreignId('user_id')->constrained()->onDelete('cascade');
                if (!Schema::hasColumn('activity_logs', 'action')) $table->string('action', 100);
                if (!Schema::hasColumn('activity_logs', 'description')) $table->text('description')->nullable();
            });
        }
    }

    public function down(): void
    {
        //
    }
};