# Seeder multilingue de cartes réelles — Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Charger un lot fixe de 600 impressions physiques réelles, 50 pour chacun des douze TCG, avec leurs langues, textes, variantes et vrais médias, sans écraser les retouches administratives.

**Architecture:** Extraire le moteur éprouvé de `CardDemoSeeder` et le partager avec `CardRealSeeder`. Un manifeste vérifié décrit le lot et les médias verrouillés ; une commande prépare leur cache, puis une seconde charge le graphe hors ligne par les actions et verrous existants. La constitution des douze jeux de données reste séparée de l'exécution du seeder.

**Tech Stack:** Laravel 13, PHP 8.4 dans Docker via Makefile, PostgreSQL, Garage/Flysystem, GD/AVIF, PHPUnit. Réutiliser les bibliothèques installées ; aucune dépendance nouvelle prévue.

**Spec:** `docs/superpowers/specs/2026-12-01-real-card-seeder-design.md`, validée le 1er décembre 2026.

**Méthode d'exécution conservée :** agents par étape, selon le choix antérieur du propriétaire ; revue indépendante de chaque livrable puis du diff complet.

## Global Constraints

- « 50 impressions physiques distinctes par jeu, toutes langues confondues », soit 600 ; variantes et langues font partie des 50, une carte recto-verso compte pour une.
- « 20 FR, 20 EN et 10 autres langues » comme cible ajustable ; 25/25 si seules FR/EN sont attestées. Inclure chaque langue commerciale suffisamment documentée par jeu et justifier toute lacune.
- « Les exemples `demo-` ne sont pas comptés dans les 600. » Conserver leur comportement et éviter de sélectionner leurs impressions exactes.
- « Un objet géré supprimé physiquement est recréé au prochain passage » ; les retouches et les masquages existants sont conservés.
- « Les réponses brutes, caches, dumps de bases et images téléchargées ne sont pas ajoutés à Git. » Les manifestes normalisés du seeder sont versionnés.
- Commandes applicatives PHP/Composer/Node uniquement dans Docker via Makefile ; tests exclusivement sur `gamestackr_testing`, sans modifier les garde-fous.
- Aucun appel à un site tiers dans les tests/CI. Aucune base distante, aucune nouvelle interface et aucune donnée fictive dans le lot réel.
- Branche `codex/real-card-seeder-50` ; préserver les modifications de l'utilisateur et appliquer `AGENTS.md` pour revue, PR et CI.

## Review Focus

- Une édition FR et une édition EN peuvent partager des règles sans partager le texte imprimé : test de deux impressions, une définition et deux snapshots dans la tâche 2.
- Un identifiant externe peut désigner plusieurs langues ou illustrations : test de collisions sémantiques et de clés dans les tâches 1 et 4.
- Une réponse HTTP valide peut contenir du HTML, une image changée ou un fichier tronqué : tests du cache et des téléchargements interrompus dans la tâche 3.
- Une reprise après échec de stockage ou suppression partielle doit préserver les médias administratifs et les masquages : tests transactionnels dans les tâches 2 et 5.
- Une API peut retourner des règles corrigées avec le scan d'un ancien tirage : contrôles de provenance et régression sur un exemple réellement vérifié dans la tâche 4.

## Fichiers et responsabilités

- `database/seeders/Cards/RealCardManifest.php` : chargement du lot, validation du contrat, des identités, des quotas et des liens de médias.
- `database/seeders/Cards/CardSeedData.php` : résolution des codes de langues dans les sources et snapshots, sans accès réseau.
- `database/seeders/Cards/CardSeedWriter.php` : moteur de graphe partagé issu du seeder de démonstration, précontrôle et transaction.
- `database/seeders/Cards/RealCardMedia.php` : cache privé, téléchargement borné, vérification des empreintes et création des attributs d'image.
- `database/seeders/CardDemoSeeder.php` : adaptateur des 23 exemples existants ; `database/seeders/CardRealSeeder.php` : garde-fou, précontrôle du cache et chargement réel.
- `app/Console/Commands/PrepareCardsReal.php` et `SeedCardsReal.php` : commandes et compte rendu, sans sélection réseau de cartes.
- `database/seeders/data/cards-real.php` : index du lot ; `data/cards-real/<game-slug>.php`, `media.php`, `coverage.php` et `README.md` : données par jeu, médias, couverture et provenance.
- `database/seeders/data/tcg/*.php`, `tcg.php`, `tcg-sources.php` : seuls les parents et langues supplémentaires nécessaires et prouvés.
- `tests/Unit/RealCardManifestTest.php`, `tests/Feature/Cards/CardSeedWriterTest.php`, `RealCardMediaTest.php`, `CardRealSeederTest.php` : contrat, graphe, média et parcours complet.
- `Makefile`, `README.md`, `docs/superpowers/real-card-seeder-verification.md` : exécution et preuves finales.

## Contrat commun aux tâches

`RealCardManifest::load(): array` renvoie un objet PHP avec `version` (1),
`captured_on`, `batches`, `media` et `coverage`. Les tableaux retournés sont
documentés par des types PHPStan nommés dans cette classe et importés ailleurs.
`validate(array $manifest, array $expectedPerGame): void` lève une
`ValidationException`. En production, `expectedPerGame` contient exactement
les douze slugs du catalogue à 50 chacun ; les petits lots de tests passent
leurs comptes explicitement, sans option CLI ni garde-fou désactivé.

Les `batches` reprennent le contrat nommé dans `CardDemoSeeder.php` :
`parent = [gameSlug, catalogKey, expansionKey, editionLanguage]`, `definitions`,
`printings`, `families` et assemblages éventuels. Les extensions suivantes
sont rétrocompatibles avec les exemples existants :

- Une définition peut préciser `reference_language`, ses traductions FR/EN,
  `reference_flavor_text` par partie et les textes complets des capacités.
  La langue de référence ne se déduit pas de chaque édition quand une même
  définition apparaît dans plusieurs lots. Une définition réutilisée doit
  garder une identité et un contenu cohérents dans tout le manifeste.
- Une impression ajoute `source_identity`, `images` (face → clé de média),
  et des `references` secondaires du modèle `CardReference`. Le numéro primaire
  reste dans les champs existants `number`, `namespace`, `denominator`.
  `source_identity` est une identité **d'impression physique**, détaillée et
  vérifiée : fournisseur, identifiant, langue et distinctions non encodées par
  l'identifiant (tirage/illustration/finition). Elle est aussi conservée via les
  références adaptées ; ce n'est pas simplement l'identifiant de la carte.
- Chaque observation réelle peut préciser `snapshot`, conforme à
  `CardStructuredData::PrintedSnapshot`, mais avec `language_code` à la place
  de `language_id` dans les textes. Les anciennes observations compactes de
  démonstration restent prises en charge. Un snapshot réel complet est exigé
  pour les informations imprimées pertinentes de la carte sélectionnée.
- Les sources peuvent porter `scope.language_code`, résolu en `language_id`
  puis retiré avant validation applicative. Conserver une langue explicite ;
  n'appliquer la langue du propriétaire que lorsque la source l'omet.
- `media[assetKey]` contient `url`, `sha256`, `bytes`, `mime`, `width`, `height`,
  `kind`, `role`, `credit`, `alt_text`, `sources`. La clé est sûre pour un nom de
  fichier local. Chaque image respecte les limites existantes : 5 Mio maximum
  et 4096 pixels maximum par dimension. Ne pas modifier ces limites pour le lot.
- `coverage[gameSlug][languageCode]` contient `status` (`included`,
  `unattested`, `insufficient`), `count`, `reason`, `sources`. Les exclusions
  documentées ont un compte nul ; les inclusions correspondent au manifeste.
  Il faut également lister les langues suffisamment documentées hors des
  16 codes initiaux, plutôt que les ignorer pour satisfaire le quota.

Toutes les clés métier sont sans préfixe dans le manifeste. Le writer ajoute
uniformément `demo-` ou `real-`. Il ne traduit pas un numéro, une valeur symbolique
ou un nom pour produire une identité. Pas d'ID de base locale dans les fichiers.

### Task 1: Contrat du lot et résolution des observations

**Files:** créer `RealCardManifest.php`, `CardSeedData.php`, `RealCardManifestTest.php` et les petits fixtures de tests sous `tests/Fixtures/Cards/real-seed/`.

**Interfaces:**

- Consumes: profils de `config/card-profiles.php`, types de `CardStructuredData`, formats du paragraphe précédent.
- Produces: `RealCardManifest::load(): array`, `validate(array $manifest, array $expectedPerGame): void`, `CardSeedData::sources(array $sources, array $languageIds, string $fallback): array`, `CardSeedData::snapshot(array $snapshot, array $languageIds): array`.

- [ ] Écrire `test_rejects_duplicate_physical_identity_even_when_keys_differ`, `test_rejects_missing_face_asset_and_incomplete_coverage` et `test_preserves_zero_unicode_and_printed_language`. Assertions : collision refusée ; mauvaise somme de couverture refusée ; valeur `0` conservée ; code japonais résolu vers l'ID japonais et non FR ; code inconnu rejeté.
- [ ] Ajouter `test_language_code_matching_preserves_script_distinctions` : comparaison cohérente de la casse des codes, mais `zh-Hans` et `zh-Hant` demeurent deux langues et deux identités d'impression distinctes.
- [ ] Exécuter `make test ARGS='--filter=RealCardManifestTest'` et constater l'échec attendu avant implémentation.
- [ ] Implémenter les quatre interfaces ; utiliser des erreurs localisées aux chemins du manifeste. Valider aussi les deux phases « données connues » et « observation absente », les coûts structurés et les empreintes des médias. Les petits fixtures sont explicitement synthétiques et ne font jamais partie des données du seeder réel.
- [ ] Relancer le test ; résultat attendu : tous les cas réussis, aucune connexion à une source distante.
- [ ] Relecture de conformité et de qualité par un agent distinct, corrections puis commit du contrat et de ses tests.

### Task 2: Moteur partagé avec conservation des retouches

**Files:** créer `CardSeedWriter.php`, modifier `CardDemoSeeder.php`, créer `CardSeedWriterTest.php` ; conserver les assertions de `CardDemoSeederTest.php`.

**Interfaces:**

- Consumes: `CardSeedData`, lots validés, `SaveCatalogRecord`, `CardCopyData::lock`, `CatalogImages`.
- Produces: `CardSeedWriter::seed(array $batches, string $prefix, Closure $imageResolver): array`. Le resolver reçoit `(?string $assetKey, string $languageCode)` et renvoie uniquement les attributs médias (`UploadedFile`, kind, role, sources, crédits, alt), jamais les propriétaires. Le rapport par jeu/langue fournit `resolved`, `created`, `reused`, `preserved` ; `created + reused = resolved`, `preserved` est un sous-ensemble des réutilisés présentant une retouche conservée.

- [ ] Écrire des tests d'un même référent mécanique partagé entre deux impressions FR/EN, avec textes imprimés distincts et provenance explicite ; vérifier une définition, deux impressions, deux langues, deux snapshots et aucun écrasement du premier.
- [ ] Ajouter les régressions : retouche d'un effet et d'une image conservée ; impression masquée toujours masquée ; objet supprimé recréé ; partie recto-verso manquante réparée ; conflit tardif détecté avant tout événement `creating` ; rapport créé/réutilisé/préservé exact.
- [ ] Exécuter `make test ARGS='--filter=CardSeedWriterTest'` et relever l'échec attendu de l'interface absente.
- [ ] Extraire le moteur existant et ses verrous/précontrôles dans `CardSeedWriter`. Remplacer les constantes `demo-` par le préfixe validé, étendre les données sans modifier le modèle. Précharger et verrouiller toutes les langues requises par les éditions, sources, définitions et traductions, pas seulement FR/EN. Garder les références et visibilités retouchées conformément au contrat.
- [ ] Brancher `CardDemoSeeder` sur ce moteur avec le même manifeste, ses garde-fous existants et le resolver du placeholder actuel. Ne changer ni les 23 clés, ni le contenu des exemples, ni leurs assemblages.
- [ ] Exécuter `make test ARGS='--filter=CardDemoSeederTest|CardSeedWriterTest'` ; attendu : régressions existantes et nouvelles réussies, 23 exemples identiques.
- [ ] Revue indépendante de ce refactoring, correction puis commit.

### Task 3: Préparation des médias et commande hors ligne

**Files:** créer `RealCardMedia.php`, `CardRealSeeder.php`, `PrepareCardsReal.php`, `SeedCardsReal.php`, `RealCardMediaTest.php` et les premiers tests ciblés de `CardRealSeederTest.php` ; modifier `Makefile`.

**Interfaces:**

- Consumes: `RealCardManifest::load/validate`, `CardSeedWriter::seed` et `CardSeedData::sources`.
- Produces: `RealCardMedia::prepare(array $media): array` (téléchargés/réutilisés), `verify(array $media): void`, `image(string $assetKey, string $languageCode): array` compatible avec le resolver. `CardRealSeeder::run(): void` et `report(): array`. Commandes `cards:prepare-real`, `cards:seed-real`, exposées par `make prepare-cards-real` et `make seed-cards-real`.

- [ ] Écrire les tests avec `Http::fake` et `Http::preventStrayRequests` : cache valable réutilisé sans requête ; hash erroné, HTML, taille/dimensions dépassées et réponse interrompue refusés ; fichier temporaire retiré ; aucun fichier valable existant écrasé par une réponse défectueuse. Un second passage ne retélécharge que ce qui manque.
- [ ] Ajouter les tests du seeder : refus en production, contrôle de tous les médias avant une écriture, absence de réseau pendant `seed`, échec explicite donnant `make prepare-cards-real` lorsque le cache manque.
- [ ] Exécuter les filtres `RealCardMediaTest|CardRealSeederTest` et relever les échecs attendus avant implémentation.
- [ ] Implémenter un cache sous `storage/app/private/cards-real/`, déjà couvert par les règles d'exclusion à vérifier. Télécharger vers un fichier temporaire, avec limites de temps et de taille effectives, vérifier contenu/empreinte/dimensions avant renommage atomique. Conserver les téléchargements terminés lors d'un échec ultérieur ; aucune écriture applicative ni Garage dans `prepare`.
- [ ] Implémenter les commandes sur le modèle de `SeedCardsDemo`. `seed` vérifie le lot et le cache complet, puis le writer charge en transaction. Le resolver passe les vrais médias et leur provenance à l'action de sauvegarde existante. Ne pas ajouter de drapeau permettant de contourner le nombre, les empreintes ou l'environnement.
- [ ] Relancer les tests ciblés ; attendu : succès sans réseau tiers, échecs lisibles, reprise déterministe.
- [ ] Revue indépendante, correction puis commit.

### Task 4: Constitution et vérification des 600 impressions

**Files:** créer `data/cards-real.php`, les douze fichiers `<game-slug>.php`, `media.php`, `coverage.php`, `README.md` ; adapter uniquement les parents requis dans `data/tcg/`, `tcg.php`, `tcg-sources.php`. Étendre `RealCardManifestTest.php` et `CardRealSeederTest.php` ; adapter les assertions du catalogue uniquement aux ajouts prouvés.

**Interfaces:**

- Consumes: contrat du manifeste de la tâche 1 et méthodes de la tâche 3.
- Produces: lot version 1 complet, registre des 600 identités physiques, matrice des langues et médias verrouillés, parents existants ou sourcés dans `make seed`.

- [ ] Écrire `test_real_manifest_has_fifty_physical_printings_for_each_catalogue_game` : ensemble exact des douze slugs, 50 chacun, total 600, zéro clé `demo-`, source et scan de chaque face, identités sans collision, couverture linguistique cohérente. L'exécuter et constater que le lot absent échoue.
- [ ] Constituer pour chaque jeu la matrice des langues physiques à partir des sources de la conception ; vérifier les possibilités d'extraction et conditions des fournisseurs. Documenter les sources communautaires comme telles et les insuffisances avec leur preuve, avant la sélection définitive.
- [ ] Collecter les données et les vrais médias dans le cache ignoré. Sélectionner des impressions complètes, répartir les quotas, relever les identifiants de tirage/variante, les langues, tous les textes utiles et les crédits. Ne pas remplir un champ par inférence non signalée. Choisir d'autres cartes en cas de texte illisible.
- [ ] Normaliser les douze lots, références mécaniques partagées lorsqu'elles sont établies, observations imprimées et types propres aux jeux. Conserver l'information originale des symboles et errata. Enregistrer les médias d'origine admissibles avec URL et empreinte ; aucune donnée brute ni image dans l'index Git.
- [ ] Ajouter les éditions ou catalogues parents strictement nécessaires avec les sources correspondantes. Vérifier leurs langues physiques ; aucune date de sortie approximative transformée en jour précis. Le seeder de cartes ne crée pas implicitement ces parents.
- [ ] Ajouter un petit ensemble de tests de vérité indépendants de l'extraction : assertions littérales vérifiées sur les sources pour au moins une carte par TCG, un coût nul, une écriture non latine, un numéro avec suffixe, une variante mécanique et une cosmétique, un recto-verso et une distinction texte imprimé/règle actuelle attestée. Ces tests vérifient les données, pas seulement leur compte.
- [ ] Vérifier toutes les entrées par contrôles de cohérence et de provenance ; regarder chaque cas ambigu ou transcrit manuellement. Établir le bilan de couverture. Si un jeu ne peut pas atteindre 50 fiches complètes, signaler le blocage concret ; ne pas valider le lot partiel.
- [ ] Exécuter `make test ARGS='--filter=RealCardManifestTest|CardRealSeederTest|TcgCatalogSeederTest'` ; attendu : 600 entrées et parents cohérents, 50 par jeu. Les médias du test sont des fixtures simulées, distinctes du cache réel ; aucun téléchargement en CI.
- [ ] Revue indépendante des douze lots, preuves de langues et rattachements, correction puis commit. La revue ne se limite pas à lire les comptes générés par l'importeur.

### Task 5: Chargement, parcours complet et livraison

**Files:** compléter `CardRealSeederTest.php`, `README.md` et `docs/superpowers/real-card-seeder-verification.md` ; corriger les fichiers concernés par les constats réels.

**Interfaces:**

- Consumes: lot final, trois commandes de préparation des parents/médias/cartes, rapport du writer et URLs publiques existantes.
- Produces: commande rejouable, 600 impressions réelles chargées localement, documentation, preuves de tests/navigateur et revue complète.

- [ ] Écrire puis exécuter les tests intégrés : catalogue réel + lot de 600 ; deuxième passage sans nouveaux IDs/médias ; retouches conservées et statistiques exactes ; coexistence avec les 23 démos ; suppression physique recréée ; masquage conservé ; échec du stockage annulant les lignes et nettoyant seulement ses nouveaux objets. Vérifier l'échec attendu de toute régression manquante avant correction.
- [ ] Vérifier `git status`, démarrer via `make up` si nécessaire, vérifier les parents locaux puis préparer et charger le lot. Ne lancer `make seed` sur la base locale que si ses parents requis manquent et après examen de ses effets sur les fiches existantes ; sinon réutiliser les parents actuels ou ajouter uniquement ceux requis par l'action existante. Aucun reset de base ou de volumes.
- [ ] Exécuter `make prepare-cards-real`, puis `make seed-cards-real` deux fois ; relever les rapports et les comptes de 50 par jeu géré, sans confondre avec le total de cartes de l'application.
- [ ] Vérifier dans le navigateur une fiche de chaque TCG, plusieurs éditions linguistiques, caractères non latins, deux variantes d'une même carte et une carte recto-verso. Contrôler texte, rareté, numérotation, image/zoom et navigation vers l'édition. Utiliser une session administrateur seulement si le parcours exige une modification ; préserver les retouches de l'utilisateur.
- [ ] Exécuter `make check`, puis `make up` et `make test-storage`. Ajouter `make assets` si le frontend, ses dépendances ou son build ont été modifiés. Consigner sorties et limites réelles ; aucun test sur la base applicative.
- [ ] Examiner le diff complet par rapport à `origin/main`, y compris tout fichier non suivi ; exécuter `git diff --check` et vérifier précisément l'index. Documenter les langues non couvertes et la dépendance au cache pour un futur chargement hors ligne.
- [ ] Faire relire le changement complet par un agent indépendant, corriger les défauts importants puis revérifier les contrôles applicables. Commit final, publication/PR, suivi de la CI et intégration selon `AGENTS.md` et les instructions de la conversation.

## Auto-revue du plan

- Chaque section de la conception est couverte par une tâche : données/langues et sources (4), modèle/reprise (1–2), exécution/médias (3), validation locale et intégration (5).
- Les interfaces ci-dessus ont des consommateurs identifiés ; les quotas du lot ne sont pas imposés aux 23 démonstrations ni aux petits fixtures.
- Les cinq risques de Review Focus ont leurs tests ou contrôles de données affectés aux tâches indiquées.
- Aucun importeur généraliste, nouvelle interface ou migration de collection n'est inclus ; le plan reste centré sur les 600 impressions et leur chargement.
