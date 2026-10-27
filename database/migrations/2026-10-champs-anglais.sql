-- Migration : version anglaise des contenus saisis dans l'admin.
-- À exécuter UNE FOIS, après 2026-10-champs-nocturne.sql.
-- Champs vides = l'API renvoie le texte français.

ALTER TABLE portfolio_realisations
    ADD COLUMN titre_en       VARCHAR(255) NULL AFTER titre,
    ADD COLUMN description_en TEXT         NULL AFTER description,
    ADD COLUMN badge_en       VARCHAR(60)  NULL AFTER badge;

ALTER TABLE portfolio_competences
    ADD COLUMN nom_en         VARCHAR(255) NULL AFTER nom,
    ADD COLUMN description_en TEXT         NULL AFTER description;
