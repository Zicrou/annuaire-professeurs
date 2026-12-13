# Annuaire des professeurs

Application Laravel pour enregistrer des professeurs et consulter leurs domaines, coordonnées et diplômes.

## Démarrage

```bash
cd ~/Devs/annuaire-professeurs
php artisan migrate
php artisan serve
```

Ouvrez ensuite http://127.0.0.1:8000. La base de données SQLite est configurée par défaut. La consultation de l’annuaire est publique ; la création d’une fiche demande un compte professeur.

## Fonctionnalités

- Annuaire, recherche et fiches détaillées consultables sans compte
- Inscription et connexion Breeze réservées à la création d’une fiche professeur
- Un compte peut créer une seule fiche, associée à son compte
- Ajout d’un professeur avec validation des données
- Annuaire paginé et trié par nom
- Recherche par nom, domaine, diplôme ou établissement
- Filtre par domaine
- Fiche détaillée avec coordonnées, diplômes et présentation
