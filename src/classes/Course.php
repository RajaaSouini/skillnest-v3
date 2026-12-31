<?php 
require_once __DIR__ . '/enum.php';
class Course{
    private int $id_course;
    private string $titre_cours ;
    private string $description_course ;
    private string $formateur_cour ;
    private Niveau $niveau_cour;
    private Langue $langue_cours;
    private int $duree_cour ;
    private float $prix_cour ;
    private float $note_cour ;
    private Statut $statut_cour ;
    private string $date_publication;
    private int $students_count  ;
    
    
    
    public function __construct(
        int $id_course,
        string $titre_cours,
        string $description_course ,
        string $formateur_cour ,
        Niveau $niveau_cour,
        Langue $langue_cours,
        int $duree_cour , 
        float $prix_cour ,
        float $note_cour ,
        Statut $statut_cour ,
        string $date_publication,
        int $students_count  )
    {
        $this -> id_course = $id_course ;
        $this -> titre_cours = $titre_cours;
        $this -> description_course = $description_course ;
        $this -> formateur_cour = $formateur_cour;
        $this -> niveau_cour = $niveau_cour;
        $this -> langue_cours = $langue_cours;
        $this -> duree_cour = $duree_cour;
        $this ->  prix_cour = $prix_cour;
        $this -> note_cour = $note_cour;
        $this -> statut_cour = $statut_cour;
        $this -> date_publication = $date_publication;
        $this -> students_count = $students_count;
    }

    public function getIdCourse(): int{
        return $this->id_course;
    }
    public function getTitreCourse(): string{
        return $this->titre_cours;
    }
    public function getDescriptionCourse(): string{
        return $this->description_course;
    }
    public function getFormateurCour(): string{
        return $this->formateur_cour;
    }
    public function getNiveau(): Niveau{
        return $this->niveau_cour;
    }
    public function getLangue(): Langue{
        return $this->langue_cours;
    }
    public function getDuree(): int{
        return $this->duree_cour;
    }
    public function getPrix(): float{
        return $this->prix_cour;
    }
    public function getNote(): float{
        return $this->note_cour;
    }
    public function getStatut(): Statut{
        return $this->statut_cour;
    }
    public function getDate(): string{
        return $this->date_publication;
    }
    public function getStudents(): int{
        return $this->students_count;
    }


    public function setTitreCourse(string $titre_cours): void{
        $this->titre_cours = $titre_cours;
    }
    public function setDescriptionCourse(string $description_course): void{
        $this->description_course = $description_course;
    }
    public function setFormateurCour(string $formateur_cour): void{
        $this->formateur_cour = $formateur_cour ;
    }
    public function setNiveau(Niveau $niveau_cour): void{
        $this->niveau_cour = $niveau_cour;
    }
    public function setLangue(Langue $langue_cours): void{
        $this->langue_cours = $langue_cours;
    }
    public function setDuree(int $duree_cour): void{
        $this->duree_cour = $duree_cour;
    }
    public function setPrix(float $prix_cour): void{
        $this->prix_cour = $prix_cour;
    }
    public function setNote(float $note_cour): void{
        $this->note_cour = $note_cour;
    }
    public function setStatut(Statut $statut_cour): void{
        $this->statut_cour = $statut_cour;
    }
    public function setDate(string $date_publication): void{
        $this->date_publication = $date_publication;
    }
    public function setStudents(int $students_count): void{
        $this->students_count = $students_count;
    }



    public function isFree(): bool
    {
        return $this->prix_cour == 0;
    }

    public function getFormattedPrice(): string
    {
        if ($this->isFree()) {
            return 'Gratuit';
        }

        return number_format($this->prix_cour, 2, '.', ' ') . ' DH';
    }
}
?>