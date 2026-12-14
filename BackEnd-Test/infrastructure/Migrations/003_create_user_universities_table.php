<?php

class CreateUserUniversitiesTable
{
    public function up($db)
    {
        $sql = "
            CREATE TABLE IF NOT EXISTS user_universities (
                user_id INT NOT NULL,
                university_id INT NOT NULL,
                PRIMARY KEY (user_id, university_id),
                FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
                FOREIGN KEY (university_id) REFERENCES universities(university_id) ON DELETE CASCADE
            )
        ";

        $db->exec($sql);
    }

    public function down($db)
    {
        $sql = "DROP TABLE IF EXISTS user_universities";

        $db->exec($sql);
    }
}
