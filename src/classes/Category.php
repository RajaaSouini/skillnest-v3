<?php
class Category {
    private int $id_category;
    private string $nom_category;
    private string $description_category;

    public function __construct(int $id_category, string $nom_category , string $description_category )
    {
        $this->id_category = $id_category;
        $this->nom_category = $nom_category;
        $this->description_category = $description_category;
    }

    public function getId() : int
    {
        return $this->id_category;
    }

    public function getNom() : string
    {
        return $this->nom_category;
    }

    public function getDescription() : string
    {
        return $this->description_category;
    }
}
?>