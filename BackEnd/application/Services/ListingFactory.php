<?php

require_once __DIR__ . "/../../domain/Entity/SaleListing.php";
require_once __DIR__ . "/../../domain/Entity/FreeListing.php";
require_once __DIR__ . "/../../domain/Entity/ExchangeListing.php";

class ListingFactory
{
    public static function create($type, $userId, $materialId, $title, $description, $date, $data)
    {
        switch ($type) {
            case "sale":
                return new SaleListing($userId, $materialId, $title, $description, $date, $data["price"]);

            case "free":
                $pickup = !empty($data["pickup_method"]) ? $data["pickup_method"] : "Takim në kampus";
                return new FreeListing($userId, $materialId, $title, $description, $date, $pickup);

            case "exchange":
                return new ExchangeListing($userId, $materialId, $title, $description, $date, $data["wanted_material"]);

            default:
                throw new Exception("Lloji i shpalljes nuk është valid");
        }
    }
}
