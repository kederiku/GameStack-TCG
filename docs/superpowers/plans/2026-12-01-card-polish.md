# Finition visuelle des fiches de cartes

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Peaufiner la lecture des fiches existantes à la demande « Impeccable polish », sans remplacer leur identité visuelle.

**Architecture:** Ajustements locaux de présentation React. La référence du jeu reste dans le fil d’Ariane ; les règles précèdent les variantes. Les données, routes et sélections sont conservées.

**Tech Stack:** React, TypeScript, Tailwind, Inertia et composants partagés existants ; outils dans Docker.

**Spec:** `docs/superpowers/specs/2026-11-30-card-catalogue-and-variants-design.md`, particulièrement §7, complétée par la demande de finition du 1er décembre 2026.

## Global Constraints

- Respect du design system existant : palette sombre, Big Shoulders Display, Instrument Sans et tokens sémantiques actuels.
- « Visuel entier sans rognage, choix de côté/vue et zoom accessible ; état vide explicite lorsqu'un média manque. »
- « Les variantes mécaniques de famille sont séparées. »
- Conserver tous les textes, langues de repli, valeurs et distinctions de transcription ; aucun changement métier, de stockage ou d’API.
- Réutiliser `codex/card-catalogue-and-variants`. Mettre à jour la PR 11, sans fusion ni fusion automatique.
- Une inspection initiale groupée et une confirmation groupée après les changements ; pas de boucle ouverte de retouches.

## Review Focus

- Titres longs et métadonnées : retour à la ligne sans élargir le contenu.
- Valeurs nulles, zéro et symboliques : rendu inchangé couvert par les tests existants.
- Variantes : liens, groupes et langues conservés après leur déplacement.
- Faces et assemblages : commandes clavier, paramètres et ancres inchangés.
- Liens et zoom : focus visible, survol cohérent, aucune animation imposée.

## Task 1: Affiner la hiérarchie et les détails visuels

**Files:**

- Modify: `resources/js/pages/games/card.tsx`
- Modify: `resources/js/components/cards/card-rules.tsx`
- Modify: `resources/js/components/cards/card-gallery.tsx`
- Modify: `resources/js/components/cards/card-variants.tsx`
- Modify if the same local refinement requires it: `resources/js/components/cards/card-tile.tsx`
- Create: `docs/superpowers/card-polish-verification.md`
- Existing validation: `tests/Frontend/card-rendering.test.ts`, `tests/Frontend/card-navigation.test.ts`

**Interfaces:** Props, DTOs et signatures existants, sans modification.

- [ ] Lire les composants et les références Impeccable `polish.md` et `craft-floor.md` avant toute édition. Le lanceur de contexte est indisponible ; utiliser les conventions observées, sans installation ni création artificielle de DESIGN.md.
- [ ] Dans la fiche, supprimer le libellé de jeu redondant au-dessus du titre (le jeu reste nommé et accessible dans le fil d’Ariane). Conserver le titre d’impression distinct et tous les badges. Placer les règles avant les variantes dans l’ordre du DOM et de lecture.
- [ ] Dans les règles, remplacer les petites cases encadrées imbriquées par une grille de définitions sobre à espacements cohérents. Conserver l’enveloppe de section partagée, les colonnes adaptatives et les valeurs intactes. Donner aux paragraphes longs une mesure de lecture bornée et aux valeurs numériques un alignement stable.
- [ ] Harmoniser localement espacements, titres et états de survol/focus. Indiquer clairement les liens de variantes avec une flèche Lucide discrète et décorative ; garder le texte du lien complet. Le zoom conserve son libellé et reçoit une affordance de survol cohérente. Aucun mouvement gratuit, aucune nouvelle palette, aucun rognage d’image.
- [ ] Exécuter `make check` et `make assets`, puis `git diff --check`. Ne pas ajouter de tests qui ne feraient que répéter les classes CSS ; les scénarios fonctionnels existants restent applicables.
- [ ] Le contrôleur vérifie une fois le rendu groupé à 1440, 820 et 390 px, les fiches Nami/Urza, le zoom et la navigation de variante/face. Réunir les éventuels défauts dans une seule correction, puis confirmer uniquement ceux-ci si nécessaire.
- [ ] Consigner le résultat exact et les limites dans le rapport. Faire relire le delta par un agent indépendant, puis publier la branche et attendre la CI sur le SHA relu. Conserver la PR ouverte.
