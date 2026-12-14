<?php

class CreateUsersTable
{
    public function up($db)
    {
        $sql = "
            CREATE TABLE users (
                user_id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                surname VARCHAR(100) NOT NULL,
                email VARCHAR(150) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                telephone_number VARCHAR(20) NOT NULL,
                role ENUM('admin', 'student') NOT NULL DEFAULT 'student'
            )
        ";

        $db->exec($sql);
    }

    public function down($db)
    {
        $sql = "DROP TABLE IF EXISTS users";

        $db->exec($sql);
    }
}