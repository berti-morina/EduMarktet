<?php

abstract class Listing
{
    protected $user_id;
    protected $material_id;
    protected $title;
    protected $description;
    protected $published_at;
    protected $status;
    protected $listing_id;

    public function __construct(
        $user_id,
        $material_id,
        $title,
        $description,
        $published_at,
        $status = "active",
        $listing_id = null
    ) {
        $this->user_id = $user_id;
        $this->material_id = $material_id;
        $this->title = $title;
        $this->description = $description;
        $this->published_at = $published_at;
        $this->status = $status;
        $this->listing_id = $listing_id;
    }

    public function getUserId()
    {
        return $this->user_id;
    }

    public function getMaterialId()
    {
        return $this->material_id;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function getPublishedAt()
    {
        return $this->published_at;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function getListingId()
    {
        return $this->listing_id;
    }

    abstract public function getType();
}
