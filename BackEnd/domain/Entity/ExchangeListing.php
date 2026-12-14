<?php

require_once __DIR__ . "/Listing.php";

class ExchangeListing extends Listing
{
    private $wanted_material;

    public function __construct(
        $user_id,
        $material_id,
        $title,
        $description,
        $published_at,
        $wanted_material,
        $status = "active",
        $listing_id = null
    ) {
        parent::__construct($user_id, $material_id, $title, $description, $published_at, $status, $listing_id);
        $this->wanted_material = $wanted_material;
    }

    public function getType()
    {
        return "exchange";
    }

    public function getWantedMaterial()
    {
        return $this->wanted_material;
    }
}
