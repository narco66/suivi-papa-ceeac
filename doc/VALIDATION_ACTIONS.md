# Tickets de correction immédiates

## 1. Service `ValidationWorkflowService` (automatisation collégiale)
- **Contexte** : `ValidationController` enregistre les décisions mais ne déclenche ni la mise à jour des statuts parents ni la génération automatique de la validation finale du PAPA (`PapaController::lock`).  
- **Action** : créer un service injecté dans `ValidationController` qui, après chaque `approve/reject/requestCompletion`, remonte la chaîne (tâche → activité → action → axe → objectif → PAPA) et :
  1. met à jour les statuts (`activite->statut`, `action->statut`, …) selon le booléen `decision`;
  2. enregistre une validation synthétique par niveau (operationnel/sectoriel/administratif/strategique/collégial) ;
  3. déclenche le verrouillage du PAPA via `PapaController::lock` si toutes les validations **requis** sont `valide`.
- **Références** : `app/Http/Controllers/ValidationController.php`, `app/Models/Papa.php`, services `AvancementService`, `ConsolidationService`.

## 2. Policies de périmètre structurel
- **Contexte** : les contrôleurs `ActionPrioritaireController`, `ActiviteController`, `TacheController` appliquent des permissions globales mais n’empêchent pas un utilisateur hors périmètre de modifier un objet.  
- **Action** : écrire des policies spécifiques (`ActionPrioritairePolicy`, `ActivitePolicy`, `TachePolicy`) qui vérifient la correspondance entre `auth()->user()->structure_id` (ou des structures parentes) et `structure_id`/`direction_id` de l’objet, puis les attacher dans les contrôleurs. Ajouter des tests `tests/Feature` pour chaque rôle (Commissaire, Directeur, SG).  
- **Références** : `app/Models/Structure.php`, `app/Models/User.php`.

## 3. Générateur automatique d’alertes critiques
- **Contexte** : aucune détection automatique : les alertes sont créées manuellement (`AlerteController`). Or la section 14 exige des déclencheurs pour retards/écarts physiques-financiers.  
- **Action** : créer un observer/app service qui écoute les sauvegardes de `Tache`/`Activite` ; calcule la complétion vs. calendrier/coût ; crée ou escalade une alerte (`Alerte::create`) lorsque l’avancement est en retard ou le coût dépasse un seuil paramétrable dans la `ConsolidationService`.  
- **Références** : `app/Models/Tache.php`, `app/Models/Activite.php`, `app/Http/Controllers/AlerteController.php`, `database/migrations/2026_01_03_061355_create_alertes_table.php`.

## 4. Couverture de tests automatisés
- **Contexte** : aucun test n’a été fourni ; le périmètre exige des scénarios auditables (validations, alertes, RBAC).  
- **Action** : ajouter des tests `tests/Feature/ValidationWorkflowTest.php`, `AlertDetectionTest.php`, `PerimeterPolicyTest.php` qui :
  1. simulent la chaîne révolutionnaire (création du PAPA, déclinaison, validation collégiale, verrouillage) et s’assurent que les statuts se propagent ;
  2. générent un retard ou un dépassement financier pour vérifier qu’une alerte critique est déclenchée et escalade vers le niveau supérieur ;
  3. vérifient qu’un utilisateur d’un autre département reçoit `403` lorsqu’il tente d’éditer une action prioritaire.  
- **Références** : `tests/`, `database/seeders/PapaTestSeeder.php` pour fixtures.

## 5. Documentation utilisateur et reporting
- **Contexte** : outre le rapport déjà produit, formaliser un manuel utilisateur/guide de validation pour la Présidence, le Cabinet et les structures de contrôle.  
- **Action** : étoffer `doc/VALIDATION_GOVERNANCE.md` avec des diagrammes (ou annexes) sur la circulation des statuts, les notifications, les tableaux de bord stratégiques, et lier la GED/alertes/parcours de preuve.  
- **Références** : `resources/views/dashboards/*`, `doc/VALIDATION_GOVERNANCE.md`.
