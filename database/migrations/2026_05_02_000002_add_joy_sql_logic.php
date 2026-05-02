<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Функція: Визначення вікової групи (Критерій 8)
        DB::unprepared("
            CREATE FUNCTION fn_GetAgeCategory(p_age INT) 
            RETURNS VARCHAR(50)
            DETERMINISTIC
            BEGIN
                IF p_age <= 3 THEN RETURN 'Для малечі (0-3)';
                ELSEIF p_age <= 7 THEN RETURN 'Для дошкільнят (4-7)';
                ELSEIF p_age <= 12 THEN RETURN 'Для школярів (8-12)';
                ELSE RETURN 'Для підлітків (13+)';
                END IF;
            END
        ");

        // 2. Процедура: Ініціалізація замовлення (Критерій 7)
        DB::unprepared("
            CREATE PROCEDURE sp_InitJoyOrder(
                IN p_user_id INT,
                OUT p_order_id INT
            )
            BEGIN
                INSERT INTO orders (user_id, total_price, status, created_at, updated_at) 
                VALUES (p_user_id, 0, 'pending', NOW(), NOW());
                SET p_order_id = LAST_INSERT_ID();
            END
        ");

        // 3. Складний ТРИГЕР: Знижка за опт (Критерій 9)
        DB::unprepared("
            CREATE TRIGGER tr_JoyDiscountTrigger
            AFTER INSERT ON order_items
            FOR EACH ROW
            BEGIN
                DECLARE v_discount DECIMAL(10,2) DEFAULT 0;
                
                -- Якщо купують 3 і більше однакових іграшок - знижка 10% на суму рядка
                IF NEW.quantity >= 3 THEN
                    SET v_discount = (NEW.price * NEW.quantity) * 0.10;
                END IF;

                UPDATE orders 
                SET total_price = total_price + (NEW.price * NEW.quantity) - v_discount,
                    discount_amount = discount_amount + v_discount,
                    updated_at = NOW()
                WHERE id = NEW.order_id;
            END
        ");

        // 4. КУРСОР: Сезонна зміна цін (Критерій 10)
        DB::unprepared("
            CREATE PROCEDURE sp_ApplyCategoryDiscount(IN p_cat_id INT, IN p_percent INT)
            BEGIN
                DECLARE done INT DEFAULT FALSE;
                DECLARE v_prod_id INT;
                DECLARE v_old_price DECIMAL(10,2);
                
                DECLARE cur CURSOR FOR 
                    SELECT id, price FROM products WHERE category_id = p_cat_id;
                
                DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;

                OPEN cur;
                read_loop: LOOP
                    FETCH cur INTO v_prod_id, v_old_price;
                    IF done THEN LEAVE read_loop; END IF;
                    
                    -- Знижуємо ціну через курсор
                    UPDATE products 
                    SET price = v_old_price * (1 - p_percent/100) 
                    WHERE id = v_prod_id;
                END LOOP;
                CLOSE cur;
            END
        ");
    }

    public function down(): void
    {
        DB::unprepared("DROP FUNCTION IF EXISTS fn_GetAgeCategory");
        DB::unprepared("DROP PROCEDURE IF EXISTS sp_InitJoyOrder");
        DB::unprepared("DROP TRIGGER IF EXISTS tr_JoyDiscountTrigger");
        DB::unprepared("DROP PROCEDURE IF EXISTS sp_ApplyCategoryDiscount");
    }
};
