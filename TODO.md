# TODO: Améliorer la vue "Traitement des Courriers" pour le Directeur Général

Ce fichier suit le plan approuvé pour rendre la vue "traitement des courriers" (courrier/list_par_direction) similaire à "traitement des imputations" : ajouter des champs de traitement (délai, instructions, etc.), des filtres avancés (date imputation, état traitement, priorité), et des actions comme "Traiter" (lien vers imputation/edit_traitement). Focalisé sur les états pending (courrier.etat=5 ou imputation.etat_traitement=1/4). Pour directeur général (rôle=5, niveau_imputation=1), assouplir le filtre direction pour montrer tous les pending dans la direction ou système.

## Étapes Logiques

1. **Mettre à jour app/controllers/CourrierController.php** (logique principale)
   - Ajouter joins : etat_imputation (sur imputation.etat_traitement), instructions (sur imputation.instruction), niveau_de_priorite (sur imputation.niveau_de_priorite).
   - Ajouter champs sélectionnés : imputation.date_imputation, imputation.delai_traitement, imputation.date_limite_traite, etat_imputation.etat_imputation AS etat_traitement_etat, instructions.instruction AS instructions_instruction, niveau_de_priorite.niveau_de_priorite AS priorite_niveau, imputation.idimputation.
   - Ajouter filtre pour pending : $db->where("courrier.etat", 5); ou "imputation.etat_traitement IN (1,4)".
   - Pour directeur général (if(USER_ROLE==5)), commenter ou assouplir $db->where("user.direction", get_active_user('direction')) pour voir tous.
   - Ajouter filtres avancés : date_imputation (range), etat_traitement (select), niveau_de_priorite (select), garder existants (courrier_etat, expediteur).
   - Étendre search_condition pour inclure nouveaux champs (e.g., imputation.date_imputation LIKE ?).
   - Formater dates dans boucle records comme actuel.

2. **Mettre à jour app/views/courrier/list_par_direction.php** (UI)
   - Ajouter cartes de filtres : Date Imputation (input range), Etat Traitement (select via SharedController::etat_imputation_option_list()), Niveau Priorité (select via SharedController::niveau_de_priorite_option_list()).
   - Mettre à jour thead table : Ajouter colonnes Date Imputation, Délai Traitement, Date Limite, Instructions, Etat Traitement, Priorité, Action.
   - Dans tbody : Afficher $data['date_imputation'], $data['delai_traitement'], etc. ; Pour Action : if(pending) <a href="imputation/edit_traitement/<?php echo $data['idimputation']; ?>">Traiter</a>.
   - Mettre à jour filter-tags pour nouveaux filtres (e.g., if(get_value('imputation_etat_traitement')) { ... }).
   - Garder recherche, pagination, empty state, liens fichiers.

3. **Vérifier helpers/Menu.php** (menu rôle-based)
   - S'assurer que pour rôle 5 (directeur général), lien "Traitement des courriers" pointe vers "courrier/list_par_direction".
   - Si besoin, ajouter/redirect vers "courrier/traitement" si méthode séparée.

4. **Tests et Suivi**
   - [ ] Rafraîchir app (WAMP : restart services si besoin).
   - [ ] Login comme directeur général, naviguer vers traitement des courriers : vérifier chargement données pending, filtres fonctionnent, actions lient vers formulaire traitement.
   - [ ] Si vide : Vérifier DB (e.g., SELECT COUNT(*) FROM courrier WHERE etat=5;), ajuster filtres.
   - [ ] Vérifier logs/erreurs ; tester via browser si besoin.
   - [ ] Marquer étapes complétées ici après chaque.

Prochaines étapes : Éditer CourrierController.php, puis view, puis tester.
