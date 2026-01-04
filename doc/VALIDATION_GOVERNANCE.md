<!-- Documentation alignée sur le cahier des charges PAPA – section 15 validation collégiale -->
# Procédures institutionnelles de validation et de verrouillage

## 1. Principes gouvernance / RBAC
- Les rôles et périmètres sont matérialisés par les structures (`app/Models/Structure.php`) et l’attribution de rôles (Spatie).  
- Les contrôleurs métiers (`ActionPrioritaireController`, `ActiviteController`, `TacheController`, `PapaController`, `ValidationController`) appliquent déjà les permissions `permission:*` pour les CRUD actions, ce qui représente le socle RBAC.  
- Pour renforcer la cohérence, chaque contrôleur devra garantir que l’utilisateur appartient au périmètre institutionnel (structure, département, Cabinet, audit) de l’objet qu’il manipule.

## 2. Workflow de validation collégiale
1. **Phase d’élaboration** (Directions / Commissaires / SG)
   - Création du PAPA via `PapaController::store` (statut `en_preparation`).  
   - Déclinaison descendante jusqu’aux tâches (`ActionPrioritaireController`, `ActiviteController`, `TacheController`).  
   - Consolidation automatique (`AvancementService`, `FinanceService`, `ConsolidationService`) à chaque création/édition pour maintenir la chaîne phys./financière.
2. **Circuit hiérarchique**
   - Validations nationales et sectorielles via `ValidationController::store` avec `niveau_validation` (`operationnel`, `sectoriel`, `administratif`, `strategique`).  
   - Chaque validation conserve son décision (`decision`), son ordre et le validateur (`validateur_id`), garantissant la trace (section 15).  
   - Les décisions (`approve`, `reject`, `requestCompletion`) sont tracées dans `validations` et peuvent déclencher la modification du statut parent (à automatiser).  
3. **Validation collégiale et verrouillage**
   - Le PAPA passe de `valide` à `verrouille` via `PapaController::lock` uniquement après validation finale (`papas.validate`) et respect du principe collégial (Commissaires + Cabinet + Président).  
   - Les validations stratégiques (niveau `strategique` / `collegial`) doivent déclencher une consolidation globale (`ConsolidationService::consoliderPapaComplet`) et déclencher un workflow de verrouillage institutionnel.

## 3. Consolidation et traçabilité
- `AvancementService` calcule l’avancement des tâches → activité → action → axe → objectif, tandis que `FinanceService` agrège les coûts.  
- `PapaController::consolidate` permet un recalcul manuel, et `TacheController::updateAvancement` remonte jusqu’au PAPA (`ConsolidationService::consoliderAvancement`).  
- La GED (`Document`, `Preuve`, `DocumentController`) assure la traçabilité documentaire et lie les preuves à chaque niveau de validation (section 12).

## 4. Gouvernance opérationnelle recommandée
- Documenter les statuts autorisés par niveau (`taches`, `activites`, `axes`, `papa`) et les transitions (`brouillon`, `soumis`, `valide`, `verrouille`, `archive`).  
- Formaliser un schéma de notification (alertes, validations). Les contrôleurs `AlerteController` et `ValidationController` affichent déjà des listes filtrées par urgence/critique, il faut désormais produire un manuel utilisateur.
 
## 5. Références rapides
- `app/Http/Controllers/PapaController.php` : création/versioning, validation finale, verrouillage.  
- `app/Http/Controllers/ActionPrioritaireController.php`, `ActiviteController.php`, `TacheController.php` : consolidation ascendante et permissions.  
- `app/Http/Controllers/ValidationController.php` : workflow multi-niveaux, décisions loggées.  
- `app/Http/Controllers/PreuveController.php` & `DocumentController.php` : dossier des preuves, versioning, visibilité (section 12).  
- `app/Http/Controllers/AlerteController.php` : prise en charge manuelle des alertes et escalades critiques (section 14).  
