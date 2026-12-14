<?php

class CreateUniversitiesTable
{
    public function up($db)
    {
        $sql = "
            CREATE TABLE IF NOT EXISTS universities (
                university_id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(150) NOT NULL UNIQUE,
                city VARCHAR(100) NOT NULL,
                country VARCHAR(100) NOT NULL,
                address VARCHAR(200) NOT NULL
            )
        ";

        $db->exec($sql);
    }

    public function down($db)
    {
        $sql = "DROP TABLE IF EXISTS universities";

        $db->exec($sql);
    }
}
