<?php

class Category
{
    private $name;
    private $description;
    private $category_id;

    public function __construct(
        $name,
        $description = "",
        $category_id = null
    ) {
        $this->name = $name;
        $this->description = $description;
        $this->category_id = $category_id;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getDescription()
    {
        return $this->description;
    }

    public function getCategoryId()
    {
        return $this->category_id;
    }
}
