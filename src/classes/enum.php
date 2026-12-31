<?php
enum Statut : string
{
    case Brouillon = 'Brouillon';
    case Publie = 'Publie' ;
}

enum Niveau : string
{
    case Debutant = 'Debutant';
    case Intermediaire = 'Intermediaire';
    case Avance = 'Avance';
}

enum Langue : string
{
    case Fr = 'Fr';
    case Ar = 'Ar';
    case En = 'En';
}