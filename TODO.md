EN # TODO for Directeur Général Direct Courrier Treatment Feature

## Current Work
Implementing direct access for "directeur général" (role 33) to process unimputed courriers (etat=1) without prior imputation. This includes a new menu link "Traitement courriers", a list view of available courriers, and direct treatment functionality via AJAX.

## Key Technical Concepts
- PHP MVC framework (custom, with SecureController, PDODb).
- Role-based access control (RBAC) via `role_permissions` table and `libs/ACL.php`.
- Hierarchical filtering by user level (`niveau_imputation`: 1 for directors).
- Database: MySQL (`courrier`, `etat`, `evenement` for logging).
- Views: PHP templates with Bootstrap, AJAX for actions.
- No new dependencies; uses existing joins/filters.

## Relevant Files and Code
- **helpers/Menu.php**: Added menu item `['path' => 'courrier/traitement_direct', 'label' => 'Traitement courriers', 'icon' => '<i class="material-icons ">create</i>']` to `$navbarsideleft`.
  - Recent change: Appended after 'courrier_sortant' entry.
- **app/controllers/CourrierController.php**: Will add `traitement_direct` (list view for etat=1, role 33 bypass) and `traiter_direct` (AJAX update etat=1 to 4, log event).
  - Builds on existing `applyHierarchicalFiltering`, `courriersaimputer`, `traiter_courrier`.
- **app/views/courrier/**: New `traitement_direct.php` (copy from `courriersaimputer.php`, add "Traiter" button for AJAX).
- **DB Tables**: `role_permissions` (insert for role 33), `courrier` (update etat), `evenement` (log).

## Problem Solving
- Access: Role 33 bypasses imputation filters (as in existing code); enforce via ACL and explicit checks.
- Filtering: Reuse `applyHierarchicalFiltering` but override for role 33 to show all etat=1.
- Treatment: Mirror `traiter_courrier` but allow on etat=1, set `traite_par`/`date_traitement`.
- No issues with existing code; changes are additive.

## Pending Tasks and Next Steps
From the approved plan: Detailed code update plan at file level.

- [x] Edit helpers/Menu.php: Add new menu item for "Traitement courriers" (completed: path='courrier/traitement_direct').

- [x] Edit app/controllers/CourrierController.php:
  - Add `function traitement_direct()`: List courriers with etat=1, join etat/expediteur, bypass hierarchy for role 33, render 'courrier/traitement_direct.php'.
    - Quote from plan: "Query courriers with etat=1 (unimputed/nouveau), join etat/expediteur. Apply minimal filtering (bypass hierarchy for role 33)."
  - Add `function traiter_direct($courrier_id)`: AJAX for role 33, update etat=1 to 4, log to evenement.
    - Quote from plan: "For role 33 only, update etat=1 to etat=4 (treated), set traite_par/date_traitement, log to evenement. Return JSON."

- [x] Create app/views/courrier/traitement_direct.php:
  - Copy/modify from courriersaimputer.php: Display list with columns (idcourrier, reference, date, expediteur, intitule, objet, fichier, etat), add "Traiter" button calling AJAX to /courrier/traiter_direct/{id}.
    - Include search/filter (date_reception, expediteur, etat=1 fixed).
    - Quote from plan: "List unimputed courriers with 'Traiter' button calling AJAX traiter_direct."

- [ ] Setup Permissions (Manual Step):
  - Insert into role_permissions: (role_id=33, page_name='courrier', action_name='traitement_direct')
  - Insert: (role_id=33, page_name='courrier', action_name='traiter_direct')
    - Use Role_permissionsController UI (navigate to /role_permissions/add) or run SQL manually in phpMyAdmin/WAMP.
    - Quote from plan: "Ensure role 33 has entry in role_permissions for courrier/traitement_direct and courrier/traiter_direct."
    - Note: Automated insert failed due to DB access; perform manually.

- [ ] Testing:
  - Login as role 33: Verify menu visible/accessible, lists etat=1 courriers, treatment works (etat updates, log created).
  - Non-33 role: Should 403 on access.
  - Quote from plan: "Test: Login as role 33, verify menu link appears/accessible, lists etat=1 courriers, treatment updates etat/logs correctly."

Update this file after each step completion.
