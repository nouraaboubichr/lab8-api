# LAB 8 — API REST Laravel

API REST de gestion des produits, conforme aux objectifs du LAB 8.
Laravel 13 est ciblé dans composer.json, PHP 8.4, MySQL, Eloquent.

## Installation Windows (CMD)

1. Décompresser l'archive et ouvrir un terminal dans le dossier lab8-api.
2. Vérifier PHP et Composer : `php -v` et `composer --version`.
3. Activer les extensions dans php.ini : pdo_mysql, mbstring, openssl, fileinfo, curl, zip, intl. Pour les tests, activer aussi pdo_sqlite et sqlite3.
4. Démarrer MySQL (XAMPP ou autre). Exécuter database.sql dans phpMyAdmin ou créer une base nommée lab8.
5. Dans CMD :

```bat
copy .env.example .env
composer install
php artisan key:generate
```

Adapter DB_USERNAME et DB_PASSWORD dans .env si nécessaire (root sans mot de passe correspond uniquement à un environnement local).

```bat
php artisan config:clear
php artisan migrate --seed
php artisan route:list --path=api
php artisan serve
```

L'API est accessible à http://127.0.0.1:8000/api/products.
Le seeder crée deux catégories et douze produits de démonstration.

## Endpoints

| Méthode | URL | Résultat |
| --- | --- | --- |
| GET | /api/products | 200, liste paginée |
| POST | /api/products | 201, produit créé |
| GET | /api/products/1 | 200, détail |
| PUT/PATCH | /api/products/1 | 200, modification |
| DELETE | /api/products/1 | 204, suppression |

Toutes les requêtes JSON doivent utiliser Accept: application/json ; pour les corps JSON, utiliser Content-Type: application/json.
Une validation invalide renvoie 422 ; un produit introuvable renvoie 404.

### Créer un produit (POST)

```json
{
  "name": "Ordinateur portable Lenovo",
  "description": "Intel Core i7, RAM 16 Go",
  "price": 8500,
  "quantity": 10,
  "category_id": 2
}
```

La catégorie doit exister. category_id est facultatif ; le seeder crée les catégories.
Le prix est représenté sous forme de chaîne décimale dans les réponses JSON.

### Filtrage, tri, pagination

- `GET /api/products?page=2`
- `GET /api/products?name=Lenovo`
- `GET /api/products?price_min=5000&price_max=12000`
- `GET /api/products?sort=price,quantity&direction=desc`

10 produits par page. Les colonnes de tri sont limitées à id, name, price, quantity, created_at.
Le tri final par id stabilise la pagination.

### Relations

Category hasMany Product ; Product belongsTo Category.
La clé étrangère category_id est nullable et la suppression d'une catégorie supprime ses produits (cascade), conformément au lab.
Pour vérifier :

```bat
php artisan tinker
```

```php
App\Models\Category::first()?->products;
App\Models\Product::first()?->category;
```

## Postman

Importer LAB8-Laravel-Products-API.postman_collection.json. Vérifier les variables base_url et category_id, puis exécuter les requêtes dans l'ordre. Le premier POST sauvegarde l'identifiant du produit créé pour les requêtes suivantes.

## Tests automatisés

Activer pdo_sqlite dans PHP, puis lancer :

```bat
composer test
```

Les tests utilisent SQLite en mémoire, indépendamment de la base MySQL lab8. Ils couvrent CRUD, 404, 422, filtres, tri, pagination et relations. N'exécuter migrate:fresh que dans un environnement où les données peuvent être perdues.

## Notes

Le dossier vendor et le fichier composer.lock ne sont pas fournis ; Composer téléchargera les dépendances et générera le verrou.
Le projet est une structure Laravel minimale destinée au lab, sans interface frontend ni authentification, qui n'étaient pas demandées.
Le code et l'archive ont été préparés sans serveur PHP/Composer dans l'environnement de création ; l'installation des dépendances et les tests doivent donc être exécutés localement.
