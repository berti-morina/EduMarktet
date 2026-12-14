<?php

class Message
{
    private $sender_id;
    private $receiver_id;
    private $content;
    private $sent_date;
    private $sent_time;
    private $message_id;

    public function __construct(
        $sender_id,
        $receiver_id,
        $content,
        $sent_date,
        $sent_time,
        $message_id = null
    ) {
        $this->sender_id = $sender_id;
        $this->receiver_id = $receiver_id;
        $this->content = $content;
        $this->sent_date = $sent_date;
        $this->sent_time = $sent_time;
        $this->message_id = $message_id;
    }

    public function getSenderId()
    {
        return $this->sender_id;
    }

    public function getReceiverId()
    {
        return $this->receiver_id;
    }

    public function getContent()
    {
        return $this->content;
    }

    public function getSentDate()
    {
        return $this->sent_date;
    }

    public function getSentTime()
    {
        return $this->sent_time;
    }

    public function getMessageId()
    {
        return $this->message_id;
    }
}
