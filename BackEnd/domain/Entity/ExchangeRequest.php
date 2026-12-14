<?php

class ExchangeRequest
{
    private $listing_id;
    private $user_id;
    private $material_id;
    private $request_date;
    private $description;
    private $status;
    private $request_id;

    public function __construct(
        $listing_id,
        $user_id,
        $material_id,
        $request_date,
        $description,
        $status = "pending",
        $request_id = null
    ) {
        $this->listing_id = $listing_id;
        $this->user_id = $user_id;
        $this->material_id = $material_id;
        $this->request_date = $request_date;
        $this->description = $description;
        $this->status = $status;
        $this->request_id = $request_id;
    }

    public function getListingId()
    {
        return $this->listing_id;
    }

    public function getUserId()
    {
        return $this->user_id;
    }

    public function getMaterialId()
    {
        return $this->material_id;
    }

    public function getRequestDate()
    {
        return $this->request_date;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function getRequestId()
    {
        return $this->request_id;
    }
}
