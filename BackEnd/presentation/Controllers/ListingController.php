<?php

require_once __DIR__ . "/../../application/Services/ListingService.php";

class ListingController
{
    private $listingService;

    public function __construct()
    {
        $this->listingService = new ListingService();
    }

    public function getAll($filters)
    {
        return $this->listingService->getListings($filters);
    }

    public function getById($id)
    {
        return $this->listingService->getListing($id);
    }

    public function getMine($userId)
    {
        return $this->listingService->getUserListings($userId);
    }

    public function create($userId, $data)
    {
        return $this->listingService->createListing($userId, $data);
    }

    public function close($id, $userId, $role)
    {
        return $this->listingService->closeListing($id, $userId, $role);
    }

    public function delete($id)
    {
        return $this->listingService->deleteListing($id);
    }

    public function stats()
    {
        return $this->listingService->getStats();
    }
}
