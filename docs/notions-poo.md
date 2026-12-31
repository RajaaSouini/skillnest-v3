**Diagramme de Classes (Class Diagram)**

**1. Introduction au Class Diagram**
Objectif :
Représenter la structure interne du système, les objets, leurs attributs, leurs méthodes et leurs relations.

**2. Les classes**
Éléments d’une classe UML :
– Nom
– Attributs
– Méthodes (opérations)
– Visibilité (+ public, − private, # protected)

**3. Attributs et types**
– Syntaxe UML : visibilité nom : type
– Exemples : name : String   ,   age : int   ,    salary : float

**4. Méthodes (Opérations)**
– Syntaxe UML : visibilité nomMéthode(paramètres) : typeRetour
– Types de méthodes :
        – Méthodes métier
        – Getters / Setters
        – Méthodes statiques

**5. Relations entre classes**
Les 5 types de relations les plus importants :
     1. Association
Lien simple entre deux classes.
Avec cardinalités (1..1, 1..*, 0..1, etc.)
     2. Aggregation
Relation "partie–tout" non obligatoire.
(le tout peut exister sans les parties)
     3. Composition
Relation "partie–tout" forte.
(le tout détruit les parties quand il disparaît)
     4. Héritage (Generalization)
Une classe enfant hérite d’une classe parent.
     5. Dépendance
Une classe utilise ponctuellement une autre.

**6. Multiplicités (Cardinalités)**
Indiquent combien d'instances peuvent être liées :
– 0..1
– 1..1
– 0..*
– 1..*
– plages comme 2..5

**7. Règles de modélisation des classes**
– Ne pas mélanger UI et logique métier
– Garder des noms clairs et significatifs
– Placer les relations essentielles uniquement
– Éviter les classes trop surchargées
– Refléter la logique réelle du domaine