# Multi-TCG Card Catalogue and Variants Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Ajouter la saisie administrative et la consultation des cartes des douze TCG, avec variantes attestées, règles, images et exemples, dans le design system actuel.

**Architecture:** Séparer références de jeu, impressions physiques et rattachements au catalogue. Des profils versionnés valident les caractéristiques propres à chaque jeu ; les identités, langues, surfaces, variantes et compositions sont relationnelles. Les écritures passent par le pipeline catalogue existant, les lectures par une projection publique qui applique la visibilité avant toute sérialisation.

**Tech Stack:** Laravel 13, Filament 5, PostgreSQL 18, React 19, TypeScript, Inertia 3, Tailwind 4 et Garage ; dépendances existantes, commandes via Docker/Makefile.

**Spec:** `docs/superpowers/specs/2026-11-30-card-catalogue-and-variants-design.md`, validée le 30 novembre 2026 avec la contrainte explicite de respecter le design system. Lire aussi les deux recherches liées dans cette conception.

## Global Constraints

- Branche `codex/card-catalogue-and-variants`, réutiliser ce checkout ; **aucune fusion** avant les essais et ajustements demandés par l'utilisateur.
- Saisie dans l'administration avec cartes d'exemple ; aucun import massif, prix, stock, collection personnelle ou moteur de règles.
- Douze TCG actuels et profil générique ; ne pas créer un treizième jeu pour les fixtures.
- Tests exclusivement dans `gamestackr_testing`, sans désactiver les garde-fous de `tests/TestCase.php` ni supprimer les volumes Docker.
- Migrations additives ; conserver comptes, catalogue, médias et modifications manuelles. Ne pas réécrire les migrations historiques.
- Pagination de **36**, une vignette par impression physique, compteur « versions cataloguées » ; aucun numéro imprimé utilisé comme identifiant unique.
- FR/EN change l'interface, jamais la version imprimée ; traductions par patch, fallback indiqué, transcription sans traduction automatique.
- Réutiliser `PublicLayout`, `Breadcrumbs`, `BrandLogo`, `EmptyState`, `FilterSelect`, `SegmentedPicker` et les primitives `components/ui/`. Conserver les conventions Filament pour l'administration.
- Employer les tokens de `resources/css/app.css`, Instrument Sans / Big Shoulders Display, les espacements et rayons existants, les icônes Lucide. Aucune nouvelle palette d'interface par jeu, police ou bibliothèque de composants. Respecter les thèmes définis sans ajouter de sélecteur d'apparence.
- La maquette est une référence de disposition/interactions. Ses données et dessins sont fictifs ; ne pas copier son HTML/CSS comme une seconde implémentation du design system.
- Images via le pipeline AVIF actuel, sans téléchargement serveur d'URL saisie. Les URLs Garage déjà connues restent publiques après masquage.
- Ne versionner ni `.env`, données locales, dépendances, secrets, exports générés ignorés ou fichiers temporaires de la maquette.

## Review Focus

1. Un enfant édité après publication peut invalider la fiche ou son groupe : l'écriture doit être rejetée sans laisser une fiche publique incohérente (tâche 3).
2. Une impression rattachée à deux éditions dont une masquée ne doit révéler ni le nom, ni les événements de cette dernière ; les compteurs restent distincts (tâche 7).
3. Une URL avec côté/état/partie d'une autre impression, ou un état devenu absent, ne doit jamais mélanger image et règles : sélection sûre et URL localisée cohérente (tâches 7–8).
4. Deux administrateurs modifiant des langues différentes doivent conserver leurs textes ; deux versions du même bloc structuré doivent produire un conflit explicite (tâche 3).
5. Un texte japonais très long, un coût symbolique, zéro, une image absente ou une traduction manquante doivent rester lisibles sur mobile, sans faux zéro ni chaîne vide ambiguë (tâches 2 et 8).

---

## Carte des fichiers et contrats communs

Les nouvelles classes de modèles sont dans `app/Models/`, conformément au catalogue. Les classes concrètes listées ci-dessous héritent de `CatalogRecord` via `CardRecord`, base commune aux seuls nouveaux objets. `CardRecord` ne crée pas un second chemin de persistance. `CatalogRules` délègue explicitement ces classes à `CardRecordRules`, avec un registre fermé ; aucun modèle ne tombe dans l'unicité générique vide.

| Frontière                 | Fichiers nouveaux principaux                                                                                                                                                                                                                              | Responsabilité                                                  |
| ------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------- |
| Références                | `app/Models/CardRecord.php`, `Card.php`, `CardPart.php`, `CardAbility.php`, `CardRelation.php`                                                                                                                                                            | Identité, règles et liens de famille, sans données de tirage    |
| Profils                   | `app/Support/Cards/CardProfile.php`, `CardProfileRegistry.php`, `CardProfileRules.php`, `CardStructuredData.php`, `CardSourceRules.php`, `config/card-profiles.php`                                                                                       | Schémas fermés, types et libellés ; pas de dépendance Filament  |
| Impressions               | `app/Models/CardVariantGroup.php`, `CardPrinting.php`, `CardPrintingLanguage.php`, `CardPrintingSide.php`, `CardPrintingState.php`, `CardPrintingPart.php`, `CardReference.php`, `CardTraitTerm.php`, `CardPrintingTrait.php`, `CardPrintingRelation.php` | Support physique, contenu imprimé et variantes attestées        |
| Catalogue et compositions | `app/Models/CardCatalogEntry.php`, `CardDistribution.php`, `CardAssembly.php`, `CardAssemblyMember.php`                                                                                                                                                   | Éditions/distributions et compositions explicites               |
| Validation                | `app/Support/Cards/CardRecordRules.php`, `CardPublicationRules.php`, `CardWriteLocks.php`, `CardTraitDimensions.php`, `CardAssemblyProfiles.php`                                                                                                          | Même validation pour action, Eloquent, Livewire et seed         |
| Actions                   | `app/Actions/Cards/CreateSimpleCard.php`, `CopyCardVariant.php`, `CopyMechanicalVariant.php`, `CopyPrintedSnapshot.php`, `DeleteCardGraph.php`                                                                                                            | Opérations transactionnelles de domaine                         |
| Médias                    | `app/Models/CardImage.php` + extensions des trois classes catalogue existantes                                                                                                                                                                            | Stockage AVIF, références et nettoyage transactionnel           |
| Administration            | `app/Filament/Resources/Cards/`, `CardPrintings/`, `CardAssemblies/`, `app/Filament/Support/Cards/`                                                                                                                                                       | Formulaires guidés, composants avancés et actions partagées     |
| Lecture                   | `app/Support/Cards/CardVisibility.php`, `PublicCards.php`, `PublicCardPresentation.php`, `CardViewSelection.php`                                                                                                                                          | Filtrage SQL, sélection cohérente, DTO sans modèles bruts       |
| React                     | `resources/js/types/cards.ts`, `resources/js/pages/games/card.tsx`, `resources/js/components/cards/`                                                                                                                                                      | Rendu profilé, galerie, variantes, assemblages, liste d'édition |
| Exemples                  | `app/Console/Commands/SeedCardsDemo.php`, `database/seeders/CardDemoSeeder.php`, `database/seeders/data/cards-demo.php`                                                                                                                                   | Peuplement explicite, autonome et préservant les retouches      |

### Identité et schéma

Trois migrations ordonnées : `2026_11_30_000100_add_card_profiles_and_definitions.php`, `2026_11_30_000200_create_card_printings.php`, `2026_11_30_000300_create_card_images.php`. Le contenu exact des entités reste celui de la section 4 de la conception ; ces décisions en fixent l'intégration :

- Tables snake_case pluriel, `id` bigint, timestamps ; champs partagés `name`, `display_name` traduisible, `sort_order`, `is_visible` quand applicables. `Card.reference_language_id` porte la langue du nom de référence ; `CardPrinting.language_mode` vaut `known|textless|unknown`. `game_id` dérivé non éditable sur tous les nouveaux objets. Les clés stables utilisent la grammaire actuelle des clés catalogue. `key` unique dans le jeu pour les racines ; dans leur parent pour parties, capacités, états et placements. Parents identitaires immuables ; `CardPrinting.variant_group_id` est modifiable sous validation.
- Ajouter `games.card_profile_key` nullable : `null` résout vers `generic` ; la migration attribue une fois les douze slugs connus au profil homonyme. `pokemon` est inclus. Le seeder attribue uniquement si la valeur est nulle ; changer le slug ne change jamais le profil. Aucun changement de profil une fois des références créées dans le jeu, même masquées.
- Backfiller `expansions.game_id` depuis `catalogs`, puis `expansion_editions.game_id`. Ajouter les couples uniques nécessaires et FK `(catalog_id,game_id)`, `(expansion_id,game_id)`. Les écritures existantes dérivent ces colonnes avant validation, sans changement des clés ou manifestes.
- Pour chaque lien, FK composée avec `game_id`. Pour les liens de surface, transporter aussi les identifiants du propriétaire : état→côté/impression ; placement→état/côté/impression ; référence optionnelle→placement/impression ; trait local→côté/impression ; média→état/côté/impression. Les colonnes redondantes sont dérivées, pas des entrées utilisateur libres.
- `CardDistribution` dérive `edition_id` de son rattachement. Si `release_id` existe, FK `(release_id,edition_id)` vers `expansion_releases(id,edition_id)` ; ses champs marché/canal/date/période propres restent nuls.
- `CardAssemblyMember` porte le résultat dérivé pour contraindre le placement à une partie du résultat : FK de placement avec impression/partie, puis partie avec carte de résultat. Panorama : placement et résultat facultatifs ; fonctionnel : obligatoires. Complétude des emplacements validée à publication.
- Contraintes PostgreSQL : côté unique `(printing_id,side)`, un défaut par côté (index partiel), état unique `(side_id,key)`, une langue principale par impression, une référence principale par impression, rattachement unique `(printing_id,edition_id)`, slot unique `(assembly_id,slot)`, image avec exactement un propriétaire impression/assemblage. Les brouillons peuvent manquer d'un défaut ; une fiche publiée ne le peut pas.
- `CardTraitTerm.dimension` vient d'un registre de code. L'association porte la dimension dérivée avec FK vers le terme. Index uniques par portée pour les dimensions simples et sur `(printing_id,side_id,term_id)` avec traitement explicite de NULL ; les dimensions multiples admettent plusieurs termes, jamais deux fois le même.
- Suppressions restrictives, aucune cascade SQL qui contourne un observer. Les racines supprimables utilisent `DeleteCardGraph` ; une définition placée, un terme utilisé, un membre requis ou une édition rattachée restent protégés.
- Index de lecture : groupes/jeu, visibilité des racines, éditions/rattachements, langues/impression, termes/impression, placements/parties, membres/assemblage ; `EXISTS` plutôt que jointures multipliant les résultats. Ne pas ajouter de moteur de recherche ou d'index exotique en V1.

### Structures spécialisées

Les types PHP sont documentés par aliases PHPStan dans `CardStructuredData.php`, importés par les consommateurs ; les types publics correspondants vivent dans `resources/js/types/cards.ts`.

- `Source`: `{url, organization, kind: publisher|observation, accessed_on, scope?}` ; scope fermé `{field?, language_id?, market_id?, period?}`. URLs HTTP(S), aucune requête réseau. Max 30 sources/objet, URL 2048 caractères, notes 10000.
- `CostComponent`: `{kind: resource|action|condition, symbol: string, quantity: string|null, condition: string|null}`. Max 30 composants ; symboles traités comme texte, jamais HTML ni expressions exécutées.
- `ProfileField`: `{key, kind: text|symbol|integer|decimal|boolean|terms|cost|measures|properties, label_key}` ; `measures` est une liste `{type,value}`, `properties` une liste `{label,value,unit?}` réservée au générique. Max 100 éléments par liste, valeurs symboliques ≤64 caractères, texte court ≤255. `null` signifie inconnu, `0`/`"0"` reste connu. Un champ absent n'est pas complété par zéro. `decimal` conserve une chaîne décimale validée, notamment pour une valeur de mana fractionnaire ; aucune conversion flottante silencieuse.
- `CardPart.characteristics` est un objet versionné par `profile_version` (version 1 initiale), clés limitées au profil. Texte d'ambiance et capacités sont stockés séparément. Coûts et propriétés ne sont pas des JSON arbitraires.
- `PrintedObservation<T>` est `{status: known, value: T}` ou `{status: absent|unknown}`. `printed_snapshot` contient exclusivement `{version:1, fields, blocks}` : fields autorisés `name`, `subtitle`, `types`, `flavor_text` et clés du profil ; blocks est une observation de liste ordonnée de blocs `{kind,title,text,cost,value}`. Les textes connus sont une liste `{language_id:int|null,text:string}` afin de conserver plusieurs langues sur le même support ; chaque langue non nulle est déclarée sur l'impression. Langue nulle autorisée seulement en mode `unknown`. Ne jamais substituer les règles actuelles à une observation inconnue/absente.
- `lock_version` entier sur les données structurées éditables (`CardPart`, `CardAbility`, `CardPrintingPart`). Les modifications de JSON/blocs existants doivent présenter la version lue ; un objet Eloquent fournit son original, les formulaires transportent un champ version. Les patches de traduction seuls fusionnent sans écraser une autre langue.
- Limites de saisie : 20 parties/référence, 100 capacités/partie, 20 états/côté, 40 placements/état, 50 images/propriétaire, 100 membres/assemblage ; pas de limite arbitraire au nombre d'impressions d'une extension. Les dépassements produisent une erreur de champ localisée.

## Task 1: Références, profils de jeu et compatibilité du catalogue existant

**Files:** créer la migration `000100`, les cinq modèles de référence de la carte des fichiers, les classes de profils/sources, `CardRecordRules.php`, `config/card-profiles.php`, `tests/Concerns/BuildsCards.php`, `tests/Feature/Cards/CardDefinitionsTest.php`, `CardUpgradeTest.php`. Modifier `app/Models/Game.php`, `Expansion.php`, `ExpansionEdition.php`, `app/Actions/Games/SaveGame.php`, `app/Support/Catalog/CatalogRules.php`, `database/seeders/TcgCatalogSeeder.php`, `app/Support/Localization/ContentLanguageUsage.php`, `lang/fr/validation.php`, `lang/en/validation.php`.

**Interfaces:** `CardProfileRegistry::get(string $key): CardProfile`, `forGame(Game $game): CardProfile` ; `CardProfileRules::validatePart(CardPart $part): void`, `validateAbility(CardAbility $ability): void` ; `CardRecordRules::supports(CatalogRecord $record): bool`, `validate(CardRecord $record): void`, `rejectDuplicate(CardRecord $record): never`. La validation de sources expose `CardSourceRules::validate(array $sources): void`. Les modèles continuent d'utiliser `SaveCatalogRecord::handle(CatalogRecord $record, array $data): CatalogRecord`.

- [ ] Écrire les tests de définitions : `test_two_cards_and_parts_can_be_saved_without_default_uniqueness_collision`, `test_keys_and_game_parents_are_immutable`, `test_game_profile_survives_slug_changes_and_seed`, `test_definition_relations_are_same_game_and_non_transitive`. Assertions : deux racines distinctes acceptées ; même clé autorisée dans un autre jeu ; champ `game_id`/`key` modifié refusé ; relation de famille n'ajoute aucune troisième équivalence. Vérifier aussi l'interdiction de changer un profil utilisé.
- [ ] Écrire `test_additive_upgrade_preserves_catalog_and_backfills_game_ids` : dans la base de tests gardée, installer les migrations historiques, créer compte/catalogue/édition et chemin de média, appliquer uniquement les nouvelles migrations, puis comparer IDs, valeurs et chemin avant/après. Vérifier les FK par une écriture SQL croisant deux jeux. Garder une isolation dédiée à ce test, sans rollback manuel d'une base applicative. L'installation neuve est couverte par les autres tests `RefreshDatabase`.
      Assertions minimales de `test_game_profile_survives_slug_changes_and_seed`, après renommage du slug puis réexécution du seed :

```php
$this->assertSame('pokemon', $game->fresh()->card_profile_key);
$this->assertSame($originalCardId, $card->fresh()->id);
$this->assertSame($game->id, $edition->fresh()->game_id);
```

- [ ] Lancer `make test ARGS='--filter="CardDefinitionsTest|CardUpgradeTest"'` ; attendre un échec lié aux modèles/colonnes absents, pas à Docker ou aux accès DB.
- [ ] Implémenter la migration additive et les modèles. Déléguer dans `CatalogRules::validate` et `rejectDuplicate` avant le registre historique, rejeter les classes non enregistrées. Initialiser les racines de cartes masquées, dériver les parents, brancher les traductions. Implémenter `BuildsCards::cardDefinition(string $profile = 'pokemon', ?Game $game = null): Card` et `cardPart(Card $card, string $key = 'main', array $characteristics = []): CardPart` en réutilisant `BuildsCatalog` ; aucune insertion brute dans ces helpers.
- [ ] Remplir les profils avec les champs de la section 5 de la conception et des clés stables anglaises. Valeurs attendues notamment `hp`, `retreat`, `power`, `toughness`, `defense`, `lore`, `inkable`, `pitch`, `reserve_cost`, `forest`, `mountain`, `water`, `ram`. Séparer les familles de blocs `attack`/`ability`, `effect`/`pendulum`, `effect`/`trigger`, `main`/`upgrade`/`ambush`. Conserver type/catégorie, coûts et attributs propres aux douze jeux, pas seulement les champs de ces exemples.
- [ ] Relancer les deux tests et `make test ARGS='--filter="CatalogDomainTest|TcgCatalogSeederTest|GameTest"'` ; tous verts. Contrôler le diff de migration, puis commit ciblé des fichiers de la tâche : `feat: add card definitions and game profiles`.

## Task 2: Impressions, transcriptions, traits et rattachements

**Files:** créer la migration `000200`, les quatorze modèles de la carte des fichiers entre `CardVariantGroup` et `CardAssemblyMember`, `CardTraitDimensions.php`, `CardAssemblyProfiles.php`, `tests/Feature/Cards/CardPrintingsTest.php`, `CardProfilesTest.php`, `CardOwnershipTest.php`. Étendre `CardRecordRules.php`, `CardProfileRules.php`, `BuildsCards.php` et les registres de langues.

**Interfaces:** `CardProfileRules::validateSnapshot(CardPrintingPart $placement): void` ; `CardTraitDimensions::all(): array<string,array{multiple:bool}>` ; `CardAssemblyProfiles::slots(string $profile, array $customSlots = []): array`. Modèles avec relations nommées `Card::parts`, `CardPart::abilities`, `CardPrinting::sides/languages/references/traits/catalogEntries/variantGroup`, `CardPrintingSide::states`, `CardPrintingState::placements`, `CardPrintingPart::part`, `CardAssembly::members/resultCard`. Fixture `BuildsCards::printing(Card $card, ExpansionEdition $edition, string $key = 'standard'): CardPrinting` crée une partie si absente, groupe, recto, état standard, placement, langue et rattachement ; reste masquée.

- [ ] Écrire `test_same_edition_language_number_accepts_distinct_printings` avec deux numéros `OP09-078` et raretés `R`/`SP` : deux impressions et deux rattachements, jamais de fusion. Ajouter `test_edition_language_does_not_force_printed_language`, `test_multiple_parts_and_two_identities_can_share_a_front`, `test_back_and_printed_states_do_not_duplicate_game_identity`, `test_multiple_stamps_and_side_rarity_override`, `test_release_distribution_inherits_its_edition`.
- [ ] Dans `CardOwnershipTest`, vérifier par SQL direct autant que par `SaveCatalogRecord` : côté d'une autre impression du même jeu, placement étranger pour une référence, langue principale en double, second état par défaut, termes d'un autre jeu, release d'une autre édition et membre fonctionnel d'un autre résultat. Chaque écriture invalide échoue ; les données initiales restent intactes. Tester NULL dans les portées uniques, pas seulement les IDs renseignés.
- [ ] Dans `CardProfilesTest`, fournir un cas valide et une clé inconnue par chacun des 13 profils. `test_symbolic_and_unknown_values_remain_distinct` vérifie `power => '*'`, coût `X`, dégâts `120+`, ATK `?`, lore `0` et défense `null` sans conversion indue. `test_printed_snapshot_is_independent_from_current_rules` modifie les règles après transcription, puis vérifie texte imprimé inchangé et distinction `absent`/`unknown`. Tester plusieurs langues imprimées, valeurs trop longues, listes dépassant la limite et clés imbriquées inconnues.
      Assertions de `test_same_edition_language_number_accepts_distinct_printings`, après création des deux références `OP09-078` :

```php
$this->assertSame(2, CardReference::where('value', 'OP09-078')->count());
$this->assertSame(2, CardCatalogEntry::where('edition_id', $edition->id)->count());
$this->assertNotSame($regular->id, $special->id);
$this->assertSame('OP09-078', $regular->references()->sole()->value);
```

- [ ] Lancer `make test ARGS='--filter="CardPrintingsTest|CardProfilesTest|CardOwnershipTest"'` ; échec attendu sur classes/contraintes absentes.
- [ ] Implémenter les relations et contraintes décrites plus haut. Ajouter les dimensions `rarity`, `finish`, `texture`, `pattern`, `frame`, `border`, `stamp`, `print_run`, `security`, `printed_signature` ; `rarity`, `frame`, `border` simples, autres multiples. Les termes sont des données administrables avec clés stables. Implémenter la transcription fermée et ses limites. `v_union` a les slots `top-left/top-right/bottom-left/bottom-right`, `legend` `top/bottom`, `meld` `left/right`, `custom` exige des slots sourcés.
- [ ] Relancer les trois suites puis la tâche 1 ; tout vert et contraintes réellement présentes dans PostgreSQL. Commit ciblé : `feat: model card printings and catalogue relationships`.

## Task 3: Publication, variantes, assemblages et écritures concurrentes

**Files:** créer `CardPublicationRules.php`, `CardWriteLocks.php`, les quatre actions de création/copie, `tests/Feature/Cards/CardPublicationTest.php`, `CardVariantActionsTest.php`, `CardWriteConcurrencyTest.php`, `tests/Fixtures/Cards/concurrent-write.php`. Modifier `SaveCatalogRecord.php`, `CardRecordRules.php`, `ContentLanguageUsage.php`, `app/Filament/Support/Catalog/TranslationFields.php`, `lang/fr/catalog.php`, `lang/en/catalog.php`.

**Interfaces:** `CardPublicationRules::assertPrinting(CardPrinting $printing): void`, `assertAssembly(CardAssembly $assembly): void`, `assertAffectedBy(CardRecord $record): void` ; `CardWriteLocks::acquire(CardRecord $record, array $changes): void` dans la transaction après langues ; `CreateSimpleCard::handle(Game $game, ExpansionEdition $edition, array $definition, array $printing): CardPrinting` ; `CopyCardVariant::handle(CardPrinting $source, array $overrides): CardPrinting` ; `CopyMechanicalVariant::handle(CardPrinting $source, Card $reference, array $definition, array $printing): CardPrinting` ; `CopyPrintedSnapshot::handle(CardPrintingPart $placement, int $expectedVersion): CardPrintingPart`.

- [ ] Écrire `test_incomplete_printing_stays_draft_and_cannot_be_published`, `test_variant_group_rejects_different_rule_parts_but_accepts_cosmetic_geometry`, `test_fragment_groups_stay_separate`, `test_functional_assembly_requires_all_distinct_slots_and_result`, `test_panorama_has_no_playable_result`, `test_exceptional_claims_require_sources`. Tester `known/textless/unknown`, objets non jouables et image facultative. Source requise pour sérialisation, erreur, équivalence et assemblage ; aucune source inventée.
- [ ] Écrire `test_editing_published_children_revalidates_affected_graph` : publier deux variantes, puis tenter de changer un placement/catégorie, supprimer le dernier défaut ou membre fonctionnel. Assertions : erreur localisée et mêmes valeurs en base ; masquer le parent autorise son édition incomplète. Revalider les autres membres publiés du groupe, pas seulement l'objet courant. Retirer une langue encore présente dans une transcription est refusé, même si l'impression est masquée.
- [ ] Écrire les tests des actions : copie cosmétique→mêmes IDs de parties et groupe, nouvelle impression masquée, nouveaux enfants ; l'assertion de non-copie des images est ajoutée en tâche 4 dès que ce modèle existe ; copie mécanique→nouvelle carte/parties/groupe et lien de famille, source inchangée. La référence choisie doit être placée sur la source ; seules ses parties sont clonées/remplacées, les autres identités éventuelles du support sont conservées. Copier la transcription ne crée pas de synchronisation ultérieure. Vérifier une carte simple créée en une transaction, rollback intégral si édition d'un autre jeu.
- [ ] Tester concurrence avec deux processus, sur la connexion de tests explicitement propagée comme dans `TranslationConcurrencyTest` : deux patches FR/EN tous deux conservés ; profil lu à version 2, premier save→3, second à 2 refusé ; supprimer une langue pendant son affectation ne crée aucune référence orpheline. Écrire `test_different_language_patches_merge_but_stale_structured_edit_fails` avec ces assertions, sans sleeps destinés à masquer une course.
      Assertions de la copie cosmétique dans `CardVariantActionsTest` :

```php
$copy = app(CopyCardVariant::class)->handle($source, ['key' => 'foil']);
$this->assertNotSame($source->id, $copy->id);
$this->assertSame($source->variant_group_id, $copy->variant_group_id);
$this->assertFalse($copy->is_visible);
$this->assertSame(0, CardPrintingPart::where('printing_id', $copy->id)
    ->whereNotIn('card_part_id', $sourcePartIds)->count());
```

- [ ] Lancer `make test ARGS='--filter="CardPublicationTest|CardVariantActionsTest|CardWriteConcurrencyTest"'` ; constater les échecs de comportement.
- [ ] Implémenter les actions et les validations après mutation sous transaction ; toute exception annule écriture et enfants. Langues requises verrouillées par code canonique trié avant les jeux par ID trié ; le verrou du jeu sérialise les écritures de graphes de cartes V1. Puis parents existants catalogue→série→extension→édition→sortie, références→parties→capacités→groupes→impressions→côtés→états→placements→rattachements→assemblages→enfants, IDs croissants par table. Résoudre et revérifier les propriétaires sous verrou. Les écritures et suppressions des cartes utilisent ce même ordre ; aucune transaction ne doit déjà détenir un enfant en demandant un parent.
- [ ] Étendre les patches de traduction/usage des langues et les textes longs, vérifier les `lock_version` uniquement pour modifications structurées et incrémenter atomiquement. Revalider publication et groupes après toute écriture d'un enfant concerné ; visibilité cachée d'une définition masque les impressions à la lecture sans supprimer leurs liens.
- [ ] Relancer les trois suites, `TranslationConcurrencyTest`, `TranslatableContentTest` et `TranslatedAdminFormsTest` ; tous verts. Commit ciblé : `feat: validate card publication and variant editing`.

## Task 4: Images et suppressions sans perte de fichiers

**Files:** créer migration `000300`, `CardImage.php`, `DeleteCardGraph.php`, `tests/Feature/Cards/CardImagesTest.php`, `CardDeletionTest.php`. Modifier ensemble `app/Services/CatalogImages.php`, `app/Observers/CatalogImageObserver.php`, `SaveCatalogRecord.php`, `CardRecordRules.php`, `CardRecord.php`, `app/Providers/AppServiceProvider.php`, `tests/Integration/GarageStorageTest.php`.

**Interfaces:** `CardImage` utilise la colonne `image` pour intégrer le service existant, propriétaire `printing_id XOR assembly_id`, relations facultatives `side_id/state_id`. `DeleteCardGraph::handle(CardPrinting|CardAssembly $root): void` ; suppression des racines Eloquent et actions admin délèguent à ce service, avec primitive interne de suppression finale évitant une récursion. Les enfants simples restent supprimés par leurs modèles/observers.

- [ ] Écrire tests upload valide→AVIF UUID, dimensions/types/taille refusés selon `AvifImages`, chemin forgé rejeté, propriété exclusive et état/côté appartenant au bon propriétaire. Ajouter `test_variant_copy_does_not_clone_images` avec une source illustrée et une copie sans média. Remplacement conservant l'ancien fichier sur rollback ; suppression après commit seulement si aucune `SeriesImage`, `ExpansionEdition` ou `CardImage` ne le référence.
- [ ] Écrire `test_restricted_or_rolled_back_graph_delete_keeps_media` et `test_successful_delete_removes_owned_children_and_unreferenced_files` : impression membre d'un assemblage refusée ; définition/terme utilisés refusés ; édition avec rattachements refusée avec dépendance expliquée. Supprimer un membre seulement sur assemblage masqué, puis supprimer l'impression fonctionne. Ajouter les mêmes cycles utiles au test Garage réel, nettoyage limité aux UUID créés par le test.
      Assertions après rollback du remplacement, dans `CardImagesTest` (disque simulé défini comme pour `CatalogImagesTest`) :

```php
$this->assertSame($oldPath, $image->fresh()->image);
$this->assertTrue(CatalogImages::disk()->exists($oldPath));
$this->assertFalse(CatalogImages::disk()->exists($rolledBackPath));
```

- [ ] Lancer `make test ARGS='--filter="CardImagesTest|CardDeletionTest"'` ; échec attendu sur support du nouveau média.
- [ ] Étendre les unions/registres de médias ensemble ; conserver limites et conversion actuelles. Supprimer explicitement médias, distributions, rattachements, traits, références, placements, états, côtés et langues sous le verrou commun, puis racine. Ne jamais supprimer les références de règles ni les termes partagés par cette opération. Étendre la protection de suppression des langues aux textes alternatifs.
- [ ] Relancer les deux suites et `CatalogImagesTest`. Exécuter `make up`, puis `make test-storage` ; vérifier succès sur Garage réel. Commit ciblé : `feat: support card images and safe graph deletion`.

## Task 5: Administration des références et profils

**Files:** créer `app/Filament/Resources/Cards/CardResource.php`, `Pages/ListCards.php`, `Pages/CreateCard.php`, `Pages/EditCard.php`, `Schemas/CardForm.php`, `Tables/CardsTable.php`, `RelationManagers/PartsRelationManager.php`, `RelationManagers/RelationsRelationManager.php` ; `app/Filament/Support/Cards/CardProfileFields.php`, `CardSourceFields.php`, `CardAbilityFields.php` ; `tests/Feature/Filament/CardResourceTest.php`. Modifier `CatalogLabels.php`, `CatalogActions.php`, `AdminPanels.php`, `AppServiceProvider.php`, `app/Filament/Resources/Games/Schemas/GameForm.php`, `lang/fr/catalog.php`, `lang/en/catalog.php` et les libellés admin existants si séparés.

**Interfaces:** ressources suivant les signatures Filament déjà utilisées (`form(Schema): Schema`, `table(Table): Table`) ; `CardProfileFields::schema(CardProfile $profile, string $statePath): array` retourne les composants ordinaires ; `CardAbilityFields::schema(CardProfile $profile): array`, `CardSourceFields::schema(string $statePath = 'sources'): array`. Aucun type Filament dans le registre de profils.

- [ ] Écrire tests Livewire d'accès : administrateur vérifié autorisé, utilisateur ordinaire/non vérifié refusé, appels d'actions forgés refusés. `test_admin_creates_reference_with_ordered_attacks_and_flavor` vérifie deux attaques distinctes, coût structuré, lore statistique indépendant du texte d'ambiance, ordre persistant. Tester choix des 13 profils, changement du slug sans changement de profil et traductions longues par patch.
      Assertions de `test_admin_creates_reference_with_ordered_attacks_and_flavor`, après soumission Livewire des deux attaques dans cet ordre :

```php
$this->assertSame(['first-attack', 'second-attack'],
    $part->abilities()->orderBy('sort_order')->pluck('key')->all());
$this->assertSame('Texte narratif', $part->getTranslation('flavor_text', 'fr'));
$this->assertSame('X', $part->abilities()->orderBy('sort_order')->first()->cost[0]['quantity']);
```

- [ ] Lancer `make test ARGS='--filter=CardResourceTest'` ; échec attendu sur ressource absente.
- [ ] Implémenter listes/formulaires/relations avec sélection jeu, nom, source, visibilité et partie par défaut. Parties avancées et capacités via répétiteurs avec versions ; champs de profils via registre, unités/libellés FR/EN, aucun textarea JSON. Brancher politiques `CatalogPolicy` explicitement pour tous les nouveaux modèles et clés `AdminPanels`. Groupes de navigation et boutons suivent les ressources catalogue existantes.
- [ ] Relancer `CardResourceTest`, `CatalogResourcesTest`, `LocalizedAdminTest`, `TranslatedAdminFormsTest` ; vérifier en navigateur création simple et édition traduite. Commit ciblé : `feat: manage card references in Filament`.

## Task 6: Administration des impressions, variantes et assemblages

**Files:** créer `app/Filament/Resources/CardPrintings/CardPrintingResource.php`, `Pages/ListCardPrintings.php`, `Pages/CreateCardPrinting.php`, `Pages/EditCardPrinting.php`, `Schemas/CardPrintingForm.php`, `Tables/CardPrintingsTable.php`, `RelationManagers/SurfacesRelationManager.php`, `ReferencesRelationManager.php`, `TraitsRelationManager.php`, `ImagesRelationManager.php`, `CatalogEntriesRelationManager.php` ; créer `app/Filament/Resources/CardAssemblies/CardAssemblyResource.php`, `Pages/ListCardAssemblies.php`, `Pages/CreateCardAssembly.php`, `Pages/EditCardAssembly.php`, `Schemas/CardAssemblyForm.php`, `Tables/CardAssembliesTable.php`, `RelationManagers/MembersRelationManager.php`, `ImagesRelationManager.php` ; créer `app/Filament/Support/Cards/CardPrintingFields.php`, `CardSnapshotFields.php`, `CardDistributionFields.php`, `CardVocabularyFields.php`, `app/Filament/Resources/ExpansionEditions/RelationManagers/CardsRelationManager.php`, `tests/Feature/Filament/CardPrintingResourceTest.php`, `CardAssemblyResourceTest.php`. Modifier la ressource `ExpansionEditionResource`, `AdminPanels`, labels/actions catalogue et traductions.

**Interfaces:** `CardSnapshotFields::schema(CardProfile $profile, string $statePath): array`, `CardDistributionFields::schema(): array`, `CardVocabularyFields::groupSelect(): Select`, `termSelect(string $dimension): Select` ; création de termes/groupes depuis selects via le même `SaveCatalogRecord`. Actions visibles `create-simple-card`, `add-variant`, `create-mechanical-variant`, `copy-reference-text`, `publish`, `hide` appellent les actions de la tâche 3. `SurfacesRelationManager` gère côtés→états→placements par composants imbriqués, sans ressource JSON parallèle.

- [ ] Écrire tests Livewire : créer une carte simple depuis une édition ; rattacher une version existante ; ajouter une finition depuis son sélecteur ; créer une variante cosmétique puis mécanique ; publier un brouillon valide et afficher erreurs des incomplets. Vérifier données et droits serveur, pas seulement boutons visibles.
- [ ] Écrire `test_admin_edits_back_state_snapshot_and_distribution` avec recto/verso, état masqué/révélé, transcription absente, distribution héritant d'une sortie et seconde distribution autonome. Tester qu'une mise à jour de référence ne réécrit aucune transcription et que la copie explicite indique sa provenance. Tester références multiples et langue différente de l'édition.
- [ ] Écrire `test_admin_creates_functional_assembly_and_panorama` : résultat éditable, slots complets, image facultative, publication/masquage, dépendances empêchant suppression. Tester saisie d'une valeur symbolique et action avec version périmée signalant un conflit sans perdre la saisie.
      Assertions après création et publication de l'assemblage fonctionnel V-UNION par Livewire :

```php
$this->assertTrue($assembly->fresh()->is_visible);
$this->assertSame(4, $assembly->members()->count());
$this->assertSame(['bottom-left', 'bottom-right', 'top-left', 'top-right'],
    $assembly->members()->orderBy('slot')->pluck('slot')->all());
$this->assertSame($result->id, $assembly->fresh()->result_card_id);
```

- [ ] Lancer `make test ARGS='--filter="CardPrintingResourceTest|CardAssemblyResourceTest"'` ; échec attendu sur ressources absentes.
- [ ] Implémenter les ressources sous l'espace cartes : parcours simple en premier, sections avancées repliables, défaut recto/standard ; grille des médias via upload existant ; répétiteurs de sources et langues ; tableaux sans N+1. La publication utilise la validation partagée. Les champs d'identité/propriétaires dérivés sont non éditables mais restent validés serveur. Conserver les styles Filament existants.
- [ ] Relancer les deux suites et `CatalogResourcesTest`. Parcours navigateur administrateur : édition→carte simple→variante→verso→assemblage ; vérifier menus/traductions FR/EN et absence d'éditeur JSON. Commit ciblé : `feat: manage card printings and assemblies in Filament`.

## Task 7: Lecture publique, routes, sélection et métadonnées

**Files:** créer `CardVisibility.php`, `PublicCards.php`, `PublicCardPresentation.php`, `CardViewSelection.php`, `app/Http/Controllers/PublicCardController.php`, `tests/Feature/Cards/PublicCardsTest.php`, `PublicCardVisibilityTest.php`, `LocalizedCardsTest.php`. Intégrer la liste derrière le contrôleur d’extension existant dans `PublicCatalog.php` et `PublicCatalogPresentation.php`. Modifier `RouteDefinitions.php`, `LocalizedRoutes.php`, `PublicMetadata.php`, `HandleInertiaRequests.php`, `GameSlug.php` et les dictionnaires FR/EN `routes.php` et `catalog.php`. Créer `resources/js/types/cards.ts`, étendre `resources/js/types/catalog.ts`.

**Interfaces:** `CardVisibility::printings(?Game $game = null): Builder<CardPrinting>`, `assemblies(Game $game): Builder<CardAssembly>` ; `PublicCards::forEdition(ExpansionEdition $edition, array $filters): LengthAwarePaginator<CardPrinting>`, `findPrinting(Game $game, string $key): CardPrinting` (404 si non publique) ; `CardViewSelection::resolve(CardPrinting $printing, array $query): CardViewSelection` ; `PublicCardPresentation::detail(CardPrinting $printing, CardViewSelection $selection, string $locale): array`, `summary(CardPrinting $printing, string $locale): array`. `PublicCardController::show(Request $request, string $game, string $printingKey): Response` rend `games/card` avec `currentGame` et `card`.

Les DTO sont fermés : `LocalizedText {value:string|null, language:string|null, fallback:boolean}` ; `CardSummary {key,url,title,mainReference,languages,traits,image}` ; `CardDetail` ajoute `profileKey`, `surfaces`, `selected {sideKey,stateKey,placementKey,assemblyKey}`, `variants`, `mechanicalFamily`, `catalogEntries`, `assemblies`, `sources`. Le titre est un `LocalizedText`, `mainReference` est `string|null` et les langues sont des `{code,name,isPrimary}`. Les traits `{dimension,key,name}` de la vignette correspondent au côté initial. Chaque surface correspond à un côté ; elle contient ses états avec médias et placements ; chaque placement expose sa clé stable, `fragmentKey`, `role`, `reference` et `printedSnapshot`. `PublicCardField {key,label,value:string|null,language:string|null,cost:CostComponent[]|null}` est une projection de lecture, les coûts conservent leurs composants. `PublicCardImage {url,alt,credit,kind}` ne contient ni chemin interne ni modèle brut. Édition : `cards {data,total,currentPage,lastPage,links,filters,facets}`, toutes les facettes issues des impressions visibles de cette édition.

La fiche expose `printingDetails {objectType,languageMode,widthMm,heightMm,material,printQuantity,notes}`. Les dimensions décimales sont des chaînes et les valeurs manquantes restent nulles. `references` est une liste de `{type,namespace,value,denominator,isPrimary,placement}` avec `placement: {sideKey,stateKey,placementKey}|null`. Les zéros initiaux sont conservés. `printingRelations` contient `{type,printing:CardSummary,notes,sources}` pour les autres impressions publiques, dans les deux sens, avec des libellés neutres.

Les variantes sont des `{printing:CardSummary,editions:CardEditionLink[]}`. `CardEditionLink` contient `{name,language:{code,name},expansionTitle:LocalizedText,url}`. `mechanicalFamily` est une liste de vignettes reliées par une famille mécanique explicite. Chaque élément de `catalogEntries` est un lien d’édition augmenté de `distributions` avec `{market,channel,releasedOn,announcedPeriod,status,product,notes,sourceUrl,sources}`. Le marché est `{key,name}|null` et la période est un `LocalizedText`. Les sources HTTP(S) utilisent `{url,organization,kind,accessedOn,scope}`. Dans une portée présente, `{field,language,market,period}` conserve le code de langue et la clé de marché, avec `null` pour les données absentes. Le texte observé est une liste de `{language:string|null,text:string}` et chaque composant de coût contient `{kind,symbol,quantity,condition}`. Aucun identifiant de base ne traverse ces DTO.

Contrat de sélection et de rendu à déclarer dans `types/cards.ts` (les petits DTO `CardSummary`, `PublicCardImage`, `PublicCardField`, `LocalizedText`, `CostComponent` et `PrintedSnapshot` ont les champs définis ci-dessus) :

```ts
export type CardSelection = {
    sideKey: 'front' | 'back';
    stateKey: string;
    placementKey: string | null;
    assemblyKey: string | null;
};
export type CardViewQuery = {
    side?: string;
    state?: string;
    part?: string;
    assembly?: string;
};
export type CardReferenceView = {
    name: LocalizedText;
    subtitle: LocalizedText;
    description: LocalizedText;
    verifiedOn: string | null;
    externalReferences: {
        kind: string;
        identifier: string;
        url: string | null;
    }[];
    fields: PublicCardField[];
    flavorText: LocalizedText;
    abilities: {
        key: string;
        kind: string;
        title: LocalizedText;
        text: LocalizedText;
        cost: CostComponent[];
        value: string | null;
    }[];
};
export type CardSurface = {
    key: 'front' | 'back';
    label: string;
    illustrationCredit: string | null;
    traits: PublicCardTrait[];
    states: {
        key: string;
        label: LocalizedText;
        isDefault: boolean;
        images: PublicCardImage[];
        placements: {
            key: string;
            fragmentKey: string | null;
            role: 'rules' | 'visual-reference';
            reference: CardReferenceView;
            printedSnapshot: PrintedSnapshot | null;
        }[];
    }[];
};
export type CardAssemblyView = {
    key: string;
    title: LocalizedText;
    kind: 'functional' | 'panorama';
    result: CardReferenceView[];
    images: PublicCardImage[];
    members: { slot: string; orientation: number; printing: CardSummary }[];
};
export type CardPage = {
    data: CardSummary[];
    total: number;
    currentPage: number;
    lastPage: number;
    links: { url: string | null; label: string; active: boolean }[];
    filters: {
        q: string;
        cardLanguage: string | null;
        rarity: string | null;
        finish: string | null;
        cardSort: 'catalog' | 'name';
    };
    facets: {
        languages: { code: string; name: string }[];
        rarities: { key: string; name: string }[];
        finishes: { key: string; name: string }[];
    };
};
```

Le résultat d'un assemblage est une liste de parties de référence : ne pas supposer une seule partie. Les médias communs à l'impression sont exposés dans les états applicables avec ordre stable ; aucun lien vers un média masqué. Un côté purement illustratif peut avoir zéro placement et afficher ses informations d'impression. La taxonomie effective de chaque côté combine les dimensions multiples et applique ses propres valeurs pour les dimensions simples. Les contenus de référence conservent leurs langues et leur date de vérification. La transcription matérielle reste indépendante.

La tâche 7 livre aussi le point d’entrée minimal `resources/js/pages/games/card.tsx` sous `PublicLayout`, avec le titre et les props typées. Vite charge explicitement l’entrée au premier GET et les assertions Inertia vérifient sa présence. La tâche 8 enrichit ce même composant.

- [ ] Écrire tests : 37 impressions→36 puis 1, même numéro autorisé, langue/rareté/finition filtrent toutes les surfaces sans doublon, `%`/`_` littéraux, ordre stable et tri par nom. Deux distributions et deux langues ne gonflent pas total. Tester groupe cosmétique distinct de famille mécanique et résultat d'assemblage sans impression virtuelle.
- [ ] Écrire `test_hidden_entry_metadata_never_leaks_through_visible_printing` : même impression dans deux éditions, une masquée contenant nom/événement uniques ; page 200, ces chaînes et URLs absentes de tout le payload, total 1. Masquer tour à tour jeu, catalogue, série, extension, édition, rattachement, impression ou référence→404/absence lorsque plus aucun chemin public. Assemblage masqué ou membre masqué→aucun membre/résultat/média de cet assemblage sérialisé.
- [ ] Écrire `test_foreign_or_missing_view_parameters_use_one_coherent_selection` : côté/état/placement étrangers ignorés, sélection déterministe du recto puis défaut puis premier placement ; aucune image étrangère. Un état valide d'un autre côté ne doit pas être associé au côté demandé. Paramètre assemblage limité aux assemblages visibles contenant cette impression.
- [ ] Écrire tests FR/EN : route `games.cards.show` aux chemins exacts de la conception, catalogues nommés `cartes`/`cards` toujours accessibles ; locale change gardant `printingKey`, paramètres de vue autorisés conservés ; canonical sans paramètres visuels, alternates cohérents, direct hidden 404 et aucune métadonnée de son titre. Recherche/cartes filtrées suivent la politique noindex existante.
      Assertions de `test_hidden_entry_metadata_never_leaks_through_visible_printing` sur la réponse Inertia :

```php
$response->assertOk()->assertDontSee('SECRET-EDITION')->assertDontSee('SECRET-EVENT');
$response->assertInertia(fn (Assert $page) => $page
    ->component('games/card')->where('card.key', $printing->key)
    ->has('card.catalogEntries', 1));
$this->assertSame(1, app(PublicCards::class)->forEdition($visibleEdition, [])->total());
```

- [ ] Lancer `make test ARGS='--filter="PublicCardsTest|PublicCardVisibilityTest|LocalizedCardsTest"'` ; échec attendu sur routes/projections absentes.
- [ ] Implémenter visibilité par `EXISTS`/`NOT EXISTS` avec ancêtres facultatifs, eager loading limité aux relations visibles. Ne pas prendre un modèle non filtré pour les variantes/assemblages. Liste : `q` ≤150, `cardLanguage` code canonique, `rarity`/`finish` clés de termes du jeu, `cardSort=catalog|name`, `cardPage` entier positif. Ces préfixes préservent les paramètres d'édition/catalogue existants. Fiche : `side=front|back`, `state`, `part`, `assembly` clés stables limitées à 255. Whitelist route par route, pas de redirect arbitraire.
- [ ] Étendre contrôleur d'extension, routes/localisation/métadonnées ensemble ; préserver l’édition dans les liens paginés. La navigation des filtres de la tâche 8 remet `cardPage` à 1. DTO ne contient que données autorisées et sources HTTP(S) validées. Produire les types TypeScript, régénérer avec `make translations` sans ajouter les exports ignorés à Git.
- [ ] Relancer les trois suites et `PublicCatalogTest`, `LocalizedRoutesTest`, `LocalizedMetadataTest`, `LocalizedRouteCacheTest`. Examiner les requêtes d'une page 36 résultats et éviter les accès relationnels par ligne ; pas de seuil chronométrique fragile. Commit ciblé : `feat: expose localized public card catalogue`.

## Task 8: Fiches et listes React dans le design system existant

**Files:** enrichir `resources/js/pages/games/card.tsx` et créer `resources/js/components/cards/card-grid.tsx`, `card-tile.tsx`, `card-filters.tsx`, `card-gallery.tsx`, `card-rules.tsx`, `card-cost.tsx`, `card-variants.tsx`, `card-printing-details.tsx`, `card-assembly.tsx`, `card-view-selection.ts` ; créer `tests/Frontend/card-rendering.test.ts`, `card-navigation.test.ts`. Modifier `resources/js/pages/games/expansion.tsx`, `resources/js/app.tsx` uniquement si le registre de layouts le requiert, `lang/fr/catalog.php`, `lang/en/catalog.php`.

**Interfaces:** page `CardShow({currentGame: PublicGame, card: CardDetail})` ; `CardGrid({cards: CardPage})`, `CardGallery({surface: CardSurface, selection: CardSelection, onSelect: (selection: CardSelection) => void})`, `CardRules({reference: CardReferenceView, printedSnapshot: PrintedSnapshot|null})`, `CardCost({components: CostComponent[]})`, `CardAssembly({assembly: CardAssemblyView})`. Consommer les types définis dans la tâche 7 en gardant exactement les clés sérialisées. `selectCardView(card: CardDetail, query: CardViewQuery): CardSelection` et `cardViewQuery(selection: CardSelection): Record<string,string>` sont les fonctions pures testables ; refléter le repli serveur sans fabriquer de données.

- [ ] Écrire tests SSR avec l'infrastructure `tests/Frontend/ssr-server.ts` : rendu FR/EN, textes `lang` et fallback, texte d'ambiance distinct du lore 0, `*`/`X`/`120+`, valeur inconnue affichée comme telle, `<script>` transcrit rendu comme texte. Image absente→`EmptyState`, aucune image vide ; transcription inconnue jamais remplacée par règles actuelles ; effet Pendule/Trigger distinct.
- [ ] Écrire tests de navigation pure : changement de variante utilise son URL ; sélection verso donne ensemble image/nom/stats correspondant, état supprimé retombe sur un état valide ; paramètres conservés au changement de langue ; filtre remet `cardPage` à 1 mais garde l'édition. Mettre à jour les fixtures des tests d'extension existants pour inclure le DTO `cards`.
      Assertions de navigation, avec une fixture `card` possédant recto et verso mais aucun état `missing` :

```ts
const selected = selectCardView(card, { side: 'back', state: 'missing' });
assert.equal(selected.sideKey, 'back');
assert.equal(selected.stateKey, 'standard');
assert.equal(cardViewQuery(selected).side, 'back');
assert.match(htmlWithZeroLore, /Points de lore/);
assert.doesNotMatch(htmlWithMissingImage, /src=""/);
```

- [ ] Lancer `make npm ARGS='run test:frontend'` ; échecs attendus sur composants/fonctions absents.
- [ ] Implémenter la liste à la place de « cartes à venir », dans le `PublicLayout` existant. Réutiliser `FilterSelect`, `SegmentedPicker`, boutons/badges, pagination catalogue, breadcrumbs et liens Inertia. Titre `font-display`, corps `font-sans`, `bg-card`, `text-muted-foreground`, `border-border`, `text-brand-highlight` et états `primary` existants. Pas de modification globale de palette ou de typographie.
- [ ] Implémenter la fiche avec image entière `object-contain`, grille responsive et `min-w-0`, mots longs sécables, zoom par `Dialog` existant avec titre accessible, Échap et retour de focus. Utiliser des liens pour les variantes, paramètres de vue pour côtés/états/parties, panneau d'assemblage adressable par query et ancre. Garder règles actuelles, transcription et ambiance visuellement distinctes ; libeller intégralement édition/langue/trait pour les variantes.
- [ ] Exécuter `make npm ARGS='run check'`, `make npm ARGS='run types:check'`, `make assets`. Navigateur à 1440 et 390 px, FR/EN, clavier : édition→fiche→variante→retour→verso→zoom→Échap→assemblage ; tester titre japonais long et image absente. Comparer avec la page d'extension pour marque, espacement, boutons, focus et tokens ; vérifier clair/sombre via outils de test sans ajouter de préférence produit. Commit ciblé : `feat: render card details with existing design system`.

## Task 9: Exemples sourcés et commande sans écrasement

**Files:** créer `SeedCardsDemo.php`, `CardDemoSeeder.php`, `database/seeders/data/cards-demo.php`, `database/seeders/data/cards-demo/README.md`, `resources/images/cards-demo/placeholder.svg`, `tests/Feature/Cards/CardDemoSeederTest.php`. Modifier `Makefile` (cible `seed-cards-demo`) et `README.md` (saisie, commande, limites, test local).

**Interfaces:** commande `cards:seed-demo` appelée par `make seed-cards-demo`, `SeedCardsDemo::handle(): int` ; `CardDemoSeeder::run(): void` via les actions partagées. Clés réservées préfixées `demo-`, jamais basées seulement sur numéro/nom ; manifeste versionné, pas d'appel réseau au peuplement.

- [ ] Écrire tests : production refusée avant toute écriture ; parent manquant listé et sortie non nulle sans demi-import ; une carte par chacun des 12 profils disponibles, entre 20 et 40 impressions ; pas de treizième jeu. Deux exécutions mêmes IDs/comptes/médias ; retoucher nom, texte, visibilité et image puis réexécuter→retouches intactes ; élément réellement absent recréé sans reset de ses voisins. `make seed` ne déclenche pas cette commande.
      Assertions du second lancement après retouche manuelle :

```php
$this->artisan('cards:seed-demo')->assertSuccessful();
$this->assertSame($initialCount, CardPrinting::count());
$this->assertSame('Retouche manuelle', $printing->fresh()->name);
$this->assertSame($manualPath, $image->fresh()->image);
$this->assertFalse($printing->fresh()->is_visible);
```

- [ ] Lancer `make test ARGS='--filter=CardDemoSeederTest'` ; échec attendu sur commande absente.
- [ ] Vérifier les références réelles sur les sources primaires au moment du peuplement et renseigner URLs/date/portée dans le manifeste. Retenir même numéro/deux traitements, pitchs distincts, split, recto-verso, assemblage, absence de texte et erratum ciblé. Les intitulés Naruto/Cyberpunk sont vérifiés, pas extrapolés. Si un cas réel n'est pas vérifiable, le garder comme fixture synthétique de test ; ne jamais lui attribuer un numéro officiel inventé.
- [ ] Implémenter préflight complet des jeux/éditions/profils, transaction, création des seuls enregistrements manquants par clés réservées. Contrôler la compatibilité des parents déjà retouchés et signaler un conflit plutôt que les écraser. Médias neutres locaux marqués `demonstration`, importés par le pipeline AVIF ; conserver tout média remplacé manuellement. Le seed ne crée ni édition manquante ni catalogue complet en arrière-plan.
- [ ] Relancer `CardDemoSeederTest`, puis `make seed-cards-demo` sur le local pour le parcours utilisateur, sans lancer de tests sur cette base. Vérifier la liste des exemples et accès public/admin en navigateur. Documenter commande, identifiants réservés, sources et visuels de démonstration. Commit ciblé : `feat: add non-destructive card demo catalogue`.

## Task 10: Validation complète, revue indépendante et livraison sans fusion

**Files:** créer `docs/superpowers/card-catalogue-verification.md`, adapter le `README.md` si les essais révèlent des prérequis manquants. Tout correctif reste dans son fichier de responsabilité avec test de régression utile ; aucun affaiblissement des garde-fous.

**Interfaces:** livre la branche testable et une PR vers `main`, non fusionnée. La revue porte sur l'intégralité depuis le merge-base avec `origin/main`, y compris documents, migrations, médias et exemples, pas uniquement le dernier commit.

- [ ] Examiner `git status`, actualiser `origin/main`, intégrer les évolutions utiles sans réécrire l'historique distant, inspecter `git diff origin/main` et les fichiers non suivis. Lire le template de PR réel avant sa rédaction. Toute adaptation changeant la conception doit être explicitée, pas cachée dans le code.
- [ ] Exécuter `make check`, `make assets`, `make up`, `make test-storage`, `git diff --check`. Garder résultats exacts et limites. Ne pas lancer `migrate:fresh` ou une suppression de volume sur le local pour faciliter ces contrôles.
- [ ] Vérifier parcours public complet desktop/mobile/clavier, FR/EN, titre long, image absente, assemblage incomplet masqué ; parcours administrateur carte→variante cosmétique→variante mécanique→transcription→publication. Contrôler absence de régression des pages catalogue et de l'apparence existante. Consigner ce qui a été réellement testé.
- [ ] Faire relire toute la branche par un reviewer indépendant selon le mode d'exécution choisi, avec exigences, plage de commits, SHA et résultats. Corriger les défauts importants ; tests et revue du delta après tout correctif. Cette revue de code est distincte de la revue de conception déjà faite.
- [ ] Vérifier les fichiers réellement indexés, commit de vérification et corrections avec messages ciblés. Publier uniquement `codex/card-catalogue-and-variants`, ouvrir la PR avec problème/résultat, contrôles, SHA revu et conclusion, plus mention « Ne pas fusionner : essais utilisateur en attente ». Ne pas armer de fusion automatique.
- [ ] Attendre le workflow `tests`, job `ci`, sur le SHA courant ; absence/annulation/échec ne compte pas comme succès. Corriger et revérifier si nécessaire. Livrer liens PR/CI, branche, commande de démarrage/peuplement et parcours à essayer. **Laisser la PR ouverte ; aucune fusion.**

## Auto-relecture du plan

- Couverture : conception §§3–4→tâches 1–4 ; §5→1–2 et 5 ; §6→3,5–6 ; §7→7–8 ; §8→3–4 ; §9→1 et 9 ; §10→10. Contrainte utilisateur de design system→contraintes globales, tâches 5–6 et 8, comparaison navigateur en 10.
- Les cinq risques de `Review Focus` possèdent chacun des assertions dans les tâches propriétaires. Les tests SQL ne sont pas remplacés par des validations de formulaires ; les tests Garage et les essais navigateur restent nécessaires.
- Les actions, modèles, signatures et noms de DTO consommés sont définis dans ce plan ; les détails privés de mise en œuvre suivent le code existant sans imposer un framework supplémentaire.
- Les tâches 1–9 livrent chacune un comportement vérifiable avec cycle rouge/vert ; la tâche 10 est le contrôle final et la publication sans fusion. Aucune exécution de ces tâches n'est prétendue par la rédaction du plan.
