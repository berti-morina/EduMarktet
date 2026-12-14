<?php

class CreateExchangeRequestsTable
{
    public function up($db)
    {
        $sql = "
            CREATE TABLE IF NOT EXISTS exchange_requests (
                request_id INT AUTO_INCREMENT PRIMARY KEY,
                listing_id INT NOT NULL,
                user_id INT NOT NULL,
                material_id INT NOT NULL,
                request_date DATE NOT NULL,
                description TEXT,
                status ENUM('pending', 'accepted', 'rejected') NOT NULL DEFAULT 'pending',
                FOREIGN KEY (listing_id) REFERENCES listings(listing_id) ON DELETE CASCADE,
                FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
                FOREIGN KEY (material_id) REFERENCES materials(material_id) ON DELETE CASCADE
            )
        ";

        $db->exec($sql);
    }

    public function down($db)
    {
        $sql = "DROP TABLE IF EXISTS exchange_requests";

        $db->exec($sql);
    }
}
