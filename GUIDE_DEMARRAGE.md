# Guide de Démarrage - SUIVI-PAPA-CEEAC

## 🚀 Installation Initiale

### Prérequis
- PHP >= 8.2
- Composer
- MySQL
- Node.js et npm

### 1. Cloner et Installer

```bash
cd suivi-papa-ceeac
composer install
npm install
```

### 2. Configuration

```bash
# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé de l'application
php artisan key:generate
```

### 3. Configuration de la Base de Données

Éditer `.env` :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=suivi_papa_ceeac
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Créer la Base de Données

```sql
CREATE DATABASE suivi_papa_ceeac CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Exécuter les Migrations

```bash
php artisan migrate
```

### 6. Créer les Rôles et Permissions

```bash
php artisan db:seed --class=RolePermissionSeeder
```

### 7. Créer un Utilisateur Administrateur

```bash
php artisan tinker
```

```php
use App\Models\User;
use App\Models\Structure;

// Créer une structure (optionnel)
$structure = Structure::create([
    'code' => 'ADMIN',
    'nom' => 'Administration',
    'type' => 'direction',
    'niveau_institutionnel' => 'administratif',
    'actif' => true,
]);

// Créer l'utilisateur admin
$admin = User::create([
    'name' => 'Administrateur',
    'email' => 'admin@ceeac.org',
    'password' => bcrypt('password'),
    'fonction' => 'Administrateur Système',
    'structure_id' => $structure->id,
    'niveau_institutionnel' => 'administratif',
    'statut_compte' => 'actif',
]);

// Attribuer le rôle administrateur
$admin->assignRole('administrateur');

exit
```

### 8. Démarrer le Serveur

```bash
# Terminal 1 : Serveur Laravel
php artisan serve

# Terminal 2 : Build des assets (si développement frontend)
npm run dev
```

L'application sera accessible sur : `http://localhost:8000`

## 📋 Création d'un PAPA de Test

### Via Tinker

```bash
php artisan tinker
```

```php
use App\Models\Papa;
use App\Models\User;
use App\Models\Structure;
use App\Models\ObjectifGlobal;
use App\Models\AxeStrategique;
use App\Models\ActionPrioritaire;
use App\Models\Activite;
use App\Models\Tache;

// Récupérer l'admin
$admin = User::where('email', 'admin@ceeac.org')->first();

// Créer un PAPA
$papa = Papa::create([
    'annee' => 2025,
    'version' => '1.0',
    'intitule' => 'PAPA 2025 - Test',
    'description' => 'Plan d\'Action Prioritaire Annuel 2025 - Données de test',
    'statut' => 'en_preparation',
    'createur_id' => $admin->id,
]);

// Créer un objectif global
$objectif = ObjectifGlobal::create([
    'code' => 'OG-001',
    'papa_id' => $papa->id,
    'intitule' => 'Renforcer l\'intégration régionale',
    'description' => 'Objectif stratégique majeur pour 2025',
    'statut' => 'brouillon',
]);

// Créer un axe stratégique
$structure = Structure::firstOrCreate([
    'code' => 'DEP-001',
    'nom' => 'Département de l\'Intégration',
    'type' => 'departement',
    'niveau_institutionnel' => 'sectoriel',
]);

$axe = AxeStrategique::create([
    'code' => 'AS-001',
    'objectif_global_id' => $objectif->id,
    'structure_id' => $structure->id,
    'intitule' => 'Harmonisation des politiques économiques',
    'description' => 'Axe stratégique pour l\'harmonisation',
    'responsable_id' => $admin->id,
    'statut' => 'brouillon',
]);

// Créer une action prioritaire
$action = ActionPrioritaire::create([
    'code' => 'AP-001',
    'axe_strategique_id' => $axe->id,
    'structure_id' => $structure->id,
    'intitule' => 'Finaliser l\'union douanière',
    'description' => 'Action prioritaire pour finaliser l\'union douanière',
    'responsable_id' => $admin->id,
    'priorite' => 'elevee',
    'statut' => 'validee',
]);

// Créer une activité
$activite = Activite::create([
    'code' => 'ACT-001',
    'action_prioritaire_id' => $action->id,
    'direction_id' => $structure->id,
    'intitule' => 'Organiser la réunion des experts',
    'description' => 'Activité de préparation de la réunion',
    'responsable_operationnel_id' => $admin->id,
    'date_debut_prevu' => now(),
    'date_fin_prevu' => now()->addMonths(2),
    'cout_estime_total' => 5000000,
    'devise' => 'XOF',
    'source_financement' => 'budget_communautaire',
    'statut' => 'en_cours',
]);

// Créer des tâches
$tache1 = Tache::create([
    'code' => 'T-001',
    'activite_id' => $activite->id,
    'intitule' => 'Préparer l\'ordre du jour',
    'description' => 'Tâche de préparation',
    'responsable_id' => $admin->id,
    'date_debut_prevu' => now(),
    'date_fin_prevu' => now()->addDays(7),
    'avancement' => 50,
    'statut' => 'en_cours',
]);

$tache2 = Tache::create([
    'code' => 'T-002',
    'activite_id' => $activite->id,
    'intitule' => 'Inviter les participants',
    'description' => 'Envoi des invitations',
    'responsable_id' => $admin->id,
    'date_debut_prevu' => now()->addDays(7),
    'date_fin_prevu' => now()->addDays(14),
    'avancement' => 25,
    'statut' => 'en_cours',
]);

exit
```

### Consolider le PAPA

```bash
php artisan papa:consolidate 2025
```

Ou par ID :
```bash
php artisan papa:consolidate 1
```

## 🔐 Connexion

1. Aller sur `http://localhost:8000/login`
2. Email : `admin@ceeac.org`
3. Mot de passe : `password` (à changer en production !)

## 📊 Utilisation des Routes

### Via Interface Web
- `/papas` - Liste des PAPA
- `/papas/{id}` - Détails d'un PAPA
- `/activites` - Liste des activités
- `/taches` - Liste des tâches

### Via API

```bash
# Authentification (si Sanctum configuré)
POST /api/login
{
  "email": "admin@ceeac.org",
  "password": "password"
}

# Liste des PAPA
GET /api/papas
Authorization: Bearer {token}

# Consulter un PAPA
GET /api/papas/1
Authorization: Bearer {token}

# Mettre à jour l'avancement d'une tâche
PUT /api/taches/1/avancement
Authorization: Bearer {token}
Content-Type: application/json

{
  "avancement": 75.5,
  "commentaire": "Tâche à 75%"
}
```

## 🛠️ Commandes Utiles

```bash
# Consolider un PAPA
php artisan papa:consolidate {id_ou_annee}

# Consolider seulement l'avancement physique
php artisan papa:consolidate {id} --type=physical

# Consolider seulement les finances
php artisan papa:consolidate {id} --type=financial

# Vider le cache des permissions
php artisan permission:cache-reset

# Lister toutes les routes
php artisan route:list

# Voir les routes d'un contrôleur spécifique
php artisan route:list --name=papas
```

## 🔍 Vérification

### Vérifier les rôles et permissions

```bash
php artisan tinker
```

```php
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

// Lister les rôles
Role::all()->pluck('name');

// Lister les permissions
Permission::all()->pluck('name');

// Vérifier les permissions d'un rôle
$role = Role::findByName('president');
$role->permissions->pluck('name');
```

### Vérifier la consolidation

```bash
php artisan tinker
```

```php
use App\Models\Papa;

$papa = Papa::with('objectifsGlobaux.axesStrategiques.actionsPrioritaires.activites.taches')->find(1);

// Vérifier l'avancement
$papa->objectifsGlobaux->each(function($og) {
    echo "Objectif {$og->code}: {$og->avancement_physique}%\n";
});

// Consolider manuellement
use App\Services\ConsolidationService;
$service = app(ConsolidationService::class);
$resultat = $service->consoliderPapaComplet($papa);
print_r($resultat);
```

## ⚠️ Points d'Attention

1. **Sécurité** : Changez le mot de passe admin en production
2. **Base de données** : Faites des sauvegardes régulières
3. **Permissions** : Vérifiez que les rôles sont correctement attribués
4. **Consolidation** : La consolidation est automatique mais peut être forcée via la commande

## 📚 Documentation

Consultez les fichiers de documentation :
- `RECAPITULATIF_FINAL.md` - Vue d'ensemble complète
- `ROUTES_DOCUMENTATION.md` - Documentation des routes
- `ARCHITECTURE_IMPLEMENTEE.md` - Architecture technique

## 🆘 Dépannage

### Erreur de permissions
```bash
php artisan permission:cache-reset
```

### Erreur de migration
```bash
php artisan migrate:fresh
php artisan db:seed --class=RolePermissionSeeder
```

### Erreur de routes
```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

---

**Bon développement ! 🚀**




