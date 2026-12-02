# Corrections de l’audit design — plan d’exécution

> **For agentic workers:** Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Corriger les neuf constats de l’audit approuvé, vérifier l’ensemble et préparer une PR sans fusion.

**Architecture:** Conserver Laravel/Fortify, Inertia/React, Filament et la charte sombre. Mutualiser les champs et la recherche, conserver le contexte de navigation dans des URL internes validées, rendre les médias résilients sans modifier le stockage.

**Tech Stack:** Laravel, React/TypeScript, Tailwind, Radix, PostgreSQL, Garage ; outils via Make/Docker.

**Spec:** Audit de cette conversation, neuf corrections explicitement demandées le 2 décembre 2026.

## Contraintes

- Nouvelle branche `codex/design-audit-fixes` ; aucune fusion avant accord explicite.
- FR/EN, comportements clavier et mobile conservés ; aucune nouvelle dépendance.
- Tests exclusivement sur `gamestackr_testing` ; ne pas modifier les comptes existants pour les vérifications.
- Tests de comportement utiles ; les retouches de texte/CSS sont vérifiées par inspection, sans tests qui recopient leur implémentation.

## Points de vigilance

- Retours : interdire les URL externes, conserver filtres/pagination, gérer accès direct, variantes et changement de langue.
- Recherche : annuler une saisie différée lors d’un changement de page/langue et ne pas perdre la saisie suivante.
- Formulaires : associer aides/erreurs, conserver les attributs natifs, ne pas annoncer un succès inexistant.
- Images : source absente ou cassée, changement de variante, dimensions inconnues et formats horizontaux.
- Mobile : 320/390 px, libellés longs, focus ; l’admin et les fonctions de sécurité doivent rester utilisables.

## Exécution

- [x] 1. P1 : distinguer le contour de contrôle des bordures décoratives ; corriger les annonces de publication FR/EN. Vérifier le contraste et les traductions.
- [x] 2. P2 formulaires : `FormField` commun pour label/aide/erreur ; règle de mot de passe lisible issue de `passwordRules`. Tests de rendu et règles avant implémentation, puis contrôle navigateur.
- [x] 3. P2 catalogue : en-tête mobile compact, sélecteur mobile ; recherche de cartes différée comme les extensions, remise à zéro accessible ; retours contextualisés. Tests de navigation avant implémentation et essais de parcours.
- [x] 4. P2 activation : accueil et dashboard centrés sur le catalogue ; collections annoncées clairement comme à venir, sans grand panneau bloquant l’accès aux jeux.
- [x] 5. P2 médias : repli commun sur erreur, espace réservé, intégration grille/galerie/zoom. Tests de rendu puis contrôle visuel.
- [x] 6. Vérification technique : `make check`, `make assets`, `make up`, `make test-storage`, FR/EN, mobile/desktop, état vide, erreur et clavier. Revue indépendante et état de publication suivis dans la PR.
-   7. Publication : la PR consigne le dernier SHA revu, les conclusions, les preuves et la CI `tests / ci`. Elle reste ouverte pour accord explicite de fusion.

## Suivi

- Base : `4177471` ; checkout initial propre. Moteur Impeccable indisponible pendant l’audit : appliquer les playbooks et le contexte existant directement.
- Décisions : conserver les composants ; recherche à la saisie (350 ms), catalogue mobile en select, retours contextualisés internes. L’audit et l’accord de correction constituent le périmètre approuvé.

## Vérification de l’interface

- Contrôle sombre : contour `#71829f` sur carte `#212937`, contraste calculé **3,75:1** (audit : 1,40:1) ; sur fond de champ `#181e29`, **4,29:1**. Couleurs confirmées dans le navigateur.
- Pokémon, 390 × 844 : recherche à **477,5 px** (audit : 835,5 px), première extension à **819,5 px** (audit : 1177,5 px). Aucun débordement horizontal constaté à 320 et 390 px.
- Recherche « 151 » → extension → langue anglaise → retour : recherche conservée. Cartes : recherche automatique, résultat vide, remise à zéro, variante et retour à l’édition filtrée vérifiés.
- Zoom ouvert au clavier, fermé avec Échap ; focus restitué au déclencheur. Image cassée et format horizontal vérifiés avec une page temporaire utilisant les vrais composants, puis supprimée.
- Connexion invalide : `aria-invalid=true`, `aria-describedby=email-error`, message `role=alert`. Inscription : aide de 8 caractères issue de la règle locale ; règles de production à 12 caractères avec catégories vérifiées dans les tests et sur fixture de sécurité.
- Dashboard et sécurité contrôlés visuellement sur données fictives, sans créer/modifier un compte. Parcours authentifiés et admin couverts par les tests serveur/rendu ; pas de session administrateur réelle utilisée.
- La compilation de production a réussi. Le premier `make check` a validé PHPStan et 705 tests PHP, puis révélé trois attentes de rendu à mettre à jour pour les URL contextualisées ; assertions renforcées et fixture complétée, sans neutraliser les contrôles.

## Résultat des contrôles finaux

- `make check` : réussi — Pint, PHPStan, **706 tests PHP** (682 + 24 de chargement du catalogue), **36 tests frontend**, lint et TypeScript.
- `make assets` : compilation de production réussie ; `make up` puis `make test-storage` : **3 tests / 51 assertions** réussis.
- `git diff --check` : réussi ; page de vérification temporaire supprimée ; aucun changement de dépendance, de données, de compte ou de stockage.
- La revue indépendante a détecté un retour perdu après traversée vers une impression d’une autre extension. Le correctif conserve l’origine dans le même jeu, garde le fil d’Ariane sur l’extension courante et ajoute un test de rendu ainsi qu’un test des destinations rejetées. Le SHA final et la conclusion de relecture sont consignés dans la PR.
