<?php

class Order
{
    private $user_id;
    private $total_price;
    private $status;
    private $order_id;

    public function __construct(
        $user_id,
        $total_price,
        $status = "pending",
        $order_id = null
    ) {
        $this->user_id = $user_id;
        $this->total_price = $total_price;
        $this->status = $status;
        $this->order_id = $order_id;
    }

    public function getUserId()
    {
        return $this->user_id;
    }

    public function getTotalPrice()
    {
        return $this->total_price;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function getOrderId()
    {
        return $this->order_id;
    }
}
