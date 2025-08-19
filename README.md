
# Gestion de Bibliothèque en Ligne

## 1. Architecture générale

L’application est organisée selon une architecture 3-tiers et microservices :

- **Couche Présentation** : Application web (React ou HTML/JS) ou tests via Postman.
- **Couche Métier** :
  - Microservice Catalogue (gestion des livres)
  - Microservice Emprunts (gestion des emprunts/retours)
- **Couche Données** :
  - Deux bases de données (une pour chaque microservice)

La communication entre microservices se fait via API REST (JSON).

## 2. Choix technologiques

- **Langage/Framework** : PHP (Laravel) pour les microservices (présent dans le repo)
- **Base de données** : SQLite pour le développement local (simple, portable)
- **API REST** : pour la communication entre services et avec le front-end

## 3. Endpoints API

### Microservice Catalogue
- `GET /books` : liste/recherche livres
- `GET /books/{id}` : détail livre
- `POST /books` : ajouter livre
- `PUT /books/{id}` : modifier livre
- `DELETE /books/{id}` : supprimer livre

### Microservice Emprunts
- `GET /loans` : liste des emprunts (filtrable par utilisateur)
- `GET /loans/{id}` : détail emprunt
- `POST /loans` : emprunter un livre
- `PUT /loans/{id}/return` : rendre un livre

## 4. Instructions d’exécution

1. Cloner le dépôt
2. Installer les dépendances PHP : `composer install`
3. Lancer les migrations : `php artisan migrate`
4. Démarrer le serveur Laravel : `php artisan serve`
5. Tester les endpoints via Postman ou un front-end React/HTML/JS

## 5. Schéma d’architecture


```
┌───────────────────────────────┐
│      Couche Présentation      │
│  (Frontend HTML/JS ou React)  │
└──────────────┬────────────────┘
               │   (API REST JSON)
               ▼
┌───────────────────────────────┐
│        Couche Métier          │
│ ┌───────────────────────────┐ │
│ │  Service Catalogue        │ │
│ └───────────────────────────┘ │
│ ┌───────────────────────────┐ │
│ │  Service Emprunts         │ │
│ └───────────────────────────┘ │
└──────────────┬────────────────┘
               │   (ORM/SQL)
               ▼
┌───────────────────────────────┐
│        Couche Données         │
│ ┌───────────────┐ ┌──────────┐│
│ │ DB Catalogue  │ │ DB Empr. ││
│ └───────────────┘ └──────────┘│
└───────────────────────────────┘
```

Chaque flèche représente une communication : le front-end interroge les microservices via API REST, chaque microservice gère sa propre base de données.

## 6. Exemples de requêtes API

### Catalogue
```http
# Liste des livres
GET /api/books

# Détail d'un livre
GET /api/books/1

# Ajouter un livre
POST /api/books
{
  "title": "Nom du livre",
  "author": "Auteur",
  "category": "Catégorie"
}

# Modifier un livre
PUT /api/books/1
{
  "title": "Nouveau titre"
}

# Supprimer un livre
DELETE /api/books/1
```

### Emprunts
```http
# Liste des emprunts
GET /api/loans

# Détail d'un emprunt
GET /api/loans/1

# Emprunter un livre
POST /api/loans
{
  "user_id": 1,
  "book_id": 1
}

# Rendre un livre
PUT /api/loans/1/return
```

## 7. Structure des microservices

- **Catalogue** :
  - Contrôleur : `CatalogueController`
  - Modèle : `Book`
  - Routes : `/api/books`
  - Base : `catalogue.sqlite` (ou table dédiée)

- **Emprunts** :
  - Contrôleur : `LoanController`
  - Modèle : `Loan`
  - Routes : `/api/loans`
  - Base : `emprunts.sqlite` (ou table dédiée)

Chaque microservice peut être lancé indépendamment (voir instructions plus haut).

---

Pour toute question, voir le schéma ou contacter le développeur.
