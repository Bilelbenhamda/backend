-- ============================================================
--  database_setup.sql  —  Création de la BDD et de la table
--  Exécuter dans phpMyAdmin > Onglet SQL
-- ============================================================

-- 1. Créer la base de données
CREATE DATABASE IF NOT EXISTS mon_site
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- 2. Sélectionner la base
USE mon_site;

-- 3. Créer la table contacts
CREATE TABLE IF NOT EXISTS contacts (
    id         INT          NOT NULL AUTO_INCREMENT,
    nom        VARCHAR(150) NOT NULL,
    email      VARCHAR(255) NOT NULL,
    message    TEXT         NOT NULL,
    date_envoi DATETIME     NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
