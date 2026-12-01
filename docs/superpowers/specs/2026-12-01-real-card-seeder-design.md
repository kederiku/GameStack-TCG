# Seeder de 50 cartes réelles par TCG, multilingue

Statut : conception validée par le propriétaire le 1er décembre 2026 (« je valide »).
Relecture de préparation du plan : agent indépendant `real_card_seed_builder_check`
(GPT-6.2 Sol), le 1er décembre 2026 ; ambiguïtés levées après clarification des
langues et des suppressions. Ce contrôle ne remplace pas la revue du futur code.
Branche : `codex/real-card-seeder-50`, créée depuis `origin/main` au commit
`8fa89712e6f1d8b3103a3f384e5be3f5a85c9618`.

## Demande et résultat attendu

Le propriétaire demande un seeder de 50 cartes par TCG avec de vraies données,
puis précise « Français + anglais + un peu de toutes les langues ».
Les douze jeux du catalogue actuel sont concernés : Pokémon, Magic,
Yu-Gi-Oh!, ONE PIECE, Lorcana, Flesh and Blood, Final Fantasy TCG,
Star Wars: Unlimited, Altered, Riftbound, Naruto Mythos et Cyberpunk.

La proposition interprète les 50 cartes comme **50 impressions physiques
distinctes par jeu, toutes langues confondues**, soit 600 impressions dans le
lot. Ce ne sont ni 50 cartes par langue, ni 50 références multipliées
automatiquement par les langues ou les finitions. Deux impressions attestées
d'une même carte en FR et EN comptent pour deux. Une carte recto-verso compte
pour une impression ; les pièces physiques d'un assemblage comptent chacune,
mais son résultat assemblé n'ajoute pas une impression.

Le but est de pouvoir parcourir de vraies fiches dans le catalogue et les
administrer : image lisible, identité, édition, langue, numéro, rareté,
caractéristiques, coûts, effets et texte d'ambiance lorsqu'il existe.
La sélection doit aussi exercer les variantes et la lecture multilingue.
Le design system et les écrans existants sont conservés.

## Approches

Deux approches ont été exposées dans la conversation :

1. **Lot fixe, sourcé et vérifié**, rejouable : les 600 impressions sont
   sélectionnées pendant le développement. Le manifeste ne change pas selon
   la date d'exécution ou l'ordre des résultats d'une API. Un téléchargement
   préparatoire apporte les médias manquants, puis le seeder fonctionne avec
   les fichiers locaux. C'est l'approche recommandée pour un seeder.
2. **Import vivant à chaque lancement** : interroger plusieurs services pour
   sélectionner et charger les cartes du moment. Cela actualise le contenu,
   mais rend le nombre, le choix des cartes et les échecs dépendants des sites
   externes. Ce serait aussi un système de synchronisation à maintenir.

Le propriétaire a d'abord répondu sur les langues. **Le lot fixe est le choix
technique proposé par l'agent**, puis approuvé avec la présente conception.
Il reprend le principe des manifestes du catalogue existant, tout en séparant
la récupération des médias de l'écriture en base. Pas de synchronisation
automatique, de scraping à chaque seed ou de tâche planifiée.

## Langues et sélection

La cible de départ par jeu est **20 FR, 20 EN et 10 autres langues**.
Il s'agit d'une règle de sélection du lot, pas d'un tirage aléatoire :

- Chercher les langues physiques documentées, y compris les langues absentes
  des éditions déjà créées dans le catalogue. Le catalogue local ne constitue
  pas une liste exhaustive des langues publiées.
- Inclure au moins une impression dans **chaque langue commerciale physique
  attestée et suffisamment documentée pour le jeu**, sans écarter arbitrairement
  une langue disponible. Le constructeur dresse cette matrice à partir des
  catalogues et sources consultés, avant de choisir les cartes. Cela vaut aussi
  pour une langue établie par ces sources mais absente des 16 codes actuels :
  ajouter alors le code et les parents nécessaires, avec leur provenance.
  Réserver au moins une impression à chaque autre langue ainsi retenue.
  S'il y en a plus de dix, augmenter cette réserve et partager le
  solde aussi également que possible entre FR et EN. Le total reste 50.
- S'il n'existe que FR et EN dans le périmètre documenté, retenir 25 et 25.
  Une autre langue non attestée ne doit jamais être fabriquée pour atteindre
  le quota. Toute autre adaptation de quota est justifiée dans le bilan.
- Rechercher une représentation, dans l'ensemble du lot, des 16 codes déjà
  présents dans le référentiel : `fr`, `en`, `ja`, `ko`, `zh-Hans`, `zh-Hant`,
  `de`, `es`, `it`, `pt`, `th`, `id`, `nl`, `pl`, `ru`, `es-419`.
  Cette liste est un objectif de couverture à vérifier, pas une affirmation
  que tous ces codes existent dans chacun des douze jeux, ni un plafond des
  langues admissibles. Les langues fictionnelles et les pièces exceptionnelles
  hors des éditions commerciales ne sont pas un objectif de ce premier lot.
- Un rapport distingue pour chaque couple jeu/langue : retenu avec nombre,
  impression non attestée, ou données/visuels insuffisants. Une lacune ne doit
  pas être présentée comme une langue inexistante. Les langues attestées mais
  impossibles à documenter complètement sont signalées avant livraison.
- Préférer des cartes distinctes, plusieurs types, coûts et raretés. Utiliser
  quelques identités communes entre langues pour éprouver le regroupement,
  et au moins une paire de variantes attestées par jeu lorsque les sources le
  permettent. Les variantes font partie des 50, elles ne sont pas un supplément.
- Sélectionner des produits effectivement publiés à la date de constitution
  du lot ; éviter les previews, mockups, cartes numériques et listes annoncées.
  Ne pas imposer une extension commune aux langues si elle n'a pas été publiée
  dans chacune. Les exemples `demo-` ne sont pas comptés dans les 600.

Le sous-ensemble exact des extensions et des cartes reste au constructeur :
la disponibilité de données complètes et de vrais visuels prime sur la
notoriété d'une carte. Les quotas, le choix final et leurs sources deviennent
explicites dans le manifeste et son rapport avant de déclarer le travail fini.

## Qualité et provenance

Chaque impression retenue dispose au minimum d'une identité source stable,
d'un rattachement jeu/catalogue/extension/édition, d'une langue attestée,
d'un numéro ou identifiant imprimé vérifié, d'une rareté lorsque le jeu en
imprime une, et d'une image authentique de chaque face portant des informations
de carte. Les caractéristiques et tous les effets imprimés de cette impression
sont renseignés ; choisir une autre carte si un texte nécessaire est illisible.
Le texte d'ambiance est conservé quand il est présent. Aucun texte inventé,
résumé présenté comme transcription, scan anglais étiqueté français ou finition
déduite de la seule rareté n'est accepté.

Les pages des éditeurs et leurs données publiques sont prioritaires. Une API
communautaire documentée peut faciliter l'acquisition, avec son attribution
réelle et une vérification de l'impression sur un scan ou une source éditeur.
Ne pas qualifier une source communautaire d'officielle. Dans le schéma actuel,
`publisher` désigne l'éditeur et `observation` une observation ou source tierce,
avec `organization`, URL, date de consultation et portée précises.

Le registre du lot conserve les URLs des données et des images, les identifiants
externes, la date de capture et les empreintes des fichiers nécessaires à la
reproduction. Le manifeste normalisé, limité aux 600 impressions, est le jeu
de référence du seeder ; les réponses brutes, caches, dumps de bases et images
téléchargées ne sont pas ajoutés à Git. Cette distinction suit celle entre les
manifestes de seed existants et les données locales de l'application.

Les conditions d'accès publiées des fournisseurs, leurs limites de requêtes et
leurs consignes de réutilisation sont vérifiées pendant l'acquisition. Les
crédits et liens de provenance sont conservés. Une source inaccessible est
remplacée par une autre source vérifiable ; l'existence de 600 fiches complètes
ne doit pas être annoncée avant leur constitution effective.

## Correspondance avec le modèle existant

Réutiliser les profils et les validations du catalogue de cartes :

- `Card`, ses parties et capacités : identité et règles de référence.
  Les impressions d'une même définition mécanique peuvent les partager,
  lorsque cette équivalence est établie, jamais par simple égalité de nom.
- `CardPrinting`, langues, faces, états, placements, références et traits :
  version physique exacte. Les numéros restent des chaînes, avec préfixes,
  suffixes et dénominateurs. Une langue et un numéro seuls ne suffisent pas à
  identifier une impression dans tous les jeux.
- `printed_snapshot` : observations dans la langue imprimée, séparées des
  règles courantes. Les errata ne réécrivent pas la transcription d'un ancien
  scan. `absent` signifie observé absent ; `unknown` n'est pas un synonyme de
  vide. Les symboles de coût et les valeurs `0`, variables et négatives gardent
  leur sens et le type attendu par le profil.
- `CardVariantGroup` : changements cosmétiques d'une même définition ; les
  variations mécaniques, notamment les versions Altered et les pitches Flesh
  and Blood, restent des définitions distinctes, éventuellement liées par une
  famille mécanique. Aucun produit cartésien de finitions n'est créé.
- `CardImage` : vrai scan ou visuel fourni, associé à la bonne face, avec
  crédits et provenance. Passer par `SaveCatalogRecord` et `CatalogImages`
  pour la validation, la conversion AVIF, Garage et la gestion du cycle de vie.

La langue de référence de chaque définition est celle de la source de règles
retenue, anglaise de préférence lorsqu'elle est complète. Les noms et textes
FR/EN localisés ne sont fournis que si leur sens est vérifié ; une ancienne
traduction imprimée n'est pas automatiquement la traduction de l'erratum
courant. Les textes japonais, chinois, etc. restent dans les observations
de leur impression. L'interface reste FR/EN et son sélecteur ne change pas la
langue physique de la carte choisie.

Réutiliser les éditions existantes. Ajouter au manifeste du catalogue seulement
les parents manquants nécessaires aux cartes retenues, avec preuve d'impression
et rattachement régional correct. Ne pas inventer de date de sortie, de marché
ou de nom commercial pour compléter ces parents. L'ajout d'une langue ou d'une
édition n'autorise pas à créer les autres combinaisons extension/langue.

## Exécution proposée

Le seed de référence reste distinct de `make seed-cards-demo` et n'est pas
chargé par les tests ou par `make init` sans demande explicite.
Parcours proposé sur l'installation locale existante :

1. `make seed` pour les parents du catalogue, si nécessaire.
2. `make prepare-cards-real` pour télécharger uniquement les médias verrouillés
   manquants dans un cache local ignoré. Vérifier type, taille et empreinte ;
   conserver les fichiers complets et reprendre un téléchargement interrompu.
   Cette étape n'écrit ni carte en base, ni objet définitif dans Garage.
3. `make seed-cards-real` pour valider l'ensemble du lot puis le charger sans
   accès réseau, depuis le manifeste et le cache. Une image absente, modifiée
   ou invalide empêche les écritures et donne la commande de préparation.

Ces noms sont des choix proposés, pas des commandes déjà disponibles.
La préparation utilise une liste de médias prédéfinie, des requêtes limitées
et des erreurs explicites ; aucun changement silencieux d'URL ou de hash.
La reproductibilité hors ligne suppose que ce cache a été préparé et conservé.
Une machine neuve dépend encore de la disponibilité des sources de médias :
si une source disparaît, elle doit recevoir une copie du cache vérifié ou un
lot révisé et relu. Le seeder n'annonce pas un chargement complet en remplaçant
une image manquante par un visuel de démonstration.
Le traitement des pages ou API pour construire le lot reste un outil de
maintenance : il ne devient pas un importeur universel public.

Le seeder réel est autorisé en environnement local et dans les tests sur
`gamestackr_testing`, selon le garde-fou de `CardDemoSeeder`. Aucun déploiement
ni peuplement d'une base distante n'est compris. Pour tester dans le navigateur,
le lot validé est effectivement chargé dans l'application locale.

## Reprise, idempotence et protection des données existantes

Les clés gérées sont stables et séparées des clés `demo-`. Une réexécution ne
crée ni doublon ni nouvelle copie d'une image déjà liée. Elle complète les
objets gérés absents, mais préserve les textes, images, traductions, masquages
et caractéristiques retouchés dans Filament. Elle ne supprime pas les cartes
hors lot et ne modifie pas les exemples de démonstration existants.

L'identité inclut les distinctions de langue, édition, illustration et finition
attestées. Pour le lot initial, éviter de sélectionner exactement les impressions
déjà employées dans les exemples ; une autre langue constitue une autre
impression. Ne pas adopter ou fusionner automatiquement une carte administrée
manuellement sur la seule base de son nom ou de son numéro.

Comme pour le seeder de démonstration, effectuer un précontrôle global des
parents, clés réservées et compatibilités avant toute écriture. Un conflit
d'identité produit une erreur actionnable, pas une réparation destructive.
**Un objet géré supprimé physiquement est recréé au prochain passage**, comme
une absence lors de la première installation. Il n'y a pas d'historique de
suppression ni de tombstone ajouté pour ce seeder. Pour retirer durablement une
impression du catalogue public en conservant le lot, la masquer : ce masquage
reste respecté. Cette règle vaut également pour les sous-objets gérés absents ;
elle sera rappelée dans la documentation de la commande.
Les écritures applicatives passent
par les actions et verrous existants, dans une transaction cohérente. Un échec
du stockage doit annuler les lignes du lot et nettoyer uniquement les nouveaux
objets créés par cette exécution, jamais les images préexistantes.

Le rapport distingue les 600 impressions du manifeste des totaux applicatifs,
qui peuvent être supérieurs. Il présente par jeu/langue les éléments créés,
réutilisés et préservés après retouche. Le succès exige 50 impressions gérées
résolues par jeu ; leur visibilité effective respecte les parents et les
masquages administratifs existants.

## Validation et limites

Les tests utilisent exclusivement `gamestackr_testing` :

- validation des 600 entrées et des 50 impressions distinctes par jeu ;
- comptages et matrice des langues, références d'édition et variantes ;
- exactitude des valeurs et textes sur des exemples vérifiés par source ;
- distinction des règles et du texte imprimé, Unicode, zéro et coûts spéciaux ;
- deuxième passage sans doublon ni réécriture des retouches ou masquages ;
- précontrôle sans écriture sur parent manquant, identité incompatible ou
  cache corrompu ; reprise après échec et nettoyage des seuls médias créés ;
- succès et échec de la préparation avec HTTP simulé, aucun appel tiers en CI.

La revue des données porte sur toutes les entrées : contrôles déterministes de
couverture et de cohérence, traçabilité de l'extraction, et confrontation visuelle
des cas ambigus ou extraits manuellement. Les parcours navigateur vérifient
une fiche par TCG, les écritures non latines, une variante et une carte à deux
faces, ainsi que l'affichage dans la bonne édition linguistique.

Exécuter `make check`, `make up` puis `make test-storage`, et `git diff --check`.
Exécuter aussi `make assets` si des changements frontend ou de build deviennent
nécessaires. Revue indépendante et CI selon `AGENTS.md` avant intégration.
Un résultat documentaire ne vaut pas validation d'un seeder encore non écrit.

## Recherche initiale et décisions laissées au constructeur

Sources repérées le 1er décembre 2026 ; l'extraction complète et l'exhaustivité
linguistique restent à vérifier pendant la constitution du lot :

| Jeu                  | Point de départ                                                                                                                                                                                                                                                    | Attention principale                                                                           |
| -------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ---------------------------------------------------------------------------------------------- |
| Pokémon              | [TCGdex](https://tcgdex.dev/fr/) et galeries de The Pokémon Company                                                                                                                                                                                                | API communautaire ; couverture inégale par langue et région.                                   |
| Magic                | [Galerie Wizards](https://magic.wizards.com/en/products/foundations/card-image-gallery), Gatherer et API documentée si utile                                                                                                                                       | Règles actuelles, langue du scan et faces séparées.                                            |
| Yu-Gi-Oh!            | [Base Konami](https://www.db.yugioh-card.com/yugiohdb/card_search.action?ope=1&request_locale=fr)                                                                                                                                                                  | Page non lisible par l'outil de recherche lors du premier passage ; accès à vérifier.          |
| ONE PIECE            | [Base Bandai](https://en.onepiece-cardgame.com/cardlist/?series=569101) et versions FR/JP                                                                                                                                                                          | Ne pas confondre code de carte et variante d'illustration.                                     |
| Lorcana              | [Galerie officielle](https://cards.disneylorcana.com/en-US/?set=set7)                                                                                                                                                                                              | Identifier l'impression localisée, les versions et le lore.                                    |
| Flesh and Blood      | [Card Vault officiel](https://cardvault.fabtcg.com/)                                                                                                                                                                                                               | Interface dynamique ; pitch et tirage ont des sens différents.                                 |
| Final Fantasy        | [Card Browser Square Enix](https://fftcg.square-enix-games.com/en/card-browser)                                                                                                                                                                                    | Langue sélectionnée, illustrations au même numéro et texte corrigé.                            |
| Star Wars: Unlimited | [Base décrite par FFG](https://starwarsunlimited.com/support)                                                                                                                                                                                                      | Faces de leaders et langue des données/images.                                                 |
| Altered              | [Archive officielle](https://www.altered.gg/fr-fr/cards/) et [langues publiées](https://support.altered.gg/hc/de/articles/20208454852370-Welche-Sprachen-werden-verf%C3%BCgbar-sein)                                                                               | Plusieurs langues retail absentes du catalogue local ; POD distinct de l'impression d'origine. |
| Riftbound            | [Galerie officielle](https://playriftbound.com/fr-fr/card-gallery/), [lancement français](https://playriftbound.com/en-us/news/announcements/bienvenue-france/) et [coréen](https://playriftbound.com/en-us/news/announcements/koreas-rift-opens-on-september-18/) | La langue d'interface ne prouve pas celle du visuel.                                           |
| Naruto Mythos        | [Guide Cicaboom](https://www.narutotcgmythos.com/collection-guide)                                                                                                                                                                                                 | Tirages et variantes ; ne pas présenter un site communautaire homonyme comme l'éditeur.        |
| Cyberpunk            | [Exemple officiel multi-impressions](https://cyberpunktcg.com/cards/industrial-assembly)                                                                                                                                                                           | Règles courantes anglaises affichées séparément des impressions retail FR/EN.                  |

Le constructeur choisit les adaptateurs, l'organisation interne des manifestes,
les méthodes d'extraction et les petites mutualisations utiles avec le seeder
de démonstration. Éviter sa duplication intégrale et toute refonte du modèle
sans nécessité établie. Si une contrainte empêche d'obtenir 50 impressions
complètes pour un jeu ou une part importante des langues demandées, la signaler
avec les preuves et une proposition précise, sans combler par des données fictives.
