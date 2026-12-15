<?php

require_once __DIR__ . "/../../infrastructure/Models/index.php";
require_once __DIR__ . "/ListingFactory.php";

class ListingService
{
    private $listingModel;
    private $materialModel;

    private $types = ["sale", "free", "exchange"];
    private $conditions = ["Si e re", "Shumë e mirë", "E përdorur"];

    public function __construct()
    {
        $this->listingModel = new ListingModel();
        $this->materialModel = new MaterialModel();
    }

    public function getListings($filters)
    {
        return $this->listingModel->findAll($filters);
    }

    public function getListing($id)
    {
        $listing = $this->listingModel->findById($id);

        if (!$listing) {
            throw new Exception("Shpallja nuk u gjet");
        }

        return $listing;
    }

    public function getUserListings($userId)
    {
        return $this->listingModel->findByUser($userId);
    }

    public function createListing($userId, $data)
    {
        $title = trim($data["title"] ?? "");
        $description = trim($data["description"] ?? "");
        $type = $data["listing_type"] ?? "";
        $condition = $data["material_condition"] ?? "";
        $image = $data["image"] ?? null;

        if (empty($title) || empty($description)) {
            throw new Exception("Titulli dhe përshkrimi janë të detyrueshëm");
        }

        if (!in_array($type, $this->types)) {
            throw new Exception("Lloji i shpalljes nuk është valid");
        }

        if (!in_array($condition, $this->conditions)) {
            throw new Exception("Gjendja e materialit nuk është valide");
        }

        if ($type === "sale" && (!is_numeric($data["price"] ?? "") || $data["price"] <= 0)) {
            throw new Exception("Çmimi duhet të jetë më i madh se 0");
        }

        if ($type === "exchange" && empty($data["wanted_material"])) {
            throw new Exception("Shkruani materialin që kërkoni në shkëmbim");
        }

        if (!empty($image) && (strpos($image, "data:image/") !== 0 || strlen($image) > 3000000)) {
            throw new Exception("Foto duhet të jetë imazh dhe më e vogël se 2 MB");
        }

        $today = date("Y-m-d");

        // 1. Materiali qe e zoteron studenti
        $material = new Material(
            $userId,
            !empty($data["category_id"]) ? $data["category_id"] : null,
            !empty($data["university_id"]) ? $data["university_id"] : null,
            $title,
            $description,
            $data["material_type"] ?? "Libër",
            $condition,
            trim($data["faculty"] ?? ""),
            $image ?: null,
            $today
        );

        $materialId = $this->materialModel->create($material);

        $listing = ListingFactory::create($type, $userId, $materialId, $title, $description, $today, $data);

        return $this->listingModel->create($listing);
    }

    public function closeListing($id, $userId, $role)
    {
        $listing = $this->getListing($id);

        if ($listing["user_id"] != $userId && $role !== "admin") {
            throw new Exception("Nuk keni të drejtë ta mbyllni këtë shpallje");
        }

        if ($listing["status"] === "reserved") {
            throw new Exception("Shpallja ka një porosi aktive");
        }

        $this->listingModel->updateStatus($id, "closed");

        return true;
    }

    public function deleteListing($id)
    {
        $listing = $this->getListing($id);

        return $this->materialModel->delete($listing["material_id"]);
    }

    public function getStats()
    {
        return [
            "listings" => $this->listingModel->countActive(),
            "students" => $this->listingModel->countUsers(),
            "universities" => $this->listingModel->countUniversities()
        ];
    }
}
