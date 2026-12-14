<?php

class Material
{
    private $user_id;
    private $category_id;
    private $university_id;
    private $title;
    private $description;
    private $type;
    private $material_condition;
    private $faculty;
    private $image;
    private $published_at;
    private $material_id;

    public function __construct(
        $user_id,
        $category_id,
        $university_id,
        $title,
        $description,
        $type,
        $material_condition,
        $faculty,
        $image,
        $published_at,
        $material_id = null
    ) {
        $this->user_id = $user_id;
        $this->category_id = $category_id;
        $this->university_id = $university_id;
        $this->title = $title;
        $this->description = $description;
        $this->type = $type;
        $this->material_condition = $material_condition;
        $this->faculty = $faculty;
        $this->image = $image;
        $this->published_at = $published_at;
        $this->material_id = $material_id;
    }

    public function getUserId()
    {
        return $this->user_id;
    }

    public function getCategoryId()
    {
        return $this->category_id;
    }

    public function getUniversityId()
    {
        return $this->university_id;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function getType()
    {
        return $this->type;
    }

    public function getMaterialCondition()
    {
        return $this->material_condition;
    }

    public function getFaculty()
    {
        return $this->faculty;
    }

    public function getImage()
    {
        return $this->image;
    }

    public function getPublishedAt()
    {
        return $this->published_at;
    }

    public function getMaterialId()
    {
        return $this->material_id;
    }
}
