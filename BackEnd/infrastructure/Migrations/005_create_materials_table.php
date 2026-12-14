<?php

class CreateMaterialsTable
{
    public function up($db)
    {
        $sql = "
            CREATE TABLE IF NOT EXISTS materials (
                material_id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                category_id INT NULL,
                university_id INT NULL,
                title VARCHAR(150) NOT NULL,
                description TEXT,
                type VARCHAR(50) NOT NULL,
                material_condition VARCHAR(50) NOT NULL,
                faculty VARCHAR(150),
                image MEDIUMTEXT,
                published_at DATE NOT NULL,
                FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
                FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL,
                FOREIGN KEY (university_id) REFERENCES universities(university_id) ON DELETE SET NULL
            )
        ";

        $db->exec($sql);
    }

    public function down($db)
    {
        $sql = "DROP TABLE IF EXISTS materials";

        $db->exec($sql);
    }
}
