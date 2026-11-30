# Variantes de cartes TCG : recherche approfondie et conséquences

Recherche arrêtée au 30 novembre 2026. Complément au
[premier inventaire](2026-11-30-tcg-card-cases.md), avant validation de la conception.
Ce document décrit des faits et des exigences de représentation ; il ne valide
pas un schéma SQL et ne constitue pas une liste exhaustive des cartes produites.

## Périmètre et niveau de preuve

Les douze jeux présents dans GamestackrTCG sont couverts : Pokémon, Magic,
Yu-Gi-Oh!, ONE PIECE, Lorcana, Flesh and Blood, FINAL FANTASY TCG,
Star Wars Unlimited, Altered, Riftbound, NARUTO Mythos et Cyberpunk TCG.
Digimon et KeyForge servent seulement à éprouver l'extensibilité ; leur ajout au
catalogue applicatif n'est pas demandé par cette recherche.

Les sources sont liées à chaque cas. **Éditeur** signifie une publication, une
base ou un règlement de l'éditeur concerné. **Observation** signifie une
classification publiée par PSA ou CGC : c'est une source primaire sur leur propre
observation, pas une nomenclature officielle de l'éditeur. Un certificat atteste
un objet examiné et ne démontre ni l'exhaustivité des variantes ni un tirage total.
Les conséquences de conception sont nos déductions, séparées des faits.

La disponibilité d'une ancienne publication ne rend pas ses règles actuelles.
Les périmètres de langue, de marché, de plateforme, de format et de date doivent
accompagner les faits concernés. Aucun prix, taux de pull universel ou nombre
d'exemplaires non publié n'est déduit de ces sources.

## 1. Identité de jeu, nom et référence imprimée

| Cas | Fait documenté | Conséquence déduite |
| --- | --- | --- |
| V01 — Même nom, caractéristiques différentes | Pokémon : Tepig 15/114 et 16/114 ont des caractéristiques différentes. FAB : les versions rouge, jaune et bleue de Wounded Bull diffèrent par le pitch et la puissance. Éditeurs : [Card-Dex Pokémon](https://assets.pokemon.com/assets/cms/pdf/tcg/carddex/black_white.pdf), [Welcome to Rathe](https://legacy.fabtcg.com/en/collectors-centre/welcome-rathe/). | Le nom, le personnage et l'illustration ne constituent pas l'identité mécanique. Une famille peut contenir plusieurs définitions jouables. |
| V02 — Même référence, variantes réelles | Dans PRB-02, Bandai liste Gum-Gum Giant `OP09-078` en R et SP CARD. Le préfixe OP09 reste présent dans un autre produit. Éditeur : [liste PRB-02](https://en.onepiece-cardgame.com/cardlist/?series=569302). | Aucun identifiant universel fondé seulement sur extension + numéro. La référence imprimée et le produit de distribution sont indépendants. |
| V03 — Référence absente, multiple ou hors décompte | Les DON!! de ONE PIECE n'ont pas le champ de numéro présenté pour les autres catégories ; PRB-02 en propose plusieurs illustrations. Riftbound utilise des suffixes et des Overnumbers. Éditeurs : [manuel Bandai](https://en.onepiece-cardgame.com/pdf/rule_manual.pdf?20230623=), [PRB-02](https://en.onepiece-cardgame.com/products/boosters/prb02.php), [Riftbound](https://playriftbound.com/en-us/news/announcements/what-to-expect-during-preview-season/). | Références facultatives et textuelles ; préfixe, suffixe, dénominateur et rôle conservés. Ne pas imposer numéro ≤ total ni utiliser le numéro comme clé technique. |
| V04 — Titre promotionnel et noms interchangeables | Magic distingue le titre d'illustration d'une impression Godzilla, qui n'est pas son nom de jeu, et les noms de jeu distincts mais déclarés interchangeables des équivalents Stranger Things. Éditeur : [règles 201.3 et 201.6](https://media.wizards.com/2026/downloads/MagicCompRules%2020261106.txt), [équivalents dans The List](https://magic.wizards.com/en/news/feature/whats-new-on-the-list-for-streets-of-new-capenna). | Un titre promotionnel est attaché à l'impression ; l'interchangeabilité est une relation entre noms de jeu. Ces deux rôles et la similitude fonctionnelle de V05 restent distincts. |
| V05 — Même fonctionnement, identités distinctes | Wizards présente Novice Inspector comme une seconde carte cumulable avec Thraben Inspector, malgré leurs caractéristiques équivalentes. Éditeur : [explication de conception](https://magic.wizards.com/en/news/making-magic/big-picture-questions-part-1?pubDate=20260825). | Un hash du texte, des statistiques et du coût ne doit pas fusionner les identités. Le rapprochement fonctionnel peut être un lien de recherche. |
| V06 — La rareté peut changer les règles | Altered : commune, rare et unique peuvent différer par leurs caractéristiques et effets. Une unique possède une définition générée propre. Éditeur : [système de rareté](https://support.altered.gg/hc/en-us/articles/20209443700370-How-does-the-rarity-system-work), [uniques](https://support.altered.gg/hc/en-us/articles/20209432203794-Tell-me-more-about-how-Unique-cards-will-work). | Une rareté n'est pas toujours un simple attribut cosmétique. Prévoir une définition propre lorsque le contenu de jeu change. |

## 2. Apparence, fabrication et réimpressions

| Cas | Fait documenté | Conséquence déduite |
| --- | --- | --- |
| V07 — Dimensions visuelles combinables | Star Wars Unlimited combine présentation Hyperspace et foil. Pokémon Prismatic Evolutions distingue deux parallèles à motifs Poké Ball et Master Ball. Éditeurs : [SWU](https://starwarsunlimited.com/articles/boosting-ahead-of-release), [Pokémon](https://press.pokemon.com/en/MEDIA-ALERT-Pokemon-Trading-Card-Game-Scarlet-VioletPrismatic-Evolutio). | Illustration, cadre, finition, texture et motif sont des axes distincts. Une liste unique « normal / holo / full art » perd de l'information. |
| V08 — Tirage, tampon et copyright | CGC documente le Base Set anglais First Edition, Shadowless, Unlimited et le copyright tardif `1999–2000`. PSA distingue plusieurs Machamp nº 8 portant le tampon First Edition, dont une version du starter CD-ROM. Observations : [CGC](https://www.cgcgrading.com/news/articles/pokemon-first-editions-3RuIuDcH5mM8koeRHgmzrx/), [registre PSA](https://www.psacard.com/psasetregistry/tcg/famous-figures/pokemon-machamp-master-set/composition/22158). | Un tampon n'identifie pas seul un tirage. Conserver caractéristiques visibles, attribution et alias de collection avec leur source. |
| V09 — Tirage et lieu de fabrication | FAB documente des différences Alpha/Unlimited sur Unmovable et des tirages anglais d'Ira Welcome Deck fabriqués en Belgique puis au Japon. Éditeur : [Welcome to Rathe](https://legacy.fabtcg.com/en/collectors-centre/welcome-rathe/), [Ira Welcome Deck](https://legacy.fabtcg.com/en/collectors-centre/ira-welcome-deck/). | La langue, le marché et le pays de fabrication sont distincts. Une usine inconnue reste inconnue ; elle ne se déduit pas de la langue. |
| V10 — Illustration régionale et sécurité | Monster Reborn Lost Art reprend un dessin auparavant asiatique sur la même fiche Konami. Le sceau de sécurité doré ou argenté dépend des catégories d'édition documentées par Konami. Éditeur : [FAQ Lost Art](https://www.yugioh-card.com/ygo_cms/ygo/all/uploads/2018-Lost-Art-FAQ.pdf), [fiche Konami](https://www.db.yugioh-card.com/yugiohdb/card_search.action?cid=4842&ope=2&request_locale=en), [guide](https://www.yugioh-card.com/en/about/new-to-ygo/). | Séparer dessin, région, tirage et marque de sécurité ; le petit hologramme de sécurité n'est pas la finition de toute la carte. |
| V11 — Matériau et format | Le coffret Pokémon 151 contient un Mew ex métallique distinct de la promo. La collection Pikachu V-UNION contient quatre pièces standard et un jumbo du visuel assemblé. Éditeur : [151](https://press.pokemon.com/en/MEDIA-ALERT-The-Pokemon-Company-International-Launches-151-to-151-Camp), [Pikachu V-UNION](https://www.pokemon.com/uk/pokemon-tcg/product-gallery/celebrations-special-collection-pikachu-v-union). | Matériau, dimensions et rôle du support doivent être descriptibles. Le jumbo réellement distribué est un objet différent d'une image numérique reconstituée. |
| V12 — Signature reproduite ou manuscrite | FFTCG Blissful Eternity distingue une signature imprimée sur Cloud et une signature d'artiste estampée foil sur Sephiroth. La promo Rebecca de Cyberpunk pouvait aussi recevoir un autographe en personne lors d'un événement. Éditeurs : [Square Enix](https://fftcg.square-enix-games.com/en/release/blissful-eternity), [WeirdCo](https://cyberpunktcg.com/blog/rebecca-promo-update). | Un booléen « signé » ne suffit pas. Technique reproduite et attribution appartiennent à la version ; un autographe ajouté appartient à l'exemplaire, avec sa propre provenance. |
| V13 — Deuxième édition dans la même extension | NARUTO Mythos Konoha Shidō 2e édition ajoute un tampon et de nouveaux visuels Secret Variants. Éditeur : [annonce](https://www.narutotcgmythos.com/updates-about-1st-set-2nd-edition). | Ne pas créer automatiquement une nouvelle extension pour un nouveau tirage. Relier le tirage à la sortie et aux versions concernées. |

## 3. Support, côtés, parties de règles et assemblages

| Cas | Fait documenté | Conséquence déduite |
| --- | --- | --- |
| V14 — Plusieurs parties sur un côté | Magic utilise split, Aftermath, Adventure et flip : plusieurs ensembles de caractéristiques partagent un recto ; certains ont une orientation différente. Unhinged comporte même une carte scindée en cinq parties. Éditeur : [historique, partie 1](https://magic.wizards.com/en/news/making-magic/the-history-of-two-in-ones-part-1), [partie 2](https://magic.wizards.com/en/news/making-magic/the-history-of-two-in-ones-part-2), [Unhinged](https://magic.wizards.com/en/news/making-magic/having-un-2004-11-22). | Une partie jouable n'est pas un côté physique. Ne pas limiter les parties de règles à deux ; chaque partie peut avoir nom, coût, type, texte, position et orientation. |
| V15 — Modale et transformable | Depuis le changement de règles expliqué en 2025, une carte Magic recto-verso modale peut aussi se transformer, sous les conditions indiquées. Peter Parker / Amazing Spider-Man en est un exemple papier. Éditeur : [FAQ](https://magic.wizards.com/en/news/mtg-arena/through-the-omenpaths-release-faq), [Spider-Man](https://magic.wizards.com/en/news/making-magic/spider-man-magic-meets-marvel). | « Modale » et « transformable » ne sont pas deux valeurs mutuellement exclusives. Séparer disposition imprimée et propriétés mécaniques. |
| V16 — Deux images, une seule définition de jeu | Les cinq réversibles de Heads I Win, Tails You Lose représentent la même carte fonctionnelle de chaque côté, avec une illustration différente. Éditeur : [Secret Lair](https://magic.wizards.com/en/news/announcements/your-superdrop-super-invite-secret-lairs-second-secretversary-party-2021-11-18). | Deux côtés illustrés n'impliquent ni deux cartes jouables ni deux variantes commercialisées séparément. |
| V17 — Deux identités sur un seul support | FAB High Seas présente Hammerhead SEA084 et Redspine Manta SEA094 sur la même carte recto-verso. Éditeur : [High Seas](https://legacy.fabtcg.com/en/collectors-centre/high-seas/). | Accepter plusieurs références jouables pour un support. Le numéro doit pouvoir être attaché à son côté ou à son rôle. |
| V18 — Plusieurs supports, un résultat de jeu | Magic Meld assemble Bruna et Gisela en Brisela. Pokémon V-UNION utilise quatre pièces distinctes du même V-UNION et LEGEND deux moitiés. Éditeurs : [Eldritch Moon](https://magic.wizards.com/en/news/feature/eldritch-moon-release-notes-2016-07-08), [V-UNION](https://assets.pokemon.com/assets/cms2-sv-se/pdf/trading-card-game/rulebook/par_rulebook_en.pdf), [LEGEND](https://assets.pokemon.com/assets/cms/pdf/tcg/rulebooks/Undaunted_Rulebook.pdf). | Décrire composants, positions et résultat. Bruna et Gisela se jouent séparément, pas chaque pièce V-UNION. Ne pas imposer un nom commun aux composants de tout assemblage ni une définition par support. |
| V19 — Panorama esthétique | Neuf cartes de la Galarian Gallery de Crown Zenith composent une illustration. Éditeur : [annonce](https://press.pokemon.com/en/releases/MEDIA-ALERT-Pokemon-Trading-Card-Game-Crown-Zenith-Expansion-Released-). | Le lien « panorama » est distinct de l'assemblage fonctionnel V18. Il ne crée pas de caractéristiques de jeu communes. |
| V20 — Verso illustré, aide ou jeton | FAB documente des versos de cartes monofaces avec aide, illustration ou croquis sérialisé. Magic publie aussi des supports à jetons/emblèmes recto-verso. Éditeurs : [FAB](https://rules.fabtcg.com/en/trp/04-tournament-materials/), [Strixhaven](https://magic.wizards.com/en/news/feature/collecting-strixhaven-school-mages-2021-03-25). | Le côté porte un rôle : règles, dos commun, aide, illustration, jeton, etc. Le nombre de côtés photographiés ne donne pas le nombre de définitions jouables. |
| V21 — Couche pelable | Le produit Pokémon GO japonais présente un recto déguisé, par exemple en Bidoof, dont la couche autocollante révèle Ditto. Éditeur : [page Pokémon GO](https://www.pokemon-card.com/ex/s10b/index.html). | Le déguisement et les vues avant/après décrivent la version produite. L'état pelé ou intact décrit l'exemplaire. Ne pas créer une seconde carte jouable Bidoof à partir du déguisement. |
| V22 — Effet optique, vues multiples | PSA certifie un Sky-Splitting Deoxys du produit japonais 2004 comme lenticulaire. Observation : [certificat PSA](https://www.psacard.com/cert/125020689/psa). | Plusieurs captures selon l'angle peuvent représenter le même côté. Le certificat ne suffit pas à conclure sur sa légalité ni sur toutes ses vues possibles. |
| V23 — Composants détachables | Unfinity propose des feuilles de stickers ; Amonkhet et Ikoria des compteurs prédécoupés. Éditeur : [Unfinity](https://magic.wizards.com/en/news/feature/unfinity-release-notes-2022-10-07), [compteurs](https://magic.wizards.com/en/news/making-magic/future-magic-2020-07-06). | Le support distribué et les éléments détachables qu'il contient peuvent être liés sans devenir tous des cartes ordinaires de deck. |

## 4. Textes, langues, corrections et admissibilité

| Cas | Fait documenté | Conséquence déduite |
| --- | --- | --- |
| V24 — Texte imprimé retouché, règle inchangée | Lorcana Fabled ajoute le symbole d'encre à Shift 4 de Stitch – Rock Star ; l'éditeur confirme l'identité avec les anciennes versions et promos. Éditeur : [notes Fabled](https://disneylorcana.com/en/news/2025/08/2025-8-release-notes-fabled/). | Conserver les transcriptions propres aux impressions même quand elles partagent la même définition de référence. |
| V25 — Erratum ciblant une icône et une variante | La Beta Iconic Rare de Johnny Silverhand: Never Stop Fighting imprime à tort le tag Sell. Éditeur : [errata Cyberpunk](https://cyberpunktcg.com/errata). | Une correction peut viser un symbole, un coût ou une seule impression. Ne pas écraser indistinctement les textes et caractéristiques imprimés de toutes les versions. |
| V26 — Texte volontairement absent | Rebecca est une promo sans texte de Cyberpunk. Magic propose Sothera, the Supervoid en Singularity Foil sans texte de règles. Éditeurs : [Rebecca](https://cyberpunktcg.com/blog/rebecca-promo-update), [Edge of Eternities](https://magic.wizards.com/en/news/feature/collecting-edge-of-eternities). | « Sans texte imprimé », « transcription inconnue » et « aucun effet » sont trois états différents. La fiche peut afficher les règles de référence et préciser ce que porte le support. |
| V27 — Langue du produit différente de la carte | Les Collector Boosters Strixhaven de plusieurs langues peuvent contenir des cartes à illustration japonaise imprimées en japonais. Le One Ring sérialisé utilise le noir parler en écriture tengwar. Éditeur : [Strixhaven](https://magic.wizards.com/en/news/feature/collecting-strixhaven-school-mages-2021-03-25), [Le Seigneur des Anneaux](https://magic.wizards.com/en/news/feature/collecting-the-lord-of-the-rings-tales-of-middle-earth). | Distinguer langue du produit, langue imprimée, écriture et langue d'interface. Une carte sans texte ne reçoit pas arbitrairement la langue de l'interface. |
| V28 — Erreur répétée et version corrigée | PSA documente Zapdos holo de **Fossil** avec foil corrigé/non corrigé, les holos de **Jungle** sans symbole et Dark Dragonite **Team Rocket nº 5** sans holo, distinct du nº 22 non-holo. Observation : [guide PSA](https://www.psacard.com/info/tcg/pokemon-error-guide). | Une erreur de tirage attestée peut justifier une variante de catalogue, reliée à sa correction. Une classification de grader ne prouve pas à elle seule une règle officielle de jeu. |
| V29 — Anomalie propre à l'exemplaire | CGC distingue notamment les erreurs de coupe, de sertissage et de texture sur les objets examinés. Observation : [guide CGC](https://www.cgcgrading.com/news/articles/error-card-types-7BTxQvTdkDljvlD4xAGVoR/). | Enregistrer défaut, photographies et certificat sur l'exemplaire. Ne pas créer automatiquement une variante publique pour chaque défaut isolé ou altération manuelle. |
| V30 — Objet officiel et admissibilité distincts | Les cartes Magic 30th Anniversary ont un dos spécial et ne sont pas autorisées dans les événements sanctionnés. Les decks Pokémon World Championships sont des répliques pour le jeu hors tournoi. Éditeurs : [Magic](https://magic.wizards.com/en/news/announcements/celebrate-30-years-magic-gathering-30th-anniversary-edition-2022-10-04), [Pokémon](https://www.pokemon.com/uk/pokemon-tcg/product-gallery/2025-pokemon-tcg-world-championships-decks). | L'authenticité éditoriale, la catégorie d'objet et l'autorisation dans un contexte de jeu sont indépendantes. Ne pas déduire la légalité de l'apparence. |
| V31 — Verso atypique utilisable sous conditions | La FAQ japonaise traite Ancient Mew 1999/2019 comme la même carte, avec un nom de jeu de référence et des conditions de protège-cartes pour son verso spécial. Éditeur : [annonce](https://www.pokemon-card.com/info/0100/01000524_001893.html), [FAQ](https://www.pokemon-card.com/rules/faq/search.php?freeword=%E5%8F%A4%E4%BB%A3%E3%83%9F%E3%83%A5%E3%82%A6). | Conserver le périmètre japonais et les conditions ; ne pas extrapoler une autorisation mondiale. « Verso spécial = interdit » serait une fausse règle universelle. |

## 5. Distribution, quantités et exemplaires

| Cas | Fait documenté | Conséquence déduite |
| --- | --- | --- |
| V32 — Produit contenant plusieurs variantes | L'ETB Pokémon Center 151 inclut deux promos Snorlax, dont une estampillée du logo. Éditeur : [annonce 151](https://press.pokemon.com/en/MEDIA-ALERT-The-Pokemon-Company-International-Launches-151-to-151-Camp). | Un produit peut contenir plusieurs versions de la même carte. Le produit n'est pas un identifiant de variante. |
| V33 — Une impression distribuée par plusieurs canaux | La même promo Rebecca était prévue pour plusieurs conventions et un événement virtuel. Éditeur : [annonce WeirdCo](https://cyberpunktcg.com/blog/rebecca-promo-update). | Une version peut être liée à plusieurs distributions, événements ou marchés. Ne pas créer une variante par canal sans différence matérielle documentée. |
| V34 — Sérialisation à portée précise | NARUTO annonce des quantités Gold par carte et langue. Riftbound T1 distingue quantité de coffrets par langue et série individuelle de chaque champion. Éditeurs : [NARUTO](https://www.narutotcgmythos.com/introducing-the-second-gold-card), [Riftbound](https://playriftbound.com/en-us/news/announcements/the-riftbound-x-t1-2025-worlds-champion-collection/). | Le dénominateur doit préciser sa portée : carte, traitement, langue, produit. Une quantité annoncée n'est pas le nombre d'exemplaires survivants ou possédés. |
| V35 — Numéro réutilisé lors d'un remplacement | SWU prévoit le remplacement de cartes Propaganda concernées avec le même numéro de série, éventuellement dans l'autre teinte d'or. Des cartes différentes portent aussi le même numéro individuel. Éditeur : [programme officiel](https://starwarsunlimited.com/support). | Le numéro de série n'est ni une clé globale ni une identité immuable du support physique. Préserver le lien de remplacement si l'historique des exemplaires est un jour géré. |
| V36 — Unique jouable et réimpressions physiques | Le support Altered de mai 2025 décrit des QR enfants pour les nouvelles impressions, sans nouvelle propriété numérique. Éditeur, **historique** : [documentation POD](https://support.altered.gg/hc/en-us/articles/26993689977362-QRcodes-ownership-and-print-on-demand). | Une définition unique peut avoir plusieurs copies. Un nouveau QR individuel ne crée pas à lui seul une variante de catalogue ; celle-ci exige une différence de production documentée. Définition, identifiant de copie et droit numérique restent distincts. |
| V37 — Évolution du rôle du QR | L'annonce Altered du 31 août 2026 décrit le service indépendant Forgefire : ses QR ne donnent pas de propriété numérique ; certains packs dans une autre langue incluent une unique anglaise. Éditeur : [annonce actuelle de l'archive](https://www.altered.gg/fr-fr/news/legacy-POD-is-available/). | Dater la sémantique d'un identifiant externe. Ne pas appliquer le fonctionnement historique de V36 à ces impressions. Distinguer aussi éditions d'origine et futures initiatives communautaires. |
| V38 — Sorties régionales recomposées | Le Japon publie Pokémon Card 151 SV2a ; la gamme chinoise Collect 151 organise plusieurs vagues avec leurs assortiments. Éditeurs : [Japon](https://www.pokemon-card.com/ex/sv2a/index.html), [Chine](https://www.pokemon.cn/tcg/product/15486.html). | Une famille commerciale partagée n'implique pas une composition de cartes identique. Les relations entre sorties régionales doivent être explicites. |

## 6. Vérifications d'extensibilité hors des douze jeux

X01 à X03 ne sont pas des critères de livraison de la première version. Ils
vérifient seulement que les choix du socle n'interdisent pas une extension future.

| Cas | Fait documenté | Conséquence déduite |
| --- | --- | --- |
| X01 — Variation produite pour un deck | KeyForge attribue des bonus imprimés à des cartes pendant la génération du deck. Éditeur : [règles 18.2, entrée Enhance](https://keyforging.com/wp-content/uploads/2025/08/KeyForge-Master-Rulebook-v18-2.pdf). | Une variation mécanique peut être issue d'une génération, sans être une nouvelle référence standard d'extension. Un futur profil peut conserver l'origine deck et la définition résultante. |
| X02 — Clone officiel d'un objet unique | KeyForge propose des clones de decks avec marquage au recto et différences au verso ; leur langue peut différer de l'original. Éditeur : [Deck Clones](https://keyforging.com/deck-clones/). | Une identité générée n'implique pas un support physique unique. Les liens original/clone et les attributs de fabrication restent distincts. |
| X03 — Plusieurs coûts et blocs sur un côté | Paildramon BT16-025 de Digimon a un coût de pose, des conditions de digivolution, un coût DNA conditionnel, deux couleurs et un effet hérité distinct. Éditeur : [base Bandai](https://world.digimoncard.com/cards/?free=BT16-025&search=true). | Un seul entier « coût » et un seul champ « effet » seraient insuffisants. L'empilement pendant la partie ne devient pas un assemblage de fabrication. |

Pour X01, le PDF complet dépasse la limite de lecture du navigateur de recherche ;
l'entrée Enhance a été vérifiée dans le texte indexé de la source officielle.
Il ne s'agit pas d'une vérification de tout le règlement.

## 7. Responsabilités que la future conception doit séparer

Ces responsabilités ne prescrivent pas une table chacune. Les noms définitifs,
les cardinalités et les contraintes feront partie du document de conception.

| Responsabilité | Contenu attendu |
| --- | --- |
| Famille et relations de jeu | Personnage, rapprochements, noms de jeu interchangeables attestés, réimpressions fonctionnelles ; aucun regroupement automatique sur le seul nom. Les titres promotionnels restent sur l'impression. |
| Définition jouable et ses parties | Caractéristiques, coûts, types, effets ordonnés, nom de référence, profil propre au TCG, versions de règles si nécessaires. |
| Version de catalogue produite | Références imprimées, rattachement éditorial, langue/écriture, texte réellement imprimé, dessin, rareté, traitements, tirage, matériau et format. |
| Composition physique et médias | Côtés, rôle de chaque côté, placement des parties, couches, vues, assemblages et panoramas ; liens typés plutôt qu'un booléen double-face. |
| Distribution | Produits, promotions, événements, marchés, dates et canaux attestés ; relation potentiellement multiple avec les versions. |
| Exemplaire individuel, ultérieurement | Numéro de série individuel, état, pelage, autographe, défaut, grading, remplacement et provenance de possession. |
| Sources et portée des informations | URL, organisme, date de consultation, objet visé, langue/marché/période, niveau de preuve et éventuel désaccord entre sources. |

Une version physique peut représenter plusieurs définitions ou parties, et une
définition peut nécessiter plusieurs supports. Une chaîne rigide
« carte → extension → variante → deux images » ne suffit donc pas.

La variante visible dans l'administration devrait décrire une **combinaison
réellement attestée**. Exemple conceptuel : langue + illustration + finition +
motif + tampon + tirage. La base ne doit pas générer toutes les combinaisons
possibles : l'existence d'un dessin foil ne prouve pas celle de son équivalent
non-foil, ni celle de ce dessin dans chaque langue.

## 8. Garde-fous pour le schéma et les formulaires

1. Utiliser des identifiants internes stables. Définir les règles d'unicité selon
   les identifiants officiels réellement garantis par le jeu et la source.
2. Ne pas rendre exclusives des propriétés qui peuvent coexister : foil et
   illustration alternative, présentation modale et capacité de transformation.
3. Employer des vocabulaires contrôlés extensibles, propres au jeu lorsque
   nécessaire. Un nouveau nom commercial de foil ne doit pas exiger une migration.
4. Ne pas imposer que la rareté ait le même effet sur l'identité dans tous les jeux.
   Un nom de rareté ne constitue pas une preuve de quantité produite.
5. Distinguer absence, non-applicabilité, information inconnue et zéro réel. Les
   numéros et valeurs symboliques ne doivent pas être convertis en entiers.
6. Séparer texte imprimé, texte de référence corrigé, texte d'ambiance et lore
   éditorial. Les points de lore Lorcana restent une statistique de jeu.
7. Conserver des blocs typés et ordonnés : attaque, aptitude, effet Pendule,
   Trigger, effet hérité, etc. Un profil par TCG valide les champs et leurs unités.
   La fiche décrit les règles ; elle n'exécute pas une partie.
8. Laisser les langues d'interface et d'impression indépendantes. Prévoir une
   extension vers plusieurs langues imprimées sans inventer dès maintenant des
   exemples bilingues non vérifiés.
9. Distinguer côté physique, partie de règles et image. Plusieurs vues, une image
   assemblée ou une capture lenticulaire ne multiplient pas les cartes du catalogue.
10. Ne pas déduire la source d'une carte du préfixe de son numéro. Ne pas confondre
    réimpression matériellement différente et réapprovisionnement du même produit.
11. Une observation isolée n'établit pas un tirage récurrent. État et anomalie
    d'exemplaire restent séparés des variantes éditoriales attestées.
12. Ne pas imposer l'unicité globale du numéro de série. Si une collection arrive
    plus tard, ses clés internes survivront aux remplacements et changements d'état.
13. Décrire provenance et droits éventuels des images indépendamment de la source
    des données. Un lien consultable n'est pas une autorisation de redistribution.
14. Garder la légalité par contexte et date en dehors d'un booléen global déduit
    de la carte. Cette recherche ne demande pas de construire un moteur de légalité.
15. Garder les relations entre jeux interdites là où elles doivent l'être. Une
    anomalie de fabrication ne doit pas contourner l'intégrité du catalogue.
16. Ne pas faire saisir du JSON libre aux administrateurs pour les cas usuels.
    Les profils techniques doivent alimenter des champs compréhensibles et validés.

## 9. Scénarios à vérifier avant de considérer le modèle comme adapté

La première matrice décrit les comportements de catalogue à démontrer par des
exemples ou des tests utiles lors de l'implémentation. La seconde sert seulement à
éviter des incompatibilités futures : elle ne demande ni formulaire ni stockage
des collections personnelles. Aucun de ces tests applicatifs n'a encore été
écrit ou exécuté dans cette phase de recherche.

### Catalogue et fiches de la première version

| Scénario | Résultat attendu |
| --- | --- |
| Même carte, même numéro, normal et reverse | Deux versions sélectionnables ; caractéristiques de référence partagées. |
| Gum-Gum Giant OP09-078 R et SP CARD, même langue et même PRB-02 | Deux versions acceptées malgré la même combinaison produit/langue/numéro ; aucune contrainte SQL erronée sur cette combinaison. |
| Deux Tepig portant le même nom | Deux définitions ; aucune fusion automatique. |
| Wounded Bull rouge, jaune et bleu, chacun avec finitions attestées | Trois définitions ; les finitions ne changent pas leurs pitchs ni leurs puissances. |
| Même texte fonctionnel, noms distincts sans équivalence officielle | Deux identités conservées. |
| Impression à titre promotionnel, puis cartes à noms interchangeables | Le premier est un titre d'impression ; les seconds sont des noms de jeu reliés par une équivalence attestée. |
| Carte scindée en plusieurs parties | Une impression ; plusieurs blocs avec leurs caractéristiques et positions. |
| Réversible cosmétique | Un support, deux côtés illustrés, même définition de jeu. |
| Hammerhead / Redspine Manta | Un support, deux références et deux côtés liés aux bonnes caractéristiques. |
| Meld, V-UNION, panorama et jumbo | Catégories, rôles et groupes de composants compatibles distingués ; aucune obligation de nom commun pour Meld ni résultat de jeu inventé pour le panorama. |
| Carte modale capable de se transformer | Les deux propriétés peuvent être enregistrées simultanément. |
| Ditto avec vues avant et après retrait de la couche | Même version produite ; déguisement documenté et définition jouable Ditto, sans gestion de l'état d'un exemplaire possédé. |
| Deoxys photographié sous plusieurs angles | Plusieurs médias pour un même côté ; pas de variantes supplémentaires déduites. |
| Promo sans texte avec règles connues | Règles affichables ; absence volontaire de texte imprimé conservée. |
| Erratum ciblant une seule icône de la Beta Iconic Rare | Version erronée identifiable ; autres transcriptions intactes. |
| Dark Dragonite nº 5 sans holo | Erreur répétée sourcée et distincte de la version normale ; aucun formulaire de défaut d'exemplaire requis. |
| Promo distribuée lors de plusieurs événements | Une version liée à plusieurs distributions. |
| Produit multilingue avec une carte dans une autre langue | Carte rattachée sans imposer l'égalité de langue avec le produit. |
| Unique Altered déclinée en plusieurs impressions | Définition propre conservée ; aucun compte de propriété numérique ni enregistrement de QR individuel requis. |
| Carte-ressource sans numéro imprimé | Enregistrement possible, URL stable et tri explicite. |
| Nouvelle finition documentée | Ajout au vocabulaire et à une combinaison attestée sans créer de champ SQL spécifique. |
| Changement FR/EN de l'interface | La langue de la carte sélectionnée et ses caractéristiques restent identiques. |

### Compatibilité avec une future gestion d'exemplaires — hors livraison V1

| Scénario futur | Liberté que le socle doit préserver |
| --- | --- |
| Ditto possédé intact puis pelé | L'état de cette copie pourrait changer sans créer une nouvelle variante de catalogue. |
| Défaut de coupe ou autographe ajouté | Les données pourraient être liées à une copie sans modifier la fiche commune ni affecter toutes les autres copies. |
| Deux cartes portant `002`, puis remplacement de l'une | Les copies pourraient avoir des clés distinctes et un historique de remplacement malgré un numéro partagé. |
| Nouvelle impression Altered avec un QR individuel | La copie pourrait être liée à la définition existante ; la fonction du QR dépendrait du service et de la période. |
| Deck généré ou clone KeyForge | Une future intégration pourrait porter l'origine générée et le lien de clone sans assimiler une définition à un seul support. |

## 10. Limites et décision recommandée

La recherche couvre les familles structurelles ci-dessus, pas chaque déclinaison
commerciale ou erreur jamais produite. Les tirages non documentés, prototypes,
promos locales inédites et pièces uniques demandent une preuve au moment de leur
ajout. Aucune impression réellement bilingue n'a été suffisamment établie dans
les sources retenues ; ce cas reste une possibilité d'extension, pas un fait
affirmé. Le lenticulaire est attesté par un certificat, sans conclusion générale
sur son admissibilité. La taille de certains PDF limite leur examen intégral.

Une future prise en charge de cartes exclusivement numériques demanderait un
périmètre explicite de plateforme et d'historique des règles ; elle ne doit pas
être confondue avec une réimpression papier ou une image alternative.

La recommandation reste un socle relationnel commun et des profils validés par
TCG, avec une séparation plus précise de la définition jouable, de la version
produite, de la composition physique et de l'exemplaire. Le schéma détaillé devra
démontrer les scénarios ci-dessus, sans imposer une table dédiée à chaque terme
marketing ni stocker toute la fiche dans un JSON opaque.

La première version demandée reste : saisie Filament, fiches publiques, images et
petit jeu de cartes d'exemple. Cette recherche ne déclenche ni import massif,
gestion de collections personnelles, moteur de jeu, ajout de TCG, ni changement de
base. La branche `codex/card-catalogue-and-variants` reste non fusionnée.
