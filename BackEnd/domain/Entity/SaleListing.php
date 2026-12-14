<?php

require_once __DIR__ . "/Listing.php";

class SaleListing extends Listing
{
    private $price;

    public function __construct(
        $user_id,
        $material_id,
        $title,
        $description,
        $published_at,
        $price,
        $status = "active",
        $listing_id = null
    ) {
        parent::__construct($user_id, $material_id, $title, $description, $published_at, $status, $listing_id);
        $this->price = $price;
    }

    public function getType()
    {
        return "sale";
    }

    public function getPrice()
    {
        return $this->price;
    }
}
