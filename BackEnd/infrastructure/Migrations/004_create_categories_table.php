<?php

class CreateCategoriesTable
{
    public function up($db)
    {
        $sql = "
            CREATE TABLE IF NOT EXISTS categories (
                category_id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL UNIQUE,
                description VARCHAR(255)
            )
        ";

        $db->exec($sql);
    }

    public function down($db)
    {
        $sql = "DROP TABLE IF EXISTS categories";

        $db->exec($sql);
    }
}
