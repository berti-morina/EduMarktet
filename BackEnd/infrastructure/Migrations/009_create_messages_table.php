<?php

class CreateMessagesTable
{
    public function up($db)
    {
        $sql = "
            CREATE TABLE IF NOT EXISTS messages (
                message_id INT AUTO_INCREMENT PRIMARY KEY,
                sender_id INT NOT NULL,
                receiver_id INT NOT NULL,
                content TEXT NOT NULL,
                sent_date DATE NOT NULL,
                sent_time TIME NOT NULL,
                FOREIGN KEY (sender_id) REFERENCES users(user_id) ON DELETE CASCADE,
                FOREIGN KEY (receiver_id) REFERENCES users(user_id) ON DELETE CASCADE
            )
        ";

        $db->exec($sql);
    }

    public function down($db)
    {
        $sql = "DROP TABLE IF EXISTS messages";

        $db->exec($sql);
    }
}
