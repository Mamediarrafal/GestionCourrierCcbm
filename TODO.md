# TODO: Implémenter le filtrage des courriers/imputations par direction

## Étapes à suivre
- [x] Modifier applyHierarchicalFiltering() dans CourrierController.php pour ajouter un filtre par direction pour les utilisateurs non-admin et non-directeur général.
- [x] Ajouter un filtre par direction dans traitement_imputation() de ImputationController.php.
- [ ] Tester le filtrage avec différents utilisateurs (direction Ressources Humaines, autres directions).
- [ ] Vérifier que les imputations sont correctement affichées (déjà filtrées par utilisateur assigné).
- [ ] Mettre à jour les vues si nécessaire pour afficher des messages appropriés en cas d'absence de courriers.
