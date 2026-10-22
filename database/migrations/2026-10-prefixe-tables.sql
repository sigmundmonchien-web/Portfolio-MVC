-- Migration : ajoute le préfixe "portfolio_" aux tables existantes.
-- À exécuter UNE FOIS sur une base créée avec l'ancien schéma (avant octobre 2026).
-- Les données sont conservées : seules les tables sont renommées.
-- Pour une nouvelle base, utiliser plutôt database/schema.sql.

RENAME TABLE
    technologies              TO portfolio_technologies,
    competences               TO portfolio_competences,
    competences_technologies  TO portfolio_competences_technologies,
    realisations              TO portfolio_realisations,
    realisations_technologies TO portfolio_realisations_technologies,
    messages                  TO portfolio_messages,
    users                     TO portfolio_users,
    throttle                  TO portfolio_throttle;
