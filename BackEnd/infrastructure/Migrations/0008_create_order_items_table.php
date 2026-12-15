<?php

class CreateOrderItemsTable
{
    public function up($db)
    {
        $sql = "
            CREATE TABLE IF NOT EXISTS order_items (
                item_id INT AUTO_INCREMENT PRIMARY KEY,
                order_id INT NOT NULL,
                listing_id INT NOT NULL,
                quantity INT NOT NULL DEFAULT 1,
                price_at_moment DECIMAL(10,2) NOT NULL,
                FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
                FOREIGN KEY (listing_id) REFERENCES listings(listing_id) ON DELETE CASCADE
            )
        ";

        $db->exec($sql);
    }

    public function down($db)
    {
        $sql = "DROP TABLE IF EXISTS order_items";

        $db->exec($sql);
    }
}
