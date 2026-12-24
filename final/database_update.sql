-- PawNest database update for an existing final-term database.
-- This script does not drop tables or remove any existing project data.
USE pawnest;

-- Match the midterm Rider page: order 1048 is assigned and waiting to be picked up.
UPDATE orders
SET status = 'ready'
WHERE order_id = 1048 AND rider_id = 6 AND status = 'processing';

-- Restore the three delivered orders that were visible in the midterm Rider history.
INSERT INTO orders
    (order_id, customer_id, rider_id, delivery_type, delivery_address, total_amount, status, created_at, delivered_at)
VALUES
    (1033, 4, 6, 'home', 'Uttara 7, Dhaka', 15100, 'delivered', '2026-11-15 18:10:00', '2026-11-15 18:10:00'),
    (1035, 5, 6, 'home', 'Banani, Dhaka', 1900, 'delivered', NOW() - INTERVAL 29 HOUR, NOW() - INTERVAL 28 HOUR),
    (1037, 4, 6, 'home', 'Dhanmondi 27, Dhaka', 9100, 'delivered', NOW() - INTERVAL 27 HOUR, NOW() - INTERVAL 26 HOUR)
ON DUPLICATE KEY UPDATE
    customer_id = VALUES(customer_id),
    rider_id = VALUES(rider_id),
    delivery_type = VALUES(delivery_type),
    delivery_address = VALUES(delivery_address),
    total_amount = VALUES(total_amount),
    status = VALUES(status),
    created_at = VALUES(created_at),
    delivered_at = VALUES(delivered_at);

-- Replace the item rows for these three sample orders to avoid duplicates on re-run.
DELETE FROM order_items WHERE order_id IN (1033, 1035, 1037);

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
    (1033, 3, 1, 15000),
    (1035, 20, 1, 1500),
    (1035, 24, 1, 300),
    (1037, 11, 1, 9000);
