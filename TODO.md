# TODO - Correction du problème de filtrage des imputations

## Problème identifié
Les destinataires peuvent voir les imputations des autres destinataires au lieu de voir seulement les leurs.

## Étapes à suivre

### Étape 1: Corriger la logique de filtrage ✅
- **Fichier**: `app/controllers/ImputationController.php`
- **Méthode**: `traitement_imputation` (lignes 300-320)
- **Action**: Supprimer la condition `(imputation.origine='".USER_ID."')` pour les destinataires
- **Raison**: Cette condition permet aux destinataires de voir les imputations qu'ils ont créées pour d'autres utilisateurs

### Étape 2: Tester la correction
- Vérifier que Pape Alioune SARR ne voit que ses propres imputations
- Vérifier que Mme Sow ne voit que ses propres imputations
- S'assurer que les autres rôles d'utilisateurs ne sont pas affectés

### Étape 3: Validation finale
- Confirmer que le problème est résolu
- Vérifier qu'il n'y a pas de régression dans d'autres fonctionnalités
