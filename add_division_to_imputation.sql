-- Script SQL pour ajouter la colonne 'division' à la table 'imputation'
-- Exécutez ce script dans phpMyAdmin ou via la ligne de commande MySQL

USE courrierccbm;

-- Vérifier si la colonne existe déjà
SELECT COLUMN_NAME 
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = 'courrierccbm' 
AND TABLE_NAME = 'imputation' 
AND COLUMN_NAME = 'division';

-- Si la colonne n'existe pas, l'ajouter
ALTER TABLE imputation 
ADD COLUMN division VARCHAR(255) DEFAULT NULL AFTER iduser;

-- Vérifier si la colonne a été ajoutée
SELECT COLUMN_NAME 
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = 'courrierccbm' 
AND TABLE_NAME = 'imputation' 
AND COLUMN_NAME = 'division';

-- Ajouter également à la table 'courrier' si nécessaire
ALTER TABLE courrier 
ADD COLUMN division VARCHAR(255) DEFAULT NULL AFTER etat;

-- Vérifier pour la table courrier
SELECT COLUMN_NAME 
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = 'courrierccbm' 
AND TABLE_NAME = 'courrier' 
AND COLUMN_NAME = 'division';
