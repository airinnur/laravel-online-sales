
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->unsignedBigInteger('user_id');

            $table->unsignedBigInteger('shipping_service_id');

            $table->string('recipient_name', 120);

            $table->string('phone', 30);

            $table->text('address');

            $table->string('shipping_courier');

            $table->string('shipping_service');

            $table->string('shipping_eta');

            $table->decimal('subtotal', 12, 2);

            $table->decimal('shipping_cost', 12, 2);

            $table->decimal('grand_total', 12, 2);

            $table->string('status')->default('pending');

            $table->timestamp('ordered_at');

            $table->unsignedBigInteger('validated_by')->nullable();

            $table->timestamp('validated_at')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {

            $table->dropColumn([
                'user_id',
                'shipping_service_id',
                'recipient_name',
                'phone',
                'address',
                'shipping_courier',
                'shipping_service',
                'shipping_eta',
                'subtotal',
                'shipping_cost',
                'grand_total',
                'status',
                'ordered_at',
                'validated_by',
                'validated_at',
            ]);

        });
    }
};
