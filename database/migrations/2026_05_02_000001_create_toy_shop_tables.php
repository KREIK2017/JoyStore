<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Категорії
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); 
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        // 2. Товари (Додаємо вік!)
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('stock')->default(0);
            $table->integer('min_age')->default(0); // Нове поле для іграшок
            $table->timestamps();
            
            $table->index(['name', 'min_age']); // Складений індекс
        });

        DB::statement("ALTER TABLE products ADD CONSTRAINT chk_price CHECK (price > 0)");
        DB::statement("ALTER TABLE products ADD CONSTRAINT chk_age CHECK (min_age >= 0)");

        // 3. Замовлення (Додаємо поле знижки)
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->decimal('total_price', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0); // Поле для знижки
            $table->enum('status', ['pending', 'paid', 'shipped', 'cancelled'])->default('pending');
            $table->timestamps();
        });

        // 4. Позиції замовлення
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity');
            $table->decimal('price', 10, 2);
        });

        // АВТО-КАТЕГОРІЇ ДЛЯ ІГРАШОК
        DB::table('categories')->insert([
            ['name' => 'Конструктори LEGO', 'slug' => 'lego', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Настільні ігри', 'slug' => 'board-games', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'М\'які іграшки', 'slug' => 'soft-toys', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Радіокеровані моделі', 'slug' => 'rc-models', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};
