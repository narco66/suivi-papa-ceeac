# Charte UI/UX CEEAC – SUIVI-PAPA

## 1. Vision institutionnelle
- Palette CEEAC : puissance et solennité. Bleu institutionnel profond (#0C3483) pour fonds / barres latérales.
- Lisibilité premium avec typographies sans-serif modernes et hiérarchies strictes.
- Ergonomie dashboard-centric (sidebar gauche fixe, header top, carte + grille).

## 2. Design tokens principaux

### 2.1 Palette couleurs
| Usage | Variable CSS | Exemple |
| --- | --- | --- |
| Bleu institutionnel (fond global) | `--ceeac-primary` | `#0C3483` |
| Bleu secondaire (cards, headers) | `--ceeac-secondary` | `#163C99` |
| Bleu foncé (sidebar, typography) | `--ceeac-slate` | `#051F48` |
| Background clair | `--ceeac-surface` | `#F6F6F7` |
| Texte principal | `--ceeac-text` | `#131C3F` |
| Normal / Conforme | `--ceeac-status-normal` | `#2CB34A` |
| Vigilance / À surveiller | `--ceeac-status-warning` | `#F1C400` |
| Critique / Urgent | `--ceeac-status-critical` | `#E63918` |
| Bordures & dividers | `--ceeac-divider` | `#D1D6E2` |

### 2.2 Typographie
- Police principale : `Inter`, `Source Sans 3`, fallback `sans-serif`.
- Titres stratégiques : 24px, `font-weight:700`, letter-spacing 0.08em.
- Sous-titres analytiques : 18px semi-bold.
- Texte fonctionnel : 14px regular, line-height 1.4.
- KPI numerics : `DM Sans` 32–48px bold.
- Indicateurs secondaires : 12px uppercase, tracking 0.08em.

### 2.3 Espacements
- Base grid : 8px.
- Small gap : `8px`, medium `16px`, large `24px`, extra-large `32px`.
- Card padding : `24px`.
- Section padding (vertically) : `32px`.
- Sidebar width : `280px`.

### 2.4 Ombrage & bordures
- Ombres subtiles : `0 4px 20px rgba(5, 31, 72, 0.25)`.
- Bords arrondis : 6px radius.
- Dividers 1px `--ceeac-divider`.

## 3. Composants clés

### 3.1 Card institutionnelle
- Fond `--ceeac-secondary` ou surface clair selon état.
- Padding `24px`, border-radius `6px`.
- Header titre + petite action (grande cible export).
- Élévation légère (ombre). Texte `--ceeac-text`.

### 3.2 KPI tile
- Format horizontal (icon, metric, label).
- Background `--ceeac-secondary`, bordure `1px solid rgba(255,255,255,0.15)`.
- Métrique principale en `DM Sans` (32–48px).
- État (trend) en badge `clamp(12px, 1vw, 14px)`.
- Couleurs d’état appliquées à gauche (barre fine ou icon).

### 3.3 Status badges
- Forme pill `border-radius:999px`.
- Padding `4px 12px`.
- Fond selon état :
  - Normal : `#2CB34A` avec texte blanc.
  - Vigilance : `#F1C400` et texte `#0C3483`.
  - Critique : `#E63918` blanc.
- Outline uniquement si tableau gris (stroke `1px solid rgba(255,255,255,0.2)`).

### 3.4 Bandeaux d’alerte / CTA
- Bandeau principal (row) dans header : `background: linear-gradient(90deg, var(--ceeac-primary), #0C488D)`.
- Texte blanc, badges d’état intégrés.
- CTA : bouton `Export PDF` bleu clair `#1D69F4`, `border-radius: 4px`, `padding: 10px 20px`.
- Actions secondaires (filtrer) : outlined, square `8px` radius, `border: 1px solid var(--ceeac-divider)`.

### 3.5 Tableaux / Listes
- Fond `#FFFFFF`, card `card-surface`.
- Ligne active : `background: rgba(12, 52, 131, 0.05)`.
- Typographie en `14px / 16px`.
- Avatar/Responsable aligné à gauche, badge de statut à droite.

### 3.6 Gantt / Visualisations
- Barre de priorité : couleurs `status` correspondantes.
- Échelle temporelle claire (T1..T4).
- Grille alignée, un seul label sur chaque axe (pas de surcharge).
- Gang bridging icons (flag, alarm) minimalistes.

## 4. Ergonomie & normes
- Sidebar fixe (min-height 100%) ; icônes + texte, regroupement modulaire par permission.
- Header superposé (logo CEEAC, titre, date/majs, actions) ; titre capitalisé.
- Cartes alignées sur une grid 12 colonnes ; responsive stacking (1 colonne mobile).
- Accès clavier : focus outline `2px solid #1D69F4`.
- Contrastes >= 4.5:1 (textes), >= 3:1 pour boutons.
- Traçabilité : chaque section affiche source / dernière mise à jour (14px italique).

## 5. Application par profil
- **Présidence** : hero KPI (avancement global, programmes actifs, alertes majeures). Map régionale sur fond bleu dégradé.
- **Secrétariat** : matrices multi-colonnes, focus budgets + risques. Intégrer comparaisons, carrousel de filtres.
- **Directions** : liste des actions critiques, avancement, responsables (avatars). Options de tri/filtres placées sous header.
- **Contrôle & Audit** : tables analytiques, alertes de gravité, données financières sensibles (format monétaire, monospace).

## 6. Livrables front
- Déclare les tokens comme variables CSS/Sass (`:root`).
- Construis des composants `Card`, `KpiTile`, `StatusBadge`, `AlertStrip`.
- Documente exemples d’usage (layout grid), inclut spec pour header + sidebar.
- Intègre règles d’accessibilité (WCAG 2.1) et ISO 9241 (ergonomie).

## 7. Validation
- Compare chaque dashboard aux maquettes fournies (Présidence, SG, Directions, Suivi structuré, Gantt).
- Agrège tests d’accessibilité (axe, Lighthouse).
- Archive captures comparatives pour revue exécutive.
