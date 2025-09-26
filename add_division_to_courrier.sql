-- Script SQL pour ajouter la colonne 'division' à la table 'courrier'
-- Exécutez ce script dans phpMyAdmin ou via la ligne de commande MySQL

USE courrierccbm;

-- Vérifier si la colonne existe déjà
SELECT COLUMN_NAME 
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = 'courrierccbm' 
AND TABLE_NAME = 'courrier' 
AND COLUMN_NAME = 'division';

-- Si la colonne n'existe pas, l'ajouter
ALTER TABLE courrier 
ADD COLUMN division VARCHAR(255) DEFAULT NULL AFTER etat;

-- Vérifier si la colonne a été ajoutée
SELECT COLUMN_NAME 
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = 'courrierccbm' 
AND TABLE_NAME = 'courrier' 
AND COLUMN_NAME = 'division';
