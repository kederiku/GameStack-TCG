# Cartes réelles du catalogue

Le manifeste v1 du 1er décembre 2026 contient **600 impressions physiques, 50 pour chacun des douze jeux**, et 602 faces. Delver of Secrets / Insectile Aberration et le leader Luke Skywalker « Ami Fidèle » ont chacun deux faces et comptent chacun pour une impression. Les variantes d’illustration, de finition et de langue comptent pour des impressions distinctes lorsque la source établit le tirage. Les 23 exemples du lot de démonstration sont indépendants.

`../cards-real.php` assemble les tableaux par jeu. Chaque impression indique l’édition parente, son identifiant externe de tirage, son numéro tel qu’il apparaît sur la carte et les preuves de ses observations imprimées. Les définitions mécaniques peuvent être communes à plusieurs tirages. Les instantanés gardent la langue, les valeurs et les symboles de la face observée. La source et la portée de chaque fait figurent dans les tableaux. Les sources communautaires servent d’archives ou d’observations et sont identifiées avec leur nom.

`media.php` fixe l’URL, le SHA-256, la taille, le format réel, les dimensions, le crédit et la provenance de chaque face. Des finitions attestées distinctes peuvent partager les mêmes octets. `coverage.php` donne le compte par langue ainsi que le motif et la preuve de chaque inclusion ou lacune.

## Couverture des langues physiques

| Jeu | FR | EN | Autres impressions | Faces |
| --- | ---: | ---: | --- | ---: |
| Altered | 20 | 20 | DE 4, ES 3, IT 3 | 50 |
| Cyberpunk TCG | 25 | 25 | — | 50 |
| Final Fantasy TCG | 20 | 20 | DE 2, ES 2, IT 2, JA 2, zh-Hans 2 | 50 |
| Flesh and Blood | 20 | 20 | DE 3, ES 2, IT 3, JA 2 | 50 |
| Disney Lorcana | 20 | 20 | DE 3, IT 3, JA 3, zh-Hans 1 | 50 |
| Magic | 20 | 20 | JA 2, DE 1, ES 1, IT 1, KO 1, PT 1, RU 1, zh-Hans 1, zh-Hant 1 | 51 |
| Naruto Mythos | 24 | 24 | ES 2 | 50 |
| ONE PIECE | 20 | 20 | JA 4, KO 3, zh-Hans 3 | 50 |
| Pokémon | 18 | 18 | DE, ES, es-419, ID, IT, JA, KO, NL, PL, PT, RU, TH, zh-Hans et zh-Hant, une de chaque | 50 |
| Riftbound | 20 | 20 | KO 3, zh-Hans 4, zh-Hant 3 | 50 |
| Star Wars: Unlimited | 20 | 20 | DE 4, ES 3, IT 3 | 51 |
| Yu-Gi-Oh! | 23 | 24 | DE 1, JA 1, KO 1 | 50 |
| **Total** | **250** | **251** | **99** | **602** |

Toutes les 16 langues du référentiel sont représentées. Les éditions suivantes sont attestées mais insuffisamment documentées pour renseigner une impression avec son visuel et son texte exacts.

- **Yu-Gi-Oh!** ES, IT, PT, zh-Hans et zh-Hant sont attestés. Le relevé n’a pas réuni un visuel du tirage et le texte imprimé complet pour ces langues. [Politique de tournoi KDE-E, cartes TCG et OCG](https://img.yugioh-card.com/eu/wp-content/uploads/2025/09/Official-KDE-E-Yu-Gi-Oh-TRADING-CARD-GAME-Tournament-Policy-Version-2.5.pdf#page=56) · [Konami, tournoi de Taipei et cartes en chinois traditionnel](https://www.yugioh-card.com/asia/event/yot-taipei-2026/)
- **Lorcana** Le jeu d’initiation *Preludio* atteste l’espagnol. Les photographies consultées ne permettaient pas de vérifier une face complète avec tous ses caractères et crédits. [Produit distribué en espagnol](https://tcgfactory.com/es/distribucion/preludio-espanol-disney-lorcana-tcg.html) · [Photographies de la boîte ouverte](https://lorcana-esp.com/descubriendo-lorcanapreludio-lorcana-en-espanol/)
- **Naruto Mythos** La promotion italienne du manga est attestée. Le visuel documente la carte avec la couverture du manga et la galerie officielle IT sert des faces EN. Les deux promotions ES retenues ont des visuels en espagnol et des identifiants distincts malgré le même numéro. [Produit italien](https://dnacards.it/prodotto/naruto-color-new-edition-vol-20-carta-promo-naruto-mythos-tcg-it/) · [Galerie Cicaboom ES](https://www.narutotcgmythos.com/es/galeria)
- **Magic** La matrice indique les promotions isolées en arabe, grec ancien, hébreu, latin et sanskrit, hors des éditions commerciales de ce lot. L’alphabet phyrexian est fictionnel. [Historique des langues imprimées de Wizards](https://magic.wizards.com/en/news/making-magic/25-more-random-things-about-magic-2016-06-20)

## Sources des impressions et des faces

| Jeu | Provenance |
| --- | --- |
| Altered | Archives Equinox pour les faces FR et EN. Altered Re:Union / Altered Core conserve les faces DE, ES et IT. Les règles et textes de référence proviennent du dépôt communautaire archivant les fiches localisées. [Archives de l’impression à la demande](https://www.altered.gg/en-us/news/legacy-POD-is-available/) · [Données Altered Community](https://github.com/Altered-Community/databases) |
| Cyberpunk TCG | WeirdCo publie les identités Retail EN et FR. La route publique de visuel par UUID évite les URLs de livraison temporaires. Couleur et Sell Tag proviennent du tirage observé et possèdent chacun leur champ. Le libellé de couleur est le terme de référence du fournisseur pour le signe visuel. [Galerie WeirdCo](https://cyberpunktcg.com/cards) · [Règles complètes](https://cyberpunktcg.com/comprehensive-rules) |
| Final Fantasy TCG | Les faces JA et zh-Hans viennent de Square Enix. Les scans occidentaux et leurs fiches viennent de KupoDB, projet communautaire. La sélection croise le numéro et le contenu du visuel avec la langue de la fiche. [Galerie Square Enix](https://fftcg.square-enix-games.com/en/card-browser) · [KupoDB](https://kupodb.com/docs) |
| Flesh and Blood | Card Vault de Legend Story Studios relie les véritables `print_id` aux faces et aux finitions. Les mentions Rainbow Foil et Cold Foil sont documentées même quand les rendus statiques se ressemblent. [Card Vault](https://cardvault.fabtcg.com/) · [Conditions d’utilisation des actifs](https://legacy.fabtcg.com/en/resources/terms-use-licensed-assets/) |
| Disney Lorcana | LorcanaJSON est une source communautaire de données occidentales. TCG Online et CardAround fournissent des faces localisées, Takara Tomy les images JA et Panda Online le tirage zh-Hans 208/204. La face FR 208/204 imprime « Mickey Mouse » avec son sous-titre et ses effets en français. Ravensburger atteste la finition Inkwash des Enchantées du Premier Chapitre. [LorcanaJSON](https://github.com/LorcanaJSON/LorcanaJSON) · [Face FR 208/204](https://cardaround.fr/encyclopedie/lorcana/impressions/lc-0208) · [Finition Enchantée](https://disneylorcana.com/en/news/2023/08/enchanted-reveal/) · [Galerie Takara Tomy](https://www.takaratomy.co.jp/products/disneylorcana/cardlist/) · [Conditions Ravensburger](https://www.disneylorcana.com/en-US/legal-notice) · [Conditions de TCG Online](https://web.tcg.online/terms-of-service) |
| Magic | Scryfall fournit les impressions, les deux textes et les médias. Les notes de Wizards renseignent les règles. Les numéros 0227 et 0429 de Llanowar Elves et les deux illustrateurs restent distincts. [Scryfall](https://scryfall.com/docs/api) · [Notes Fondations](https://magic.wizards.com/en/news/feature/foundations-release-notes) |
| Naruto Mythos | Galerie et widget publics Cicaboom. Les faces de Konoha Shidō et des promotions conservent leur filigrane SAMPLE. Les images et les guides servent à vérifier les suffixes et repères que la galerie encode différemment. [Guide Cicaboom](https://www.narutotcgmythos.com/fr/guide-de-collection) · [Galerie](https://www.narutotcgmythos.com/fr/galerie) |
| ONE PIECE | Galeries Bandai FR, EN et JA et images OPK-01 du distributeur coréen. Les faces OPC-01 viennent de Bandai Chine, repérées via les données communautaires Koala Kollect. Les filigranes éditeur sont conservés. [Bandai FR](https://fr.onepiece-cardgame.com/cardlist/?series=622109) · [OPK-01](https://www.onepiece-cardgame.kr/products/view.do?brdno=481) · [OPC-01](https://www.onepiece-cardgame.cn/products/detail?id=17&type=1) · [Koala Kollect](https://github.com/hotavocado/koala-kollect-data) |
| Pokémon | TCGdex et CardCorpus documentent les impressions et les langues. Les textes manquants de quelques faces FR, NL, PL, RU et asiatiques ont été comparés aux scans. Les exports CardCorpus distinguent les données compilées des images d’éditeurs. [TCGdex](https://www.tcgdex.dev/) · [CardCorpus et attribution](https://www.cardcorpus.com/docs/download) |
| Riftbound | OpenRift fournit les visuels et les UUID indépendants des finitions. Les avis de Riot établissent les corrections de règles. La dernière formulation de Disintegrate et d’Unforgiven reste disponible dans la définition, et chaque observation garde le texte de la face correspondante. [OpenRift](https://openrift.app/developers) · [Errata Origins](https://playriftbound.com/en-us/news/rules-and-releases/riftbound-origins-card-errata/) |
| Star Wars: Unlimited | Fantasy Flight Games et la base communautaire SWU-DB fournissent les faces et le texte. Le tirage Hyperspace 317 de Luke Skywalker garde son numéro sans dénominateur, le standard 051 garde 252. [SWU-DB](https://www.swu-db.com/api) · [Variantes FFG](https://starwarsunlimited.com/articles/boosting-ahead-of-release) · [Conditions FFG](https://starwarsunlimited.com/terms-of-use) |
| Yu-Gi-Oh! | Neuron et les catalogues communautaires TCGCSV, CodexYGO, YGOResources et OTK-Expert contribuent à identifier les cartes et leurs langues. Les visuels correspondent au numéro complet et au tirage, contrôlés auprès de TCGplayer, OTK-Expert ou des détaillants cités dans les entrées. [TCGCSV](https://tcgcsv.com/docs) · [Conditions de TCGplayer](https://help.tcgplayer.com/hc/en-us/articles/360061115874-TCGplayer-API-Terms-Conditions) · [Galerie OTK-Expert](https://www.otk-expert.fr/yugioh/editions/Explosion-de-l-Aile-des-Tenebres/) |

Les faces servent à la vérification et au chargement local dans le cache privé. Les dispositions d’accès et de réutilisation varient par fournisseur. L’accès public ou la licence d’un export communautaire ne confère pas de droits de redistribution sur les images ou textes des éditeurs.

## Rattachements au catalogue

Les 80 tuples jeu, catalogue, extension et langue sont résolus par le catalogue de référence. Les 23 rattachements ajoutés ont leur preuve dans `../tcg-sources.php`. L’édition chinoise du booster ONE PIECE OPC-01 garde novembre 2022. Le 18 novembre date un erratum. La sortie en chinois simplifié de *Collection 151: Journey* est corrigée au 17 janvier 2025 d’après l’annonce de Pokémon Chine. Le *Basis Set* NL garde février 2000 et *Древние Истоки* RU l’année 2016, selon CardCorpus. Les dates publiées pour *Tajemne Skarby* PL divergent. L’édition est attestée par ses cartes, sa date reste indéterminée. La fenêtre Interocio du 13 au 15 mars 2026 concerne une seule des deux promotions ES de Konoha Shidō. [Annonce Pokémon Chine](https://www.pokemon.cn/tcg/product/15573.html) · [CardCorpus PL](https://pokemon.cardcorpus.com/v1/sets/polish/mysterious-treasures.json) · [Chronologie de distribution PL](https://bulbapedia.bulbagarden.net/wiki/Pokemon_in_Poland) · [Dates Interocio de Cicaboom](https://www.narutotcgmythos.com/es/eventos)

## Vérification

La suite `make test ARGS='--filter="RealCardManifestTest|CardRealSeederTest|TcgCatalogSeederTest"'` contrôle le registre complet, des données littérales vérifiées sur les tirages, la résolution des éditions et l’import des 600 impressions sur la base de test dédiée. Elle charge des PNG générés pour le test et interdit les appels aux sites tiers. Le cache réel se prépare séparément avec `make prepare-cards-real` et se vérifie par format, dimensions, longueur et empreinte avant `make seed-cards-real`.
