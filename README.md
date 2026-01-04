# SUIVI-PAPA-CEEAC

Application web institutionnelle pour le suivi et l'évaluation des Plans d'Action Prioritaires Annuels (PAPA) de la Commission de la CEEAC.

## 📋 Description

Cette application permet à la Commission de la CEEAC de :
- Planifier et structurer les PAPA annuels
- Suivre l'avancement physique et financier
- Gérer les validations hiérarchiques
- Générer des rapports institutionnels
- Piloter par les résultats

## 🚀 Installation Rapide

Voir le [Guide de Démarrage](GUIDE_DEMARRAGE.md) pour les instructions détaillées.

```bash
# Installer les dépendances
composer install
npm install

# Configurer
cp .env.example .env
php artisan key:generate

# Base de données
php artisan migrate
php artisan db:seed --class=RolePermissionSeeder

# Démarrer
php artisan serve
```

## 📚 Documentation

- [Récapitulatif Final](RECAPITULATIF_FINAL.md) - Vue d'ensemble complète
- [Guide de Démarrage](GUIDE_DEMARRAGE.md) - Instructions d'installation et utilisation
- [Documentation des Routes](ROUTES_DOCUMENTATION.md) - Toutes les routes disponibles
- [Architecture Implémentée](ARCHITECTURE_IMPLEMENTEE.md) - Architecture technique

## 🏗️ Architecture

- **Framework :** Laravel 11
- **Base de données :** MySQL
- **RBAC :** Spatie Laravel Permission
- **Architecture :** MVC + Services

## ✨ Fonctionnalités Principales

✅ Gestion complète de la chaîne PAPA (Objectifs → Axes → Actions → Activités → Tâches)
✅ Consolidation automatique de l'avancement physique et financier
✅ Chiffrage financier au niveau activité
✅ Gestion des rôles et permissions institutionnels
✅ Workflow de validation hiérarchique
✅ Support API REST

## 📊 État d'Avancement

**~90% de l'architecture de base complétée**

- ✅ Migrations et modèles
- ✅ Services de consolidation
- ✅ Contrôleurs principaux
- ✅ Routes web et API
- ✅ Rôles et permissions
- ⏳ Vues et interface utilisateur (à développer)
- ⏳ Tableaux de bord (à développer)
- ⏳ Système de reporting (à développer)

## 🔐 Rôles Disponibles

- Président de la Commission
- Vice-Président
- Cabinet du Président
- Commissaire
- Secrétaire Général
- Directeur
- Audit Interne
- ACC (Agence Comptable Centrale)
- CFC (Contrôle Financier Central)
- Administrateur Système

## 🛠️ Commandes Artisan

```bash
# Consolider un PAPA
php artisan papa:consolidate {id_ou_annee}

# Options
php artisan papa:consolidate 1 --type=physical  # Seulement physique
php artisan papa:consolidate 1 --type=financial # Seulement financier
php artisan papa:consolidate 1 --type=all       # Les deux (défaut)
```

## 📝 License

Propriété de la Commission de la CEEAC.

## 👥 Contact

Pour toute question ou support, contacter l'équipe de développement.

---

**Version :** 1.0.0  
**Dernière mise à jour :** 2026-01-03
