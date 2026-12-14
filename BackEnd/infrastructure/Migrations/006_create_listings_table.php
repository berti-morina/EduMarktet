<?php

class CreateListingsTable
{
    public function up($db)
    {
        $sql = "
            CREATE TABLE IF NOT EXISTS listings (
                listing_id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                material_id INT NOT NULL,
                title VARCHAR(150) NOT NULL,
                description TEXT,
                published_at DATE NOT NULL,
                status ENUM('active', 'reserved', 'closed') NOT NULL DEFAULT 'active',
                listing_type ENUM('sale', 'free', 'exchange') NOT NULL,
                price DECIMAL(10,2) NULL,
                pickup_method VARCHAR(150) NULL,
                wanted_material VARCHAR(150) NULL,
                FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
                FOREIGN KEY (material_id) REFERENCES materials(material_id) ON DELETE CASCADE
            )
        ";

        $db->exec($sql);
    }

    public function down($db)
    {
        $sql = "DROP TABLE IF EXISTS listings";

        $db->exec($sql);
    }
}
