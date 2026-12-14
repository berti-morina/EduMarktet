<?php

require_once __DIR__ . "/Listing.php";

class FreeListing extends Listing
{
    private $pickup_method;

    public function __construct(
        $user_id,
        $material_id,
        $title,
        $description,
        $published_at,
        $pickup_method,
        $status = "active",
        $listing_id = null
    ) {
        parent::__construct($user_id, $material_id, $title, $description, $published_at, $status, $listing_id);
        $this->pickup_method = $pickup_method;
    }

    public function getType()
    {
        return "free";
    }

    public function getPickupMethod()
    {
        return $this->pickup_method;
    }
}
