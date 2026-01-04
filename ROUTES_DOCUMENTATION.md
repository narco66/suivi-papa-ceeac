# Documentation des Routes - SUIVI-PAPA-CEEAC

## Routes Web (Interface Utilisateur)

Toutes les routes web sont protégées par le middleware `auth`.

### Routes PAPA

| Méthode | URI | Nom | Action | Description |
|---------|-----|-----|--------|-------------|
| GET | `/papas` | papas.index | PapaController@index | Liste des PAPA |
| GET | `/papas/create` | papas.create | PapaController@create | Formulaire de création |
| POST | `/papas` | papas.store | PapaController@store | Créer un PAPA |
| GET | `/papas/{papa}` | papas.show | PapaController@show | Détails d'un PAPA |
| GET | `/papas/{papa}/edit` | papas.edit | PapaController@edit | Formulaire d'édition |
| PUT/PATCH | `/papas/{papa}` | papas.update | PapaController@update | Mettre à jour un PAPA |
| DELETE | `/papas/{papa}` | papas.destroy | PapaController@destroy | Supprimer un PAPA |
| POST | `/papas/{papa}/validate` | papas.validate | PapaController@validatePapa | Valider un PAPA |
| POST | `/papas/{papa}/lock` | papas.lock | PapaController@lock | Verrouiller un PAPA |
| POST | `/papas/{papa}/consolidate` | papas.consolidate | PapaController@consolidate | Consolider un PAPA |

### Routes Objectifs Globaux

| Méthode | URI | Nom | Action |
|---------|-----|-----|--------|
| GET | `/objectifs-globaux` | objectifs-globaux.index | ObjectifGlobalController@index |
| GET | `/objectifs-globaux/create` | objectifs-globaux.create | ObjectifGlobalController@create |
| POST | `/objectifs-globaux` | objectifs-globaux.store | ObjectifGlobalController@store |
| GET | `/objectifs-globaux/{objectif}` | objectifs-globaux.show | ObjectifGlobalController@show |
| GET | `/objectifs-globaux/{objectif}/edit` | objectifs-globaux.edit | ObjectifGlobalController@edit |
| PUT/PATCH | `/objectifs-globaux/{objectif}` | objectifs-globaux.update | ObjectifGlobalController@update |
| DELETE | `/objectifs-globaux/{objectif}` | objectifs-globaux.destroy | ObjectifGlobalController@destroy |

### Routes Axes Stratégiques

| Méthode | URI | Nom | Action |
|---------|-----|-----|--------|
| GET | `/axes-strategiques` | axes-strategiques.index | AxeStrategiqueController@index |
| GET | `/axes-strategiques/create` | axes-strategiques.create | AxeStrategiqueController@create |
| POST | `/axes-strategiques` | axes-strategiques.store | AxeStrategiqueController@store |
| GET | `/axes-strategiques/{axe}` | axes-strategiques.show | AxeStrategiqueController@show |
| GET | `/axes-strategiques/{axe}/edit` | axes-strategiques.edit | AxeStrategiqueController@edit |
| PUT/PATCH | `/axes-strategiques/{axe}` | axes-strategiques.update | AxeStrategiqueController@update |
| DELETE | `/axes-strategiques/{axe}` | axes-strategiques.destroy | AxeStrategiqueController@destroy |

### Routes Actions Prioritaires

| Méthode | URI | Nom | Action |
|---------|-----|-----|--------|
| GET | `/actions-prioritaires` | actions-prioritaires.index | ActionPrioritaireController@index |
| GET | `/actions-prioritaires/create` | actions-prioritaires.create | ActionPrioritaireController@create |
| POST | `/actions-prioritaires` | actions-prioritaires.store | ActionPrioritaireController@store |
| GET | `/actions-prioritaires/{action}` | actions-prioritaires.show | ActionPrioritaireController@show |
| GET | `/actions-prioritaires/{action}/edit` | actions-prioritaires.edit | ActionPrioritaireController@edit |
| PUT/PATCH | `/actions-prioritaires/{action}` | actions-prioritaires.update | ActionPrioritaireController@update |
| DELETE | `/actions-prioritaires/{action}` | actions-prioritaires.destroy | ActionPrioritaireController@destroy |

### Routes Activités

| Méthode | URI | Nom | Action | Description |
|---------|-----|-----|--------|-------------|
| GET | `/activites` | activites.index | ActiviteController@index | Liste des activités |
| GET | `/activites/create` | activites.create | ActiviteController@create | Formulaire de création |
| POST | `/activites` | activites.store | ActiviteController@store | Créer une activité |
| GET | `/activites/{activite}` | activites.show | ActiviteController@show | Détails d'une activité |
| GET | `/activites/{activite}/edit` | activites.edit | ActiviteController@edit | Formulaire d'édition |
| PUT/PATCH | `/activites/{activite}` | activites.update | ActiviteController@update | Mettre à jour une activité |
| DELETE | `/activites/{activite}` | activites.destroy | ActiviteController@destroy | Supprimer une activité |
| PUT | `/activites/{activite}/finance` | activites.update-finance | ActiviteController@updateFinance | Mettre à jour le chiffrage financier |

### Routes Tâches

| Méthode | URI | Nom | Action | Description |
|---------|-----|-----|--------|-------------|
| GET | `/taches` | taches.index | TacheController@index | Liste des tâches |
| GET | `/taches/create` | taches.create | TacheController@create | Formulaire de création |
| POST | `/taches` | taches.store | TacheController@store | Créer une tâche |
| GET | `/taches/{tache}` | taches.show | TacheController@show | Détails d'une tâche |
| GET | `/taches/{tache}/edit` | taches.edit | TacheController@edit | Formulaire d'édition |
| PUT/PATCH | `/taches/{tache}` | taches.update | TacheController@update | Mettre à jour une tâche |
| DELETE | `/taches/{tache}` | taches.destroy | TacheController@destroy | Supprimer une tâche |
| PUT | `/taches/{tache}/avancement` | taches.update-avancement | TacheController@updateAvancement | Mettre à jour l'avancement (consolidation auto) |

## Routes API

Toutes les routes API sont protégées par le middleware `auth:sanctum` et préfixées par `/api`.

### Préfixe API : `/api`

Les mêmes routes que les routes web sont disponibles via l'API avec le préfixe `/api` :

- `/api/papas` - Routes PAPA
- `/api/objectifs-globaux` - Routes Objectifs Globaux
- `/api/axes-strategiques` - Routes Axes Stratégiques
- `/api/actions-prioritaires` - Routes Actions Prioritaires
- `/api/activites` - Routes Activités
- `/api/taches` - Routes Tâches

### Exemple d'utilisation API

```bash
# Lister les PAPA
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
  "commentaire": "Tâche en cours, 75% complétée"
}
```

## Permissions Requises

Toutes les routes respectent les permissions Spatie définies dans `RolePermissionSeeder` :

- `papas.view`, `papas.create`, `papas.edit`, `papas.delete`, `papas.validate`, `papas.lock`
- `objectifs-globaux.*`
- `axes-strategiques.*`
- `actions-prioritaires.*`
- `activites.*`, `activites.chiffrer`
- `taches.*`, `taches.update-avancement`

## Paramètres de Filtrage

### Liste des PAPA
- `?annee=2025` - Filtrer par année
- `?statut=en_preparation` - Filtrer par statut

### Liste des Tâches
- `?activite_id=1` - Filtrer par activité
- `?responsable_id=1` - Filtrer par responsable
- `?statut=en_cours` - Filtrer par statut

### Liste des Activités
- `?action_prioritaire_id=1` - Filtrer par action prioritaire
- `?direction_id=1` - Filtrer par direction
- `?statut=en_cours` - Filtrer par statut

## Consolidation Automatique

Certaines actions déclenchent automatiquement la consolidation :

- ✅ Création/modification de tâche → Consolidation activité
- ✅ Mise à jour avancement tâche → Consolidation complète jusqu'au PAPA
- ✅ Mise à jour chiffrage activité → Consolidation financière
- ✅ Modification activité → Consolidation action prioritaire

## Prochaines Routes à Ajouter

- Routes pour KPI
- Routes pour Preuves
- Routes pour Documents (GED)
- Routes pour Validations
- Routes pour Alertes
- Routes pour Tableaux de bord
- Routes pour Reporting




