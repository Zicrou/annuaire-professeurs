# Annuaire des professeurs

Application Laravel pour enregistrer des professeurs et consulter leurs domaines, coordonnées et diplômes.

## Démarrage

```bash
cd ~/Devs/annuaire-professeurs
php artisan migrate
php artisan serve
```

Ouvrez ensuite http://127.0.0.1:8000. La base de données SQLite est configurée par défaut.

## Fonctionnalités

- Ajout d’un professeur avec validation des données
- Annuaire paginé et trié par nom
- Recherche par nom, domaine, diplôme ou établissement
- Filtre par domaine
- Fiche détaillée avec coordonnées, diplômes et présentation
