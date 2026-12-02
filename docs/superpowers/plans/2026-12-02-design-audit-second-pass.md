# Deuxième passe de corrections design

Périmètre : les dix constats de l’audit du 2 décembre, approuvés dans cette conversation. Continuer sur `codex/design-audit-fixes` ; conserver la PR ouverte et attendre l’accord du propriétaire avant fusion.

## Direction

Conserver la palette sombre, les typographies et les données de référence. Rapprocher les cartes de l’entrée de page, distinguer impression et référence, réduire les contrôles sans choix utile. Utiliser les images disponibles et compacter les replis sans importer de nouveaux visuels. Les recommandations de l’audit constituent la direction approuvée ; les détails ci-dessous sont les choix d’implémentation.

## Ordre et vérifications

- [x] P1 : rendre les textes d’erreur lisibles, avec un token indépendant du fond destructif. Contrôler les contrastes réels.
- [x] P2 : tri naturel des références numériques et alphanumériques, après les ordres éditoriaux explicites. Test HTTP PostgreSQL : 2 avant 10, 51 avant 208, A2 avant A10, ordres explicites prioritaires, références absentes et zéros initiaux.
- [x] P2 : résumé d’édition compact et métadonnées repliables ; présentation compacte jusqu’à la tablette. Vérifier 320, 390, 768 et 1440 px, avec et sans image.
- [x] P2 : titre/sous-titre imprimés disponibles en priorité, transcription avant référence, accès directs aux sections et variantes. Tester les faces, langues, valeurs absentes et retours contextualisés.
- [x] P2 : libellés séparant première sortie connue et édition ouverte ; conserver la provenance de chaque information. Vérifier le rendu FR/EN.
- [x] P2 : masquer les sélecteurs sans alternative et les filtres d’une édition réellement vide ; conserver la récupération d’une recherche sans résultat. Tests de rendu et essais navigateur.
- [x] P2 : séparer bordure, fond et survol des contrôles dans les tokens. Vérifier recherche, selects, formulaires et erreurs.
- [x] P2 : déterminer la cause des deux initialisations React, corriger à la source puis vérifier rechargement et navigation en développement et en production. Conserver StrictMode.
- [x] P3 : une seule commande d’effacement par recherche, vérifiée dans le navigateur.
- [x] P3 : replis d’images discrets sur accueil, catalogue, édition et authentification ; conserver les images entières et la reprise sur erreur.

## Validation et publication

Tests de comportement avant correction, puis suites ciblées. Contrôles finaux : `make check`, `make assets`, `make up`, `make test-storage`, parcours navigateur, diff complet et `git diff --check`. Revue indépendante sur le SHA final ; publication de la branche et mise à jour de la PR ; attendre la CI `tests / ci`. Aucun merge.

Points de revue : ordre PostgreSQL stable avant pagination ; pas de confusion entre transcription imprimée et règles de référence ; filtres toujours accessibles lorsqu’ils expliquent un résultat vide ; ancres et retours conservés au changement de face/langue ; initialisation React unique sans masquer les erreurs.

Le moteur automatique Impeccable est indisponible dans cet environnement. Les playbooks sont appliqués directement et les contrôles sont exécutés avec les outils du projet et le navigateur.

## Résultats observés le 2 décembre 2026

- Contrastes des textes d’erreur sur les deux fonds sombres : environ 7,7:1 à 8,7:1, calculés à partir des styles effectivement rendus ; champs liés à leur erreur via `aria-describedby` et `aria-invalid`.
- Premier Chapitre à 390 px : première carte à y=758 px (audit précédent : 1610 px). Catalogue Pokémon à 768 px : recherche à y=473 px (737,5 px auparavant). Pas de débordement horizontal constaté aux formats 320, 390, 768 et 1440 px sur les pages contrôlées.
- Parcours vérifiés : catalogue → édition → Mickey Mouse → variantes/sources → retour filtré ; recherche sans résultat, effacement et saisie immédiate avec focus conservé ; ouverture des filtres secondaires ; édition vide sans filtres inutiles ; inscription FR → EN avec nom/e-mail de démonstration conservés, sans soumission.
- Texte français imprimé en tête de fiche ; détails de référence disponibles dans une section dépliable ; sources ouvertes par l’accès direct. Les observations absentes restent distinctes des données inconnues.
- Aucun avertissement ou erreur dans une console neuve après chargement, navigation et rechargement en développement. Prévisualisation anonyme utilisant exclusivement les assets de production compilés : démarrage, navigation catalogue/édition/carte et accès aux variantes vérifiés, console vide. Les prévisualisations temporaires ont été supprimées.
- `make assets` réussi ; `make up` puis `make test-storage` réussis (3 tests, 51 assertions). Régressions ciblées réussies : 7 tests PublicCards / 335 assertions, 17 tests frontend. Dernier `make check` complet et CI à confirmer dans la PR sur le SHA final.

La revue indépendante a permis de corriger aussi les facettes à valeur unique restant utiles quand certaines impressions ne sont pas renseignées, le focus pendant l’effacement d’une recherche, les sous-titres imprimés explicitement absents, la conservation des ancres, les IDs de règles dans les assemblages et les noms longs accompagnés d’une image dans la bannière d’authentification.

Limites : aucun compte créé ni action réelle sur mot de passe, 2FA, passkey ou administration ; ces parcours restent couverts par les suites applicatives et la vérification des composants communs. Les changements de face et assemblages sont couverts par les tests de rendu/navigation. Les résultats visuels décrivent les pages et formats examinés, pas une certification d’accessibilité exhaustive. Moteur Impeccable indisponible : playbooks appliqués manuellement. Aucun merge autorisé.
