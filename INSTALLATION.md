# Guide d'Installation — Gestion des Congés

## Prérequis

- PHP 8.2+
- MySQL / MariaDB 8.0+
- Composer 2.x
- Extensions PHP: mbstring, openssl, pdo_mysql, gd, fileinfo, zip

---

## Installation sur PlanetHoster

### 1. Télécharger le code source

Décompressez l'archive sur votre hébergement via le gestionnaire de fichiers ou FTP.

### 2. Configurer la base de données

Dans cPanel/cPanel :
1. Créer une base de données MySQL (ex: `conge_db`)
2. Créer un utilisateur MySQL avec tous les privilèges sur cette base

### 3. Configurer le fichier .env

Copiez `.env.example` en `.env` et remplissez :

```env
APP_URL=https://conge.app-adr.com
DB_HOST=127.0.0.1
DB_DATABASE=conge_db
DB_USERNAME=conge_user
DB_PASSWORD=votre_mot_de_passe
```

### 4. Pointer le document root

Dans cPanel, pointer le document root vers le dossier `public/`

### 5. Installer les dépendances

```bash
composer install --optimize-autoloader --no-dev
```

### 6. Générer la clé d'application

```bash
php artisan key:generate
```

### 7. Exécuter les migrations et le seeder

```bash
php artisan migrate --force
php artisan db:seed --force
```

### 8. Créer le lien de stockage

```bash
php artisan storage:link
```

### 9. Optimiser pour la production

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Comptes de démonstration

| Email | Mot de passe | Rôle |
|-------|-------------|------|
| admin@conge.app-adr.com | Admin@2024! | Super Administrateur |
| admin.rh@conge.app-adr.com | Admin@2024! | Administrateur RH |
| agent.rh@conge.app-adr.com | Agent@2024! | Agent RH |
| chef.si@conge.app-adr.com | Chef@2024! | Chef de Service |
| chef.rh@conge.app-adr.com | Chef@2024! | Chef Service RH |
| daf@conge.app-adr.com | Daf@2024! | DAF |
| employe@conge.app-adr.com | Employe@2024! | Employé |

**⚠️ Changez tous les mots de passe après la première connexion !**

---

## Configuration Email

1. Se connecter en tant qu'administrateur
2. Aller dans **Paramètres**
3. Remplir la section **Configuration Email (SMTP)**
4. Les emails sont envoyés automatiquement à chaque étape du workflow

---

## Workflow de validation

```
RH saisit la demande
    ↓
Chef de Service / Direction (approuve / rejette / retourne)
    ↓
Chef de Service RH (approuve / rejette / retourne)
    ↓
DAF (approuve / rejette)
    ↓
Génération du titre PDF avec QR code
```

---

## Calcul des jours

Le système exclut automatiquement :
- **Vendredi** (weekend islamique)
- **Samedi**
- **Jours fériés** (configurables dans Administration > Jours fériés)

---

## Types de congé préconfigurés

| Code | Nom | Déductible | Justificatif |
|------|-----|-----------|-------------|
| CA | Congé Annuel | Oui | Non |
| CADM | Congé Administratif | Oui | Non |
| CM | Congé Maladie | Non | Oui (obligatoire) |
| CMAT | Congé Maternité | Non | Oui (obligatoire) |
| CE | Congé Exceptionnel | Non | Oui (obligatoire) |
| PA | Permission d'Absence | Non | Non |
| CSS | Congé Sans Solde | Non | Oui (obligatoire) |

---

## Structure des dossiers

```
/
├── app/
│   ├── Http/Controllers/   - Contrôleurs
│   ├── Models/            - Modèles Eloquent
│   ├── Services/          - Services métier
│   └── Mail/              - Notifications email
├── database/
│   ├── migrations/        - Schéma base de données
│   └── seeders/           - Données initiales
├── resources/views/       - Vues Blade Bootstrap 5
├── routes/web.php         - Routes de l'application
└── public/                - Document root web
```

---

## Support

Application développée pour : **conge.app-adr.com**
Stack : Laravel 12 + Bootstrap 5 + MySQL + DomPDF + QR Code
