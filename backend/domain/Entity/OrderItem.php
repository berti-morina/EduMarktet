<?php

class OrderItem
{
    private $listing_id;
    private $quantity;
    private $price_at_moment;
    private $order_id;
    private $item_id;

    public function __construct(
        $listing_id,
        $quantity,
        $price_at_moment,
        $order_id = null,
        $item_id = null
    ) {
        $this->listing_id = $listing_id;
        $this->quantity = $quantity;
        $this->price_at_moment = $price_at_moment;
        $this->order_id = $order_id;
        $this->item_id = $item_id;
    }

    public function getListingId()
    {
        return $this->listing_id;
    }

    public function getQuantity()
    {
        return $this->quantity;
    }

    public function getPriceAtMoment()
    {
        return $this->price_at_moment;
    }

    public function getOrderId()
    {
        return $this->order_id;
    }

    public function getItemId()
    {
        return $this->item_id;
    }
}
