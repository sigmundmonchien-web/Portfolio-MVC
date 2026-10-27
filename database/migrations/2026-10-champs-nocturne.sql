-- Migration : champs nécessaires au design Nocturne du portfolio.
-- À exécuter UNE FOIS sur une base déjà préfixée (après 2026-10-prefixe-tables.sql).
-- Pour une nouvelle base, database/schema.sql contient déjà ces colonnes.

-- Projets : badge ("Stage · 2026"), liens vers la démo et le code, ordre d'affichage
ALTER TABLE portfolio_realisations
    ADD COLUMN badge     VARCHAR(60)  NULL AFTER description,
    ADD COLUMN lien_demo VARCHAR(255) NULL AFTER image,
    ADD COLUMN lien_code VARCHAR(255) NULL AFTER lien_demo,
    ADD COLUMN ordre     INT NOT NULL DEFAULT 0;

-- Compétences : courte description et ordre d'affichage
ALTER TABLE portfolio_competences
    ADD COLUMN description TEXT NULL AFTER nom,
    ADD COLUMN ordre       INT NOT NULL DEFAULT 0;
