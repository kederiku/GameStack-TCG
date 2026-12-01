# Fiches de cartes multi-TCG et variantes

30 novembre 2026 — conception validée par l'utilisateur, avec respect du design system existant.
Branche : `codex/card-catalogue-and-variants`, à conserver sans fusion.
Base examinée : `c9fab5a6b2a67ff73dee39deb5c9336700037eb5`.

## 1. Intention et décisions connues

Permettre de consulter les cartes des extensions avec leurs images, numéros,
raretés, caractéristiques, coûts, effets, types et textes d'ambiance. Une même
carte peut avoir plusieurs versions dans une extension, avec ou sans différences
mécaniques. Le visiteur doit comprendre quelle version il consulte.

L'utilisateur a retenu la saisie dans l'administration avec des cartes d'exemple.
Il veut tester la fonctionnalité avant toute fusion. Après présentation de la
recherche approfondie et de la recommandation, il a donné son accord pour
poursuivre et demandé une maquette navigateur. Il a ensuite validé cette
conception en précisant : « respect de design systeme deja en place ».

L'interface définitive réutilise le layout public, la marque, les composants et
les tokens de `resources/css/app.css` : couleurs sémantiques, polices Instrument
Sans / Big Shoulders Display, échelle d'espacement et rayons existants. Elle
respecte les styles clair/sombre disponibles sans ajouter de réglage de thème.
Les composants partagés de filtres, sélecteurs, boutons, badges, états vides et
dialogues restent la référence. L'administration conserve les conventions
Filament du catalogue. La maquette guide la disposition et les interactions ;
elle n'introduit pas une nouvelle identité visuelle ni une palette par TCG.

Références : [inventaire initial](../../research/2026-11-30-tcg-card-cases.md) et
[recherche approfondie](../../research/2026-11-30-tcg-card-variants-deep-dive.md).
Les faits cités ici renvoient à leurs sources. Les données fictives de la
maquette ne constituent pas des exemples officiels.

## 2. Approches et périmètre

| Approche considérée                                                              | Avantage                                                                                      | Compromis                                                                                       |
| -------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------- |
| Socle relationnel commun et profils validés par TCG — retenu pour la proposition | Navigation, médias, variantes et intégrité partagés ; caractéristiques adaptées à chaque jeu. | Exige une frontière précise entre règles, impression et exemplaire.                             |
| Tables et formulaires spécialisés par jeu                                        | Champs et contraintes très explicites pour chaque TCG.                                        | Duplique les parcours, traductions et rendus ; davantage de migrations pour chaque nouveau jeu. |

Il s'agit d'une fonctionnalité complète : modèle, administration, fiches publiques,
images, exemples et contrôles. Le plan la découpera en tranches testables.
Stocker toute la fiche dans un JSON libre n'est pas retenu.

La V1 comprend les douze TCG actuels, un profil générique, des variantes
administrables, plusieurs parties/côtés/vues, des assemblages documentés, les
rattachements aux éditions et distributions, les fiches FR/EN, les filtres et
les uploads d'images. La collecte de sources et les métadonnées de tirage sont
incluses ; les traitements enregistrés correspondent à des combinaisons attestées.

Hors V1 : collection personnelle, état d'une copie, grading, numéro de série
individuel, autographe ajouté, propriété numérique, remplacement d'exemplaire,
prix, achat, import massif, constructeur de deck, moteur de règles ou de légalité.
KeyForge et Digimon ne sont pas ajoutés au catalogue. Les quantités éditoriales
de sérialisation restent descriptibles sans créer une fiche par copie.

## 3. Vocabulaire et cardinalités

Une **carte de référence** décrit une identité de jeu. Elle possède une ou
plusieurs **parties**, chacune avec ses caractéristiques et ses blocs de règles.
Une partie n'est pas un côté physique : Fire // Ice a deux parties sur un recto.

Une **impression** est une version physique cataloguable : langue, illustration,
finition, rareté, tirage et autres signes distinctifs. Elle peut exister en de
nombreux exemplaires. « Ajouter une variante » crée une autre impression qui
réutilise les références de jeu appropriées.

Un **côté** appartient à une impression. Un **état imprimé** décrit sa surface
visible, par exemple couche intacte ou couche retirée, sans décrire une copie
possédée. Un **placement** rattache une partie de règles à cet état, en entier ou
en fragment, et conserve son contenu imprimé. Un **média** montre cette surface,
un détail, un angle de vue ou un assemblage.

Un **assemblage** relie des supports compatibles explicitement choisis, avec leurs
positions ; son type distingue résultat fonctionnel et panorama illustratif.
Un **rattachement** place une impression dans une édition du catalogue ; une
**distribution** décrit un produit, événement ou canal attesté.

Une impression peut représenter plusieurs références de jeu, et une référence
assemblée peut nécessiter plusieurs supports. Aucun rapprochement de noms,
numéros ou textes ne fusionne automatiquement les objets.

## 4. Modèle relationnel proposé

Les noms ci-dessous donnent au plan une structure concrète. Les noms privés et
le regroupement de petites tables restent ajustables si toutes les responsabilités
et contraintes sont conservées.

### Définitions et règles

| Entité         | Contenu                                                                                                                                                                                                  |
| -------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `Card`         | Jeu, clé stable unique dans le jeu, nom et langue de référence, affichage/description traduisibles, visibilité, sources et références externes typées. Aucun numéro d'extension unique ici.              |
| `CardPart`     | Carte parente, clé stable, rôle/ordre, nom et sous-titre, texte d'ambiance traduisible, caractéristiques spécialisées validées et version du profil. Nombre de parties non limité à deux.                |
| `CardAbility`  | Partie parente, clé, catégorie de bloc, ordre, nom/texte et traductions, coût structuré, valeur affichée éventuelle telle que dégâts.                                                                    |
| `CardRelation` | Deux cartes du même jeu, type et preuve : famille de variantes mécaniques, noms de jeu interchangeables, réimpression fonctionnelle ou rapprochement éditorial. Aucune équivalence transitive implicite. |

Un titre promotionnel comme Godzilla appartient à l'impression ; il ne crée pas
un second nom de jeu. Les noms déclarés interchangeables utilisent un lien
distinct. Les règles de référence représentent l'état actuellement saisi avec
source/date de vérification ; la V1 n'ajoute pas une consultation de toutes les
révisions historiques. Leur correction ne modifie jamais les textes imprimés.

### Versions physiques

| Entité                                | Contenu                                                                                                                                                                                                                          |
| ------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `CardPrinting`                        | Jeu, clé stable unique, libellé de référence et affichage traduisible, catégorie d'objet, visibilité initialement désactivée, dimensions/matériau facultatifs, données de tirage et sources. Une ligne par combinaison attestée. |
| `CardVariantGroup`                    | Jeu, clé et libellé ; regroupe explicitement les impressions d'un même contenu de jeu ou d'un même fragment. Une impression appartient à un groupe ; les autres pièces d'un assemblage sont dans d'autres groupes.               |
| `CardPrintingLanguage`                | Langues imprimées avec FK vers `Language`, ordre et rôle principal/secondaire. L'impression indique langue connue, sans texte ou inconnue. Une carte sans règles imprimées peut avoir une langue connue pour son titre.          |
| `CardPrintingSide`                    | Impression, côté `front` ou `back`, rôle, ordre, crédit d'illustration et intitulé. Un dos standard n'exige ni image ni règles fictives.                                                                                         |
| `CardPrintingState`                   | Côté parent, clé, libellé, ordre et état par défaut ; distingue des couches/surfaces matériellement différentes. Un côté ordinaire a un seul état.                                                                               |
| `CardPrintingPart`                    | État imprimé et `CardPart` du même jeu, clé de placement, ordre/orientation, clé de fragment éventuelle, rôle de règles ou simple référence visuelle, transcription imprimée structurée.                                         |
| `CardReference`                       | Impression, placement facultatif, type/namespace, valeur textuelle, dénominateur facultatif, ordre et référence principale éventuelle. Plusieurs codes peuvent coexister.                                                        |
| `CardTraitTerm` / `CardPrintingTrait` | Vocabulaire par jeu et association à l'impression ou à un côté : rareté, finition, texture, motif, cadre, bordure, tampon, tirage, sécurité, signature reproduite, etc. Clés stables et libellés traduisibles.                   |
| `CardPrintingRelation`                | Liens sourcés entre impressions : correction matérielle, réimpression, reproduction ou relation documentée. Aucun effet implicite sur la distribution ou l'identité mécanique.                                                   |

Les dimensions de traits sont contrôlées dans le code ; leurs valeurs commerciales
sont administrables sans migration. La rareté principale est unique par portée
(impression ou côté), tandis que plusieurs tampons peuvent coexister. Les traits
locaux complètent les traits communs ; pour une dimension à valeur unique, la
valeur du côté remplace celle de l'impression dans l'affichage de ce côté.
Les filtres cherchent sur tous les côtés sans compter deux fois le support.

Les groupes de variantes sont explicites et ne sont pas reconstruits par égalité
de nom ou de numéro. À publication, leurs membres partagent la même catégorie
d'objet et le même ensemble de références de parties/clés de fragments, après
déduplication des répétitions entre côtés ou états. Les différences de géométrie
cosmétique sont possibles. Un fragment haut-gauche V-UNION et un fragment bas-droit
ne deviennent donc pas des variantes mutuelles. « Ajouter une variante » conserve
le groupe ; « Créer une variante mécanique » crée une définition et un groupe.

La transcription d'un placement est un JSONB **à schéma fermé** : noms/types
imprimés, caractéristiques, blocs ordonnés et texte d'ambiance. Chaque champ/bloc
distingue valeur transcrite, absence volontaire et inconnu. Les langues sont celles
déclarées sur l'impression. Le profil valide cette structure ; le formulaire
expose des champs et répétiteurs ordinaires. Aucun JSON libre n'est demandé.

Cet instantané matériel est autonome. Le rendu ne remplace pas silencieusement
les champs imprimés inconnus par les règles actuelles ; les deux contenus sont
étiquetés séparément.

Changer d'état imprimé synchronise la vue et sa transcription. Pour Ditto, les
états déguisé/révélé conservent la seule référence jouable Ditto ; le déguisement
est transcrit comme surface et ne crée pas de référence jouable Bidoof. Plusieurs
angles d'un lenticulaire peuvent partager un seul état et sa transcription. Aucun
état d'exemplaire possédé n'est stocké.

### Catalogue, distribution, composition et médias

| Entité                                | Contenu                                                                                                                                                                                                                                                                               |
| ------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `CardCatalogEntry`                    | Impression et `ExpansionEdition` du même jeu, ordre et visibilité ; association unique pour cette paire. Plusieurs éditions peuvent référencer une impression réellement identique.                                                                                                   |
| `CardDistribution`                    | Rattachement parent, lien facultatif vers une `ExpansionRelease` de cette édition, sinon marché/canal/date ou période facultatifs, produit/événement, notes et sources. Plusieurs événements par canal sont possibles. Visibilité héritée du rattachement, sans brouillon individuel. |
| `CardAssembly` / `CardAssemblyMember` | Jeu, clé, titre, type fonctionnel/panorama, profil de composition, résultat `Card` facultatif, visibilité/sources ; membres par impression, placement requis pour un résultat fonctionnel et facultatif pour un panorama, emplacement unique, orientation et ordre.                   |
| `CardImage`                           | Propriétaire exclusif : impression ou assemblage ; côté/état facultatif appartenant à l'impression, rôle de vue, ordre, chemin AVIF, texte alternatif traduisible, crédit/source et nature du visuel. Plusieurs images peuvent représenter un état.                                   |

L'édition ne force pas la langue imprimée de la carte : certains produits
contiennent des cartes dans une autre langue. Le filtre de langue des cartes est
indépendant du choix d'édition de l'extension.

Si une distribution référence une sortie existante, marché/canal/date sont lus
sur cette sortie et ne sont pas dupliqués. Sinon, la distribution spécifique à
la carte porte ses propres informations. Une date inconnue reste vide et un
mois ou une année seuls restent une période.

Les assemblages sont des sélections éditoriales attestées, sans calcul de toutes
les combinaisons de variantes et sans imbrication d'assemblages dans la V1. Un
panorama n'a pas de résultat jouable ; un assemblage fonctionnel en a un. Les
quatre fragments V-UNION doivent être distincts et compatibles avec le même
résultat, chacun à son emplacement ; leurs groupes de variantes restent distincts.
Bruna et Gisela restent aussi jouables individuellement.

Un membre fonctionnel désigne le placement qui contribue au résultat ; la
validation vérifie que sa partie appartient à la carte de résultat de l'assemblage.
Le profil de composition fixe les emplacements requis (quatre pour V-UNION,
deux pour LEGEND ou Meld) ; la publication refuse un ensemble incomplet ou une
même identité de fragment répétée à plusieurs emplacements. Une composition
personnalisée peut déclarer ses emplacements avec une source explicite.
Les illustrations panoramiques n'imposent pas cette relation de règles. Les
feuilles de stickers/éléments détachables peuvent être décrites comme objets de
catalogue dans la V1 ; la gestion détaillée de leurs éléments séparés est différée.

### Intégrité

- Identifiants internes indépendants des noms, numéros et langues. Les clés URL
  et parents identitaires des nouvelles fiches sont immuables.
- Aucune unicité sur édition + langue + numéro imprimé : OP09-078 R/SP dans
  PRB-02 doit être accepté. Un doublon probable peut être signalé sans fusion.
- FK, contraintes de même jeu et d'appartenance au bon propriétaire dans
  PostgreSQL, doublées de validation applicative. Un côté du même jeu mais d'une
  autre impression n'est pas un parent valide pour un média ou un placement.
- Stratégie proposée : `game_id` dérivé non éditable dans les nouvelles entités et
  dans `Expansion`/`ExpansionEdition`, backfill depuis leurs parents, index de
  couples et FK composées. `Catalog` possède déjà ce champ. Les anciennes écritures
  dérivent les valeurs sans changer les manifestes ; aucune remise à zéro.
- Suppression refusée d'une définition placée, d'un terme utilisé ou d'une
  impression membre d'un assemblage. Les dépendances sont expliquées ; masquer
  reste possible. Aucun lien utilisé n'est effacé silencieusement.
- Un côté unique par impression, un état par défaut par côté et une clé d'état
  unique par côté ; un emplacement unique par assemblage ; au plus
  une référence principale par impression ; un seul propriétaire par image.
  La valeur d'un numéro de collection n'est jamais globalement unique.

## 5. Profils des jeux

Une clé de profil explicite sur `Game` est indépendante de son slug modifiable.
Les jeux connus reçoivent leur profil par une correspondance documentée ; un jeu
manuel peut utiliser le profil générique. Un changement incompatible est refusé
dès que des cartes utilisent le profil. Le seed ne remplace pas un choix établi.

Un profil définit champs/types, validation, catégories de blocs, libellés FR/EN
et rendu. Les caractéristiques spécialisées utilisent un JSONB versionné à clés
autorisées ; les relations, identités, langues et traits restent relationnels.
Les clés inconnues sont rejetées, jamais perdues silencieusement. Les valeurs
manquantes restent inconnues au lieu de devenir zéro.

| Profil              | Caractéristiques et blocs à couvrir                                                                                                                            |
| ------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Pokémon             | Catégorie, stade, PV, types, évolution, attaques/coûts d'énergie, talents, dégâts, faiblesse, résistance, retraite, régulation.                                |
| Magic               | Mana/symboles, valeur de mana connue, couleurs/identité couleur, surtypes/types/sous-types, force/endurance, loyauté/défense, parties et capacités distinctes. |
| Yu-Gi-Oh!           | Catégorie, attribut, types de monstre, niveau/rang/Link, ATK/DEF symboliques, flèches, échelles et effet Pendule séparé.                                       |
| ONE PIECE           | Catégorie, couleurs, coût, puissance, vie, Counter, attributs/types, effets et Trigger séparés.                                                                |
| Lorcana             | Encres, coût, encrable, classifications, force, volonté, points de lore, capacités/coûts alternatifs.                                                          |
| Flesh and Blood     | Classe/talents, catégorie, pitch, coût, puissance, défense, vie/intelligence pertinentes, parties scindées.                                                    |
| FINAL FANTASY TCG   | Éléments, CP, catégorie, job, catégories d'univers, puissance, marqueurs/capacités et Limit Break distinct.                                                    |
| Star Wars Unlimited | Catégorie, aspects, arène, coût, puissance/PV, traits et effets propres à chaque côté de leader.                                                               |
| Altered             | Faction, catégorie, coûts main/réserve, statistiques forêt/montagne/eau, effets et définition propre des uniques.                                              |
| Riftbound           | Catégorie, domaines, énergie, coût de Power, Might, tags/capacités et informations de bloc.                                                                    |
| NARUTO Mythos       | Catégorie, chakra/coût, puissance, affiliations/traits et blocs Main/Upgrade/Ambush ordonnés. Intitulés finaux à vérifier lors du peuplement.                  |
| Cyberpunk TCG       | Catégorie, factions/tags, coût, RAM, caractéristiques de combat du type et effets/mots-clés.                                                                   |
| Générique           | Paires libellé/valeur/unité, listes de types, coûts et blocs nommés dans une structure prédéfinie et limitée. Aucun éditeur de code ou de schémas arbitraires. |

Les coûts sont des listes de composantes typées avec symboles/quantités et
condition facultative. `X`, `*`, `?` et `120+` restent des valeurs affichées
validées selon le profil. Aucun évaluateur d'expressions n'est introduit. Un
symbole sans icône disponible reçoit un libellé accessible. Ajouter un profil
spécialisé nécessite du code ; ajouter une finition nécessite une donnée.

## 6. Administration et publication

Deux entrées principales : **Cartes de référence** et **Versions de cartes**.
Depuis une édition, un gestionnaire liste ses versions et permet de créer ou
rattacher une version existante. La terminologie des tables reste technique.

Pour une carte simple : choisir le jeu, saisir nom/caractéristiques/effets, puis
créer sa version avec édition, langue, numéro, rareté et image. Une partie et un
recto avec état standard sont proposés par défaut. Les structures complexes sont dans des sections
avancées, sans éditeur JSON.

« Ajouter une variante » préremplit les métadonnées et réutilise les définitions
de jeu. L'administrateur saisit les différences attestées et leur source ; les
images ne sont pas recopiées comme nouvelles preuves. Une action distincte crée
une variante mécanique avec nouvelle définition et lien de famille, sans modifier
les règles des impressions existantes.

La transcription imprimée est séparée des règles. Un bouton peut copier
ponctuellement les valeurs de référence comme point de départ, avec indication
explicite de cette action dans le formulaire. Les deux contenus restent ensuite
indépendants. « Sans texte de règles imprimé » ne supprime pas les capacités.

Les impressions sont masquées par défaut et peuvent rester incomplètes. Publier
exige : jeu/profil valides, libellé, au moins un rattachement valide, langue connue,
absence de texte imprimé ou langue explicitement inconnue, un côté avec état par
défaut et, pour un objet jouable, un placement de
référence cohérent. Les images sont facultatives avec état vide soigné. Les
affirmations exceptionnelles (équivalence, erreur de tirage, assemblage,
sérialisation) exigent une source ; une information non vérifiée n'est pas
présentée comme officielle. Aucune rareté/langue n'est devinée.

Les côtés, états, placements, transcriptions, médias, références et distributions
sont éditables dans les sections avancées de **Versions de cartes**. Les groupes
et termes sont créables depuis les sélecteurs, avec contrôle des dépendances.
Un accès **Assemblages** dans ce même espace permet de créer/éditer résultat,
type, membres, emplacements, média et visibilité ; il reste accessible sans
passer par un seeder. Un assemblage publié exige au moins deux membres valides,
sa source et, s'il est fonctionnel, un résultat cohérent. Les définitions du
résultat sont créées/éditées dans **Cartes de référence**.

Les sources sont des listes structurées validées attachées aux objets concernés :
URL, organisme, type éditeur/observation, date de consultation et portée éventuelle
de champ, langue, marché ou période. Elles ne déclenchent aucune requête réseau.

Formulaires, actions Livewire, seed et écritures Eloquent passent par les mêmes
services et validations. L'accès administratif reste réservé aux comptes
administrateurs avec e-mail vérifié, comme le catalogue existant.

## 7. Navigation et fiche publiques

Sur la page d'extension, remplacer « cartes à venir » par une liste paginée des
versions de l'édition choisie. Proposition initiale : **une vignette par
impression physique**, compteur « versions cataloguées ». Un recto-verso est une
vignette ; deux finitions sont deux vignettes. Toutes les versions sont ainsi
inspectables sans supposer une unicité du numéro ; le regroupement visuel pourra
être ajusté après les essais.

Filtres V1 : nom/référence, langue imprimée, rareté, finition. Tri par ordre de
catalogue puis référence/clé stable, ou par nom. Pagination de 36, comme les
listes actuelles. Dédupliquer avant comptage malgré plusieurs distributions,
références ou langues correspondantes. Les caractères `%` et `_` restent littéraux.

Route proposée : `games.cards.show`, avec `game` et `printingKey`, et chemins
`/fr/{game}/cartes/versions/{printingKey}` et
`/en/{game}/cards/printings/{printingKey}`. Ce segment supplémentaire évite la
collision avec `/{game}/{catalogKey}/{expansionKey}`, même si un catalogue
s'appelle `cartes` ou `cards`.
La version possède sa propre URL stable. Sélectionner une autre variante ouvre
son URL : retour navigateur et partage restent fiables. Aucune route globale
ne concurrence les slugs des jeux.

La fiche comporte :

- Visuel entier sans rognage, choix de côté/vue et zoom accessible ; état vide
  explicite lorsqu'un média manque.
- Titre de l'impression, jeu, références, langue et badges pertinents.
- Caractéristiques et blocs de référence du profil/de la partie sélectionnée.
- Texte d'ambiance distinct des effets, de la description et des points de lore.
- Informations d'impression : rareté, finition, tirage, illustration, matériau,
  provenance et particularités ; transcription matérielle accessible lorsqu'elle
  est renseignée, corrigée ou volontairement absente.
- Autres impressions du groupe de variantes, regroupées par édition/langue
  et libellées complètement. Les variantes mécaniques de famille sont séparées.
- Éditions/distributions visibles et assemblages documentés.

Choisir une face, un état ou une partie synchronise le visuel, son titre et ses caractéristiques
sans changer l'identité de l'impression. Un verso illustratif ne crée pas une
nouvelle définition. Un fragment affiche son rôle et les liens vers son résultat
et les autres pièces visibles. Une vue assemblée virtuelle est distinguée d'un
jumbo réellement distribué.

Le résultat complet d'un V-UNION/LEGEND/Meld se consulte dans un panneau
« Assemblage » de la fiche de chaque pièce, adressable par paramètre d'assemblage
et ancre. Ce panneau affiche les règles complètes du résultat, sa vue d'ensemble
si disponible et les liens vers les pièces. La transcription du fragment reste
séparée des règles du résultat. Aucune impression virtuelle ni fiche de copie
jumbo n'est créée pour rendre ce résultat consultable. Sans média assemblé,
afficher les pièces avec leur position, sans inventer de scan reconstitué.

Pas de page publique indépendante de règles de référence dans la V1 : les cartes
sont consultées via leurs impressions. Aucun prix, stock, nombre possédé ou
bouton de collection n'est simulé.

### Visibilité et localisation

Une impression est publique si elle-même et son jeu sont visibles, si au moins
un rattachement visible possède toute sa chaîne catalogue / série éventuelle /
extension / édition visible, et si toutes les définitions exposées par ses
placements sont visibles. Un objet non jouable peut n'avoir aucun placement.
La règle vaut pour URL directe, réponse, images sérialisées, recherche, variantes
et compteurs.

Garage conserve son fonctionnement public actuel : masquer une fiche retire ses
URLs des réponses de l'application, mais ne révoque pas un lien de fichier déjà
connu. Cette V1 n'introduit pas de proxy de médias privés.

Un rattachement caché ne bloque pas un autre rattachement visible, mais ses noms,
dates et distributions ne sont jamais exposés. Un assemblage est public seulement
si lui-même et tous ses membres/résultat sont visibles. Aucun panorama partiel
ne révèle les pièces masquées. Les statuts annoncé/annulé restent distincts de
la permission d'affichage.

FR/EN change les libellés UI, jamais la version imprimée. Les contenus éditoriaux
reprennent les fallbacks existants avec indication de la langue affichée. Une
transcription matérielle reste dans sa langue, sans traduction automatique. Les
filtres et paramètres de vue autorisés sont préservés sans redirection arbitraire.

Étendre ensemble routes, `LocalizedRoutes::isPage`, paramètres autorisés et
`PublicMetadata`. Canonical sur la version précise hors paramètres visuels,
alternatives FR/EN cohérentes et politique existante pour les listes filtrées.

## 8. Écriture, traductions et médias

Intégrer les nouveaux objets à `CatalogRecord`, `CatalogRules`,
`SaveCatalogRecord`, aux politiques et aux ressources Filament. Étendre
explicitement les registres fermés : champs, unicité, identité, libellés,
permissions, médias et langues. L'unicité par défaut vide de `CatalogRules`
ne doit pas s'appliquer aux nouvelles classes.

Les traductions restent des patches par langue. `TranslationFields` doit
accepter les nouveaux textes longs ; `ContentLanguageUsage` doit couvrir tous
les modèles traduisibles et langues référencées. Verrouiller toutes les langues
requises avant les parents puis les enfants, selon un ordre stable partagé.
Préserver les modifications concurrentes sur des langues distinctes. Une édition
simultanée du même profil structuré utilise une version de ligne et signale le
conflit plutôt que perdre des blocs.

Les uploads de `CardImage` suivent le service AVIF existant : limites actuelles
de taille/dimensions/types, UUID, contrôle des chemins, conversion, nettoyage
après rollback/commit. Étendre ensemble `CatalogImages`, `CatalogImageObserver`
et l'écriture de médias afin de conserver tout fichier encore référencé.

La suppression d'une impression/assemblage est une opération de domaine qui
supprime explicitement ses enfants puis nettoie les fichiers après commit. Les
FK restrictives empêchent les cascades SQL de contourner les observers des images.
Une suppression refusée ou annulée conserve les fichiers. Couvrir aussi la
suppression des éditions possédant de nouveaux rattachements.

Les images gardent crédit/source et nature (scan, visuel fourni, détail, vue
assemblée ou démonstration). Le serveur ne télécharge pas automatiquement une URL
saisie : l'administration importe un fichier et conserve des liens de référence.

## 9. Exemples et migration

Créer une commande distincte, proposée sous le nom `make seed-cards-demo`, sans
changer implicitement `make seed`. Elle est destinée au local et à la base de
tests autorisée ; elle est refusée en production. Elle vérifie ses parents avant
d'écrire, sans importer tout le catalogue en arrière-plan.

Les exemples ont des clés réservées. Une réexécution crée les éléments manquants
et conserve les ajustements manuels, sans reset ni écrasement des fiches de
l'utilisateur. Elle ne modifie pas les extensions déjà présentes.

Prévoir au moins un exemple par profil des douze jeux installés et un petit ensemble de variantes, environ
20 à 40 impressions selon les cas retenus. Les références réelles sont vérifiées
et sourcées avant peuplement : même numéro/deux traitements, pitchs distincts,
plusieurs parties, recto-verso, assemblage, texte absent et erratum ciblé. Les
autres scénarios peuvent rester des fixtures synthétiques de tests, sans être
publiés comme vraies cartes.

Le profil générique est couvert par les fixtures de test ; le seed d'exemples ne
crée pas un treizième jeu. Il annonce explicitement les jeux/parents manquants.

Les images d'exemples sont locales et autonomes. Des visuels neutres explicitement
identifiés comme démonstration sont utilisés quand aucun fichier officiel
réutilisable n'est fourni ; l'administration permet ensuite leur remplacement.
Aucun appel réseau ni document Word/Excel original n'est nécessaire au seed.

Les migrations sont additives et conservent les comptes, le catalogue et les
médias. Les colonnes dérivées sont backfillées avant contraintes non nulles. Ne
pas réécrire les anciennes migrations pour une installation existante. Vérifier
installation neuve et migration d'une base déjà peuplée, uniquement en test.

## 10. Validation et livraison

Transformer la matrice de recherche en assertions observables, notamment :

- Deux impressions même jeu/édition/langue/numéro ; refus des références entre
  jeux et des côtés/placements d'un autre propriétaire, même en SQL direct.
- Une partie sur deux côtés cosmétiques, plusieurs parties sur un recto, deux
  identités sur un support et plusieurs supports vers un résultat assemblé.
- Profils des douze jeux, valeurs symboliques, zéro/inconnu, ordre des effets,
  lore statistique et texte d'ambiance distincts.
- Transcriptions indépendantes, absence volontaire de texte, erratum ciblé ;
  aucun QR individuel utilisé comme identité de variante.
- Masquage de chaque parent, absence de fuite par URL directe, compteurs, filtres,
  distributions, relations, médias sérialisés et assemblages.
- FR/EN sans changement d'impression, conflits d'écriture, langues non supprimables
  lorsqu'utilisées et pagination sans doublons.
- Droits Filament/Livewire, carte simple, ajout de variante/terme, brouillon,
  publication, seed idempotent préservant les ajustements.
- Upload, remplacement, rollback et suppression sur stockage simulé puis Garage
  réel ; conservation des fichiers partagés et refus des chemins forgés.
- Navigateur desktop/mobile et clavier : édition → fiche → variante → verso/zoom
  → retour, puis saisie d'une carte et d'une variante dans l'administration.

Avant livraison : diff complet contre `origin/main`, `make check`, `make assets`,
`make up` puis `make test-storage`, parcours navigateur et `git diff --check`.
Les tests utilisent exclusivement `gamestackr_testing`. Documenter les limites
de vérification sans les présenter comme des succès.

La revue indépendante d'implémentation et la CI seront consignées sur la
branche/PR. La revue de conception ne les remplace pas. **Aucune fusion**, même
si tous les contrôles passent : l'utilisateur souhaite tester et ajuster.

## 11. Maquette et décisions laissées au plan

La [maquette de fiche](../mockups/2026-11-30-card-detail.html) est autonome et
jetable. Elle illustre présentation/interactions avec des données fictives ;
aucune donnée n'est importée dans le catalogue. Elle ne valide ni contraintes
SQL, ni sécurité, ni performances, ni comportement définitif du produit.

Après la validation utilisateur, ses accents ont été alignés sur le bleu des
tokens existants et ses titres sur la famille display du projet. La disposition
ajustée a été vérifiée sur ordinateur et à 390 px sans débordement horizontal.
Le produit réutilisera les vrais composants React ; cette maquette HTML autonome
ne les remplace pas.

Le plan choisira les noms privés définitifs, DTO, limites des listes, organisation
des services, ordre précis des verrous, index complémentaires et découpage des
tâches. Il conserve les frontières métier et garanties ci-dessus. La densité
visuelle, la disposition mobile et un regroupement éventuel des vignettes pourront
être ajustés à partir de la maquette et des essais.

## 12. Relecture et vérifications de cette proposition

Le 30 novembre 2026, un agent indépendant a relu cette conception en vue de son
implémentation. Ses questions sur la consultation des résultats assemblés, les
états imprimés et la visibilité des distributions ont été résolues dans le
document, puis relues. Conclusion : aucune question importante restante pour
préparer un plan. Ce constat ne vaut pas approbation utilisateur ni revue de code.

La maquette a été ouverte dans le navigateur et vérifiée sur ordinateur et à
390 px : changement de variante/numéro/rareté, recto-verso Magic avec mise à jour
des caractéristiques, zoom et fermeture par Échap avec retour du focus, affichage
Lorcana des points de lore séparé du texte d'ambiance. Aucun débordement horizontal
du document n'a été observé à cette largeur. Ce contrôle concerne la maquette
autonome, pas une fonctionnalité Laravel/React déjà implémentée.

Les suites applicatives et Garage ne sont pas exécutées à ce stade : seuls des
documents et une maquette jetable sont ajoutés. Elles restent obligatoires lors
de l'implémentation et avant une PR de fonctionnalité.
