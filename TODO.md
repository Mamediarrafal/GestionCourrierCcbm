# TODO - Correction du problème d'imputation

## ✅ Étape 1: Corriger la logique de filtrage
- **Fichier**: `app/controllers/ImputationController.php`
- **Méthode**: `traitement_imputation` (lignes 300-320)
- **Action**: ✅ Modifié `(imputation.origine='".USER_ID."')` vers `(imputation.iduser='".USER_ID."')` pour les destinataires
- **Raison**: Les destinataires voient maintenant seulement les imputations qui leur sont assignées, pas celles qu'ils ont créées

## ⏳ Étape 2: Tester la correction
- [ ] Vérifier que Pape Alioune SARR ne voit que ses propres imputations
- [ ] Vérifier que Mme Sow ne voit que ses propres imputations
- [ ] S'assurer que les autres rôles d'utilisateurs ne sont pas affectés

## ⏳ Étape 3: Validation finale
- [ ] Confirmer que le problème est résolu
- [ ] Vérifier qu'il n'y a pas de régression dans d'autres fonctionnalités
