<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->morphs('notifiable'); // Polymorphic relation for different recipients
            $table->foreignId('company_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('delivery_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('package_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('type'); // notification class name
            $table->enum('category', [
                'package_status',
                'delivery_status',
                'delivery_location',
                'system_alert',
                'customer_feedback'
            ]);
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable(); // Additional notification data
            $table->timestamp('read_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->enum('status', ['pending', 'sent', 'failed'])->default('pending');
            $table->string('channel')->default('database'); // database, mail, sms, push
            $table->text('failure_reason')->nullable();
            $table->timestamps();

            // Indexes for efficient querying
            $table->index(['notifiable_type', 'notifiable_id', 'created_at']);
            $table->index(['company_id', 'created_at']);
            $table->index(['package_id', 'created_at']);
            $table->index(['delivery_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
