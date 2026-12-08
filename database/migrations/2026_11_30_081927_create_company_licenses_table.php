
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_licenses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained()
                ->cascadeOnDelete();

            // Stripe subscription reference
            $table->string('stripe_subscription_id')->nullable()->unique();
            $table->string('stripe_price_id')->nullable();

            // License status
            $table->string('status')->default('pending');
            // pending, active, expired, suspended, cancelled

            // Subscription period
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();

            // Company usage limits
            $table->unsignedInteger('max_technicians')->default(5);
            $table->unsignedInteger('max_devices')->default(5);

            // Last successful online validation
            $table->timestamp('last_validated_at')->nullable();

            $table->timestamps();

            $table->index(['company_id', 'status']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_licenses');
    }
};
