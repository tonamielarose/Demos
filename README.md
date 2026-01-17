# Demos

## Fonctionnalités

1. Administration et Configuration
- Gestion des accès par un système d'authentification sécurisé pour gérer les différents rôles.
- Configuration des scrutins : Création d'une "question" (le vote) en définissant :
    - Le calendrier (dates d'ouverte/fermeture de soumission de proposition et votes)
    - Les participants (qui peut soumettre des propositions, qui peut voter)
    - Les règles de soumission (structure obligatoire des propositions)
    - Le type de vote
    - La confidentitalité du classement
    - Les thèmes de la question

2. Participation et Contribution
- Soumission de propositions : interface dédiée permettant aux auteurs désignés de créer et soumettre leurs propositions en réponse à la question posée en définissant :
    - Le titre de la proposition
    - Le contenu des sections
    - Les co-auteurs
- Système de versionnage des propositions. (avec accès à un historique des versions, système de fusion.)
- Système de groupe.
- Système de vote : Module de vote intuitif permettant aux votants d'évaluer les propositions selon la méthode définie.

3. Analyse et Résultats
- Calculs avancés: Implémentation d'algorithmes pour déterminer le résultat d'un vote :
    - Jugement Majoritaire
    - Algorithme Préférentiel (type Australien)

L'ajout d'algorithme est pensée pour être simple et modulable.

J'ai été responsable sur ce projet de :
- La mise en place du système d'algorithme de vote, pensé pour être ouvert à l'extension, mais fermé à la modification.
- La mise en place du système de co-auteur
- La mise en place du système de section
- La mise en place du système de versionnage des propositions

Ce projet a été fait dans le cadre de la méthode AGILE et en veillant au respect des principes SOLID que nous venions d'apprendre.

Mes camarades sur ce projet sont :
https://github.com/R0baiyn
https://github.com/Bourinou
https://github.com/sophian-alami-chentoufi
