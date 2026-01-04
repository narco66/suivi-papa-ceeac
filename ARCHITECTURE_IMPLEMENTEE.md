# Architecture Implémentée - SUIVI-PAPA-CEEAC

## Résumé de l'implémentation

Ce document résume l'architecture de base créée pour l'application SUIVI-PAPA-CEEAC selon le cahier des charges.

## Migrations créées

### 1. Structures institutionnelles
- **Table**: `structures`
- **Champs**: code, nom, description, type, niveau_institutionnel, structure_parent_id
- **Types**: département, direction, structure_rattachée, cabinet_president, secretariat_general

### 2. Chaîne PAPA principale
- **papas**: année, version, statut, validation, verrouillage
- **objectifs_globaux**: code, intitule, description, rattaché à PAPA
- **axes_strategiques**: code, intitule, description, rattaché à ObjectifGlobal + Structure
- **actions_prioritaires**: code, intitule, description, rattaché à AxeStrategique + Structure
- **activites**: code, intitule, description, chiffrage financier complet, rattaché à ActionPrioritaire + Direction
- **taches**: code, intitule, description, avancement, rattaché à Activite (avec support sous-tâches)

### 3. Modules transversaux
- **kpis**: Indicateurs de performance (rattachement polymorphique)
- **preuves**: Preuves de résultats (rattachement polymorphique + lien vers documents)
- **documents**: GED intégrée (rattachement polymorphique)
- **validations**: Workflow de validation hiérarchique (rattachement polymorphique)
- **alertes**: Système d'alertes et escalade (rattachement polymorphique)
- **audit_logs**: Journal d'audit complet

### 4. Utilisateurs enrichis
- **users**: Table enrichie avec profil complet (téléphone, WhatsApp, avatar, structure, etc.)

## Modèles Eloquent à compléter

Les modèles suivants ont été créés mais doivent être complétés avec :
- Relations Eloquent
- Attributs fillable
- Casts
- Scopes
- Méthodes de calcul (consolidation, avancement)

### Modèles créés :
1. Structure
2. Papa
3. ObjectifGlobal
4. AxeStrategique
5. ActionPrioritaire
6. Activite
7. Tache
8. Kpi
9. Preuve
10. Document
11. Validation
12. Alerte
13. AuditLog
14. User (partiellement complété)

## Prochaines étapes recommandées

### 1. Compléter les modèles Eloquent
- Ajouter toutes les relations (belongsTo, hasMany, morphMany, etc.)
- Définir les attributs fillable
- Ajouter les casts (dates, decimals, json, etc.)
- Implémenter les scopes utiles

### 2. Services de consolidation
Créer des services pour :
- Calcul automatique de l'avancement physique (Tâches → Activités → Actions → Axes → Objectifs)
- Calcul automatique de l'avancement financier
- Consolidation des KPI
- Détection automatique des alertes

### 3. Configuration Spatie Permission
Créer un seeder pour :
- Rôles institutionnels (Président, Vice-Président, Commissaire, SG, Directeur, etc.)
- Permissions par module
- Attribution des rôles aux utilisateurs

### 4. Contrôleurs
Créer les contrôleurs pour :
- Gestion du PAPA
- Gestion de la chaîne hiérarchique
- Tableaux de bord (par niveau)
- Reporting
- GED

### 5. Middleware et Policies
- Middleware pour vérifier les droits d'accès par périmètre
- Policies pour les différents objets métiers

### 6. Services de validation
- Workflow de validation hiérarchique
- Notifications
- Escalade automatique

## Points d'attention

1. **Ordre des migrations**: La migration `add_profile_fields_to_users_table` doit être exécutée après `create_structures_table`
2. **Foreign keys**: La foreign key `document_id` dans `preuves` est ajoutée dans une migration séparée
3. **Rattachements polymorphiques**: Plusieurs tables utilisent des relations polymorphiques (morphMany) pour plus de flexibilité
4. **Soft deletes**: Toutes les tables principales ont soft deletes activé pour l'historisation
5. **Métadonnées**: Chaque table a un champ JSON `metadata` pour extensibilité future

## Structure de la chaîne PAPA

```
PAPA (année, version)
  └─ ObjectifGlobal
       └─ AxeStrategique (rattaché à Structure)
            └─ ActionPrioritaire (rattaché à Structure)
                 └─ Activite (rattaché à Direction, chiffrage financier)
                      └─ Tache (avancement)
                           └─ Sous-tâche (optionnel)
```

## Consolidation automatique

L'avancement est consolidé automatiquement du bas vers le haut :
- Tâches → Activités (moyenne pondérée)
- Activités → Actions prioritaires
- Actions → Axes stratégiques
- Axes → Objectifs globaux
- Objectifs → PAPA

Même principe pour le suivi financier.




