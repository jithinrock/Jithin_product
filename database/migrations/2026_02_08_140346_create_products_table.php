<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_code',5)->unique();
            $table->string('product_name')->unique();
            $table->text('description')->nullable();
            $table->decimal('price',10,2);
            $table->json('images')->nullable();
            $table->dateTime('launch_date');
            $table->json('fabric_colors');
            $table->string('production_country');
            $table->string('production_state');
            $table->integer('available_stock');
            $table->enum('product_status',['Active','Inactive'])->default('Active');
            $table->float('discount')->nullable();
            $table->float('tax')->default(18);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
