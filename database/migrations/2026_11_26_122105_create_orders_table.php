
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->restrictOnDelete();

            $table->string('order_number')->unique();
            $table->decimal('total_amount', 15, 2);

            $table->enum('status', [
                'menunggu',
                'diproses',
                'dikirim',
                'selesai',
                'dibatalkan'
            ])->default('menunggu');

            $table->text('shipping_address');
            $table->string('payment_method');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
