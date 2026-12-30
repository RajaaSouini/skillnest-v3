<?php
class Category {
    public int $id_category;
    public string $nom_category;
    public string $description_category;

    public function __construct(int $id_category, string $nom_category , string $description_category )
    {
        $this->id_category = $id_category;
        $this->nom_category = $nom_category;
        $this->description_category = $description_category;
    }
}
?>