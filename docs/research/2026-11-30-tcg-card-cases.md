# Fiches de cartes multi-TCG : cas documentés

Recherche du 30 novembre 2026. Les exemples ci-dessous proviennent de sources
officielles. Ils servent à définir les cas que le modèle doit représenter ; ce
document ne constitue ni un import exhaustif des cartes ni un moteur de règles.

Une [recherche approfondie sur les variantes](2026-11-30-tcg-card-variants-deep-dive.md)
complète cet inventaire : 38 cas dans les jeux actuels, trois vérifications
d'extensibilité, niveaux de preuve et scénarios de validation. Elle précise
notamment la séparation entre support physique, partie de règles et image,
les remplacements sérialisés et l'évolution du service d'impression Altered.

Périmètre utilisateur : les douze jeux du catalogue actuel, administration des
cartes et variantes, fiches publiques, images et petit jeu d’exemples pour tester.
La saisie dans l’administration avec exemples a été confirmée. La branche
`codex/card-catalogue-and-variants` doit rester non fusionnée pour les essais.

## Cas par jeu

| Jeu                 | Faits vérifiés                                                                                                                                                                                                                                                              | Conséquence pour le modèle                                                                                                                                                        |
| ------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Pokémon             | Tepig 15/114 et 16/114 de Black & White ont des PV et attaques différents. Charizard ex d’Obsidian Flames a plusieurs illustrations/raretés aux numéros 125, 215, 223 et 228. La checklist XY distingue standard et parallèle au même numéro.                               | Le nom n’identifie pas une carte jouable. Une carte peut avoir plusieurs numéros dans un set ; un numéro peut avoir plusieurs variantes. Le numéro peut dépasser le dénominateur. |
| Magic               | Les titans Eldrazi de Modern Horizons 3 ont des traitements non-foil, foil et sérialisés. Bruna et Gisela possèdent chacune une moitié du verso assemblé Brisela. Unstable comporte des variantes partageant un numéro mais pas nécessairement les mêmes textes.            | Séparer identité de jeu, impression, traitement, faces et assemblage. Aucune unicité universelle fondée sur le numéro.                                                            |
| Yu-Gi-Oh!           | Blue-Eyes White Dragon RA03-EN079 existe en Platinum Secret Rare et Quarter Century Secret Rare. Harpie Lady 1 et 2 ont des effets distincts malgré leur nom traité par les règles. Les Pendules ont plusieurs blocs d’effets sur une face.                                 | La rareté dépend de la version imprimée. Le regroupement par nom de jeu n’est pas une fusion de fiches. Une face peut contenir plusieurs blocs.                                   |
| Disney Lorcana      | Elsa possède plusieurs versions nommées dans The First Chapter. Spirit of Winter existe en standard et en Enchanted 207/204 avec les mêmes caractéristiques de jeu. Le lore est aussi une valeur de jeu.                                                                    | Conserver nom complet et sous-titre. Distinguer points de lore et texte d’ambiance. L’encrage, la volonté et la force ont des champs propres.                                     |
| ONE PIECE           | Nami OP01-016 existe en standard et Parallel dans Romance Dawn, et réapparaît dans d’autres produits avec le même numéro. Les catégories et symboles de bloc varient selon l’impression.                                                                                    | Le préfixe d’un numéro ne suffit pas à déterminer le produit qui contient la carte. Le coût, la vie, la puissance, le compteur et le Trigger sont distincts.                      |
| Flesh and Blood     | Wounded Bull rouge/jaune/bleu a des pitchs et puissances différents ; chaque version peut exister en Normal et Rainbow Foil. High Seas publie Hammerhead SEA084 / Redspine Manta SEA094 sur un même support recto-verso. Des cartes scindées ont deux parties sur une face. | Une couleur de pitch peut changer l’identité de jeu. Plusieurs références jouables et numéros peuvent partager un support physique. Ne pas confondre face et partie de règles.    |
| FINAL FANTASY TCG   | Legacy Collection propose des versions Normal, Premium et Premium full art des mêmes cartes. Cloud peut porter PR-021/1-182L. Zack 22-112R combine un coût CP, une exigence élémentaire et un coût Limit Break.                                                             | Identifiants multiples avec rôles distincts ; coûts composites. Les traitements, signatures et textes imprimés appartiennent à l’impression.                                      |
| Star Wars Unlimited | Hyperspace change la présentation et peut se combiner avec foil ; Showcase ajoute une présentation particulière aux leaders. Les leaders sont recto-verso et les bases communes peuvent avoir un jeton au dos.                                                              | Les dimensions de variante se combinent sans être synonymes. Le verso peut représenter un autre objet de jeu. Aspects, arène, traits, puissance et PV restent distincts.          |
| Altered             | Les versions communes, rares et uniques d’une famille peuvent changer les statistiques, coûts, effets et faction. Les uniques ont une référence générée propre.                                                                                                             | Une variante mécanique doit posséder ses propres caractéristiques, pas seulement une autre image. Le regroupement en famille reste séparé de l’identité jouable.                  |
| Riftbound           | Des alt arts ont un suffixe `a`. Les Overnumbers dépassent le décompte du set et certaines variantes portent une signature imprimée. Les errata distinguent coûts d’énergie et de Power.                                                                                    | Numéro en texte, traitement indépendant, coûts structurés. Le Power utilisé comme ressource ne doit pas devenir une puissance de combat générique.                                |
| NARUTO Mythos       | Le guide distingue Normal, FullArt, Holo et plusieurs traitements. La FAQ traite comme une même carte les alternatives ayant le même numéro et la même extension. Des tirages et cartes sérialisées existent.                                                               | Séparer règle d’identité propre au jeu, illustration, finition, tirage et sérialisation. Conserver l’ordre des effets Main, Upgrade et Ambush.                                    |
| Cyberpunk TCG       | Floor It a plusieurs impressions, dont Retail 132, Beta β132 et starter 019, en anglais ou français. Sa fiche distingue coût et RAM et affiche le texte officiel courant. Les promos peuvent être sans texte.                                                               | Un même contenu jouable peut traverser produits, codes, langues et tirages. Le texte absent d’une impression ne signifie pas que la carte n’a pas d’effet.                        |

## Sources primaires

### Pokémon

- [Card-Dex Black & White](https://assets.pokemon.com/assets/cms/pdf/tcg/carddex/black_white.pdf) : Tepig et Pignite de même nom aux caractéristiques différentes.
- [Checklist Obsidian Flames](https://assets.pokemon.com/assets/cms2-en-uk/pdf/trading-card-game/checklist/obf_web_cardlist_en.pdf) et [Charizard ex 223](https://www.pokemon.com/us/pokemon-tcg/pokemon-cards/series/sv03/223).
- [Checklist XY](https://assets.pokemon.com/assets/cms2/pdf/trading-card-game/checklist/xy1_web_cardlist_en.pdf) : versions standard et parallèles.
- [Deck officiel avec Mewtwo V-UNION](https://www.pokemon.com/uk/play-pokemon/regionals/2023/orlando/tcg-junior) : quatre pièces SWSH159–162.
- [Errata officiels](https://play.pokemon.com/en-gb/resources/documents/tcg-errata/).

### Magic

- [Collecting Modern Horizons 3](https://magic.wizards.com/en/news/feature/collecting-modern-horizons-3) : traitements et tirages sérialisés.
- [Notes Eldritch Moon](https://magic.wizards.com/en/news/feature/eldritch-moon-release-notes-2016-07-08) : cartes meld et Brisela.
- [Variantes Unstable](https://magic.wizards.com/fr/news/announcements/unstable-variants-2017-12-06).
- [Comprehensive Rules, 6 novembre 2026](https://media.wizards.com/2026/downloads/MagicCompRules%2020261106.txt) : texte Oracle et identité de nom.
- [Collecting The Lord of the Rings](https://magic.wizards.com/en/news/feature/collecting-the-lord-of-the-rings-tales-of-middle-earth) : The One Ring 001/001 et langue d’impression particulière.

### Yu-Gi-Oh! et Lorcana

- [Blue-Eyes White Dragon, base Konami](https://www.db.yugioh-card.com/yugiohdb/card_search.action?cid=4007&ope=2&request_locale=en).
- [Harpie Lady 1](https://www.db.yugioh-card.com/yugiohdb/card_search.action?cid=6186&ope=2&request_locale=en), [Harpie Lady 2](https://www.db.yugioh-card.com/yugiohdb/card_search.action?cid=6187&ope=2&request_locale=en), [guide Pendule](https://img.yugioh-card.com/en/downloads/rulebook/YS17_BG_EN.pdf).
- [Éditions Konami](https://www.yugioh-card.com/en/about/new-to-ygo/) et [politique de tournoi](https://img.yugioh-card.com/en/downloads/penalty_guide/YGOTCG_Tournament_Policy_v_2_5.pdf).
- [Checklist Lorcana The First Chapter](https://cdn.ravensburger.com/lorcana/s1-deck-checklist-a4-en), [Elsa Enchanted](https://cards.disneylorcana.com/en-US/?cardId=207), [annonce Enchanted](https://disneylorcana.com/en/news/2023/08/enchanted-reveal/).
- [Errata Lorcana Hyperia City](https://disneylorcana.com/en/news/2026/10/disney-lorcana-tcg-set-release-notes-hyperia-city/) : Jukebox, texte imprimé et corrigé.

### ONE PIECE, Flesh and Blood et FINAL FANTASY

- [Nami et ses impressions](https://en.onepiece-cardgame.com/cardlist/?freewords=OP01-016&search=true), [errata Bandai](https://en.onepiece-cardgame.com/rules/errata_card/), [règles complètes](https://en.onepiece-cardgame.com/pdf/rule_comprehensive.pdf).
- [Identité des cartes Flesh and Blood](https://rules.fabtcg.com/en/cr/01-game-concepts/), [Welcome to Rathe](https://legacy.fabtcg.com/en/collectors-centre/welcome-rathe/), [High Seas](https://legacy.fabtcg.com/en/collectors-centre/high-seas/), [faces et cartes scindées](https://rules.fabtcg.com/en/cr/09-additional-rules/).
- [FFTCG Legacy Collection](https://fftcg.square-enix-games.com/na/news/new-product-information-legacy-collection-booster-pack-set), [Zack 22-112R](https://fftcg.square-enix-games.com/na/news/beyond-destiny-card-of-the-week-zack-22-112r-viktora-22-114h-ace-22-116r), [FAQ des coûts](https://fftcg.square-enix-games.com/en/play-article/faq), [errata multilingues](https://fftcg.square-enix-games.com/en/play-article/ban-list-errata).

### Star Wars Unlimited et Altered

- [Booster Pack Breakdown](https://starwarsunlimited.com/articles/boosting-ahead-of-release), [Packs of Prestige](https://starwarsunlimited.com/articles/packs-of-prestige), [types de cartes](https://starwarsunlimited.com/how-to-play?chapter=getting-started).
- [Raretés Altered](https://support.altered.gg/hc/en-us/articles/20209443700370-How-does-the-rarity-system-work), [caractéristiques des uniques](https://support.altered.gg/hc/en-us/articles/20209432203794-Tell-me-more-about-how-Unique-cards-will-work), [Ada Lovelace unique](https://www.altered.gg/cards/ALT_CORE_B_AX_13_U_5826).

### Riftbound, NARUTO Mythos et Cyberpunk

- [Collectability in Riftbound: Origins](https://playriftbound.com/en-us/news/announcements/collectability-in-riftbound-origins/), [suffixes et Overnumbers](https://playriftbound.com/en-us/news/announcements/what-to-expect-during-preview-season/), [errata Origins](https://riftbound.leagueoflegends.com/en-us/news/rules-and-releases/riftbound-origins-card-errata/).
- [Guide de collection NARUTO Mythos](https://www.narutotcgmythos.com/collection-guide), [FAQ officielle](https://www.narutotcgmythos.com/faq). Le PDF du livret de règles était inaccessible pendant cette recherche ; les faits retenus sont confirmés par ces pages HTML.
- [Floor It](https://cyberpunktcg.com/cards/floor-it), [guide de jeu](https://cyberpunktcg.com/gameplay-guide), [errata Cyberpunk](https://cyberpunktcg.com/errata), [FAQ Kickstarter](https://cyberpunktcg.com/faq), [promo Rebecca sans texte](https://cyberpunktcg.com/blog/rebecca-promo-update).

## Invariants déduits pour la conception

Les points suivants sont des conclusions de conception tirées des exemples,
et non des règles universelles publiées par les éditeurs.

1. Une clé interne stable identifie chaque objet. Ni le nom, ni le numéro imprimé,
   ni le couple extension/numéro ne constituent une clé universelle de carte.
2. Une carte jouable, une version imprimée et un exemplaire possédé ont des
   responsabilités différentes. Une finition ou un autre dessin ne doit pas
   dupliquer arbitrairement les règles. Une mécanique différente doit pouvoir
   avoir sa propre définition, même si le nom ou le personnage est identique.
3. La rareté, l’illustration, la finition, la bordure, le tampon, le tirage et la
   langue sont des dimensions distinctes. Enregistrer les combinaisons attestées,
   sans générer le produit cartésien de toutes les options possibles.
4. Conserver les numéros comme texte, y compris préfixes, zéros, suffixes et
   dénominateurs. Permettre une référence absente et des identifiants secondaires.
   L’ordre d’affichage est indépendant.
5. Les faces physiques, les parties de règles sur une face et les assemblages de
   plusieurs supports ne sont pas interchangeables. Images recto/verso et vue
   assemblée doivent avoir un rôle explicite ; une vue assemblée n’est pas
   automatiquement une nouvelle impression distribuée.
6. Le texte imprimé, les règles officielles corrigées et le texte d’ambiance sont
   distincts et sourcés. La langue de l’interface ne modifie jamais implicitement
   la langue de la carte. La langue du produit n’est pas une preuve suffisante
   de la langue de toutes les cartes qu’il peut contenir.
7. Les coûts peuvent être multiples, symboliques ou conditionnels. Statistiques,
   types, sous-types et effets appartiennent parfois à une partie de carte.
   Distinguer zéro, absence d’une caractéristique et valeur inconnue ; ne pas
   contraindre toutes les valeurs à des entiers.
8. Un traitement sérialisé peut annoncer un tirage sans créer une fiche par
   numéro individuel. Le numéro de l’exemplaire, son état et une éventuelle note
   de grading relèvent de la future collection. Une unique Altered dont les
   règles sont propres reste, elle, une définition jouable identifiable.
9. Les rapprochements entre langues, réimpressions et familles sont explicites.
   L’égalité des titres ou des textes traduits ne suffit pas à les déduire.
10. Le catalogue décrit les cartes ; il n’évalue pas les effets et ne calcule pas
    une puissance modifiée pendant une partie. Les légalité/bannissements et les
    collections personnelles restent des fonctionnalités distinctes.

## Contraintes observées dans l’application

- Le catalogue s’arrête actuellement à `ExpansionEdition` et `ExpansionRelease`.
  Ajouter une migration ; conserver les données et identités existantes.
- Les écritures passent par `CatalogRecord`, `SaveCatalogRecord` et `CatalogRules`.
  Les nouveaux types doivent intégrer la validation, les contraintes SQL et les
  protections contre les références entre jeux différents.
- Les traductions sont appliquées par langue sous verrou. Les médias catalogue
  sont convertis en AVIF, nettoyés au rollback/commit et stockés dans Garage.
  La suppression SQL en cascade ne doit pas contourner les observers des images.
- La visibilité publique hérite du jeu, catalogue, série, extension et édition.
  Les accès directs, listes, compteurs et changements FR/EN doivent la respecter.
- L’administration passe par les composants Filament existants et les droits
  administrateur vérifié. Les numéros éditoriaux restent séparés des clés URL.
- Les contrôles futurs incluent `make check`, `make assets`, `make test-storage`
  après `make up` et des essais navigateur. Les tests utilisent exclusivement
  `gamestackr_testing`.

La conception détaillée et ses choix de stockage seront rédigés après le choix
d’approche. Aucun code applicatif ni migration n’a été modifié pendant la recherche.
