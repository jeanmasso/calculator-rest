# Calculator REST API (Symfony)

Ce projet est une API REST développée avec Symfony permettant d’effectuer des opérations de calcul (addition, soustraction, multiplication) via des endpoints HTTP.

## Installation

1. Cloner le projet
2. Installer les dépendances :
   ```bash
   composer install
   ```
3. Lancer le serveur Symfony :
   ```bash
   symfony server:start
   ```

## Endpoints principaux

- **GET /api/calculator/operations** : Liste des opérations disponibles
- **GET /api/calculator/add/{a}/{b}** : Addition
- **GET /api/calculator/substract/{a}/{b}** : Soustraction
- **GET /api/calculator/multiply/{a}/{b}** : Multiplication
- **GET /api/calculator/calculate?operation=add&a=10&b=5** : Calcul générique
- **POST /api/calculator/calculate** : Calcul générique via JSON

## Exemple d’appel POST avec CURL
```bash
curl -X POST http://localhost:8000/api/calculator/calculate \
     -H "Content-Type: application/json" \
     -d '{"operation": "add", "a": 10, "b": 5}'
```

## Réponses aux questions suivantes :

### a. Que se passe-t-il si j’envoie une chaîne de caractère à la place d’un nombre sur http://localhost:8000/api/calculator/calculate ? Pourquoi ?

Si tu envoies une chaîne de caractères à la place d’un nombre (ex : `{ "a": "abc", "b": 5 }`), Symfony va tenter de désérialiser le JSON en objet PHP. Comme le type attendu est `float`, la désérialisation échoue et une exception est levée. Si cette exception n’est pas gérée dans le contrôleur, l’API retourne une erreur 500 (Internal Server Error) au lieu d’une erreur 400 (Bad Request). Cela arrive parce que la validation Symfony intervient après la désérialisation, donc l’erreur survient trop tôt pour être traitée par le validator.

### b. Les résultats des tests de tous les services avec les erreurs (OK/KO) :

#### i. Commande CURL

Addition (OK) :
```bash
curl -X GET http://localhost:8000/api/calculator/add/10/5
```
Calcul générique (OK) :
```bash
curl -X GET "http://localhost:8000/api/calculator/calculate?operation=add&a=10&b=5"
```
Calcul générique POST (OK) :
```bash
curl -X POST http://localhost:8000/api/calculator/calculate \
     -H "Content-Type: application/json" \
     -d '{"operation": "multiply", "a": 3, "b": 4}'
```
Calcul générique POST (KO - chaîne à la place d’un nombre) :
```bash
curl -X POST http://localhost:8000/api/calculator/calculate \
     -H "Content-Type: application/json" \
     -d '{"operation": "add", "a": "abc", "b": 5}'
```

#### ii. Résultat de la commande

- **OK** :
  ```json
  { "operation": "add", "a": 10, "b": 5, "result": 15 }
  ```
- **KO (erreur de type)** :
  ```json
  {
    "success": false,
    "error": "Erreur serveur: The type of the \"a\" attribute for class \"App\\DTO\\CalculationRequest\" must be one of \"float\" (\"string\" given).",
    "supportedOperations": null,
    "details": null
  }
  ```
  ou erreur 500 si l’exception n’est pas gérée.

---

Pour toute question ou test supplémentaire, consulte le contrôleur ou le service du projet.
