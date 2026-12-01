# Vérification du lot de cartes réelles

Branche `codex/real-card-seeder-50`, intégration du 1er décembre 2026.
Le lot contient 600 impressions physiques, 50 pour chacun des douze jeux,
et 602 faces. Deux impressions recto-verso expliquent la différence entre ces
comptes. Les démonstrations et les fiches saisies localement ont leurs propres
comptes. La PR consigne le SHA relu, la revue indépendante et les résultats CI.

Le README donne les étapes pour essayer le lot. La conception définit les
règles de sélection et de reprise. Le guide des manifestes donne les comptes
par langue, les sources et les rattachements d’édition.
[Chargement](../../README.md#cartes-et-impressions-réelles) ·
[Conception](specs/2026-12-01-real-card-seeder-design.md) ·
[Manifestes](../../database/seeders/data/cards-real/README.md)

## Vérifications du lot

Les tests PHP exécutent les commandes sur `gamestackr_testing` et interdisent
les requêtes HTTP non simulées. Les 600 impressions et leurs rattachements
proviennent du manifeste versionné. Le test du premier et du deuxième passages
remplace les médias source par un PNG généré localement. Il vérifie les
statistiques par jeu et par langue, l’intégrité des 23 démonstrations et
l’absence de nouveaux identifiants ou fichiers au deuxième passage. Entre
les deux passages, il modifie le nom, le masquage et le média d’une impression
par l’action utilisée pour éditer le catalogue.

Deux petits lots vérifient la reprise avec des écritures de stockage
contrôlées. La suppression physique d’un tirage et celle d’une image sur un
autre tirage donnent de nouveaux identifiants au chargement suivant. Un échec
du deuxième dépôt d’image est simulé après avoir écrit des octets partiels.
La commande échoue, l’ensemble des nouvelles lignes est annulé, les deux
nouveaux objets sont nettoyés et le fichier retouché préexistant est conservé.

`make test ARGS='tests/Feature/Cards/CardRealSeederTest.php'` a réussi avec
**9 tests et 139 assertions** en 98,54 s. Le test du lot complet a duré
95,89 s, deux passages et chargement des 23 démonstrations compris. La classe
utilise un schéma de test isolé, comme les tests du writer et des démonstrations.

La régression qui vérifie le libellé `EX BURST` a échoué avant correction sur
le texte de Bartz. Après correction, la suite
`make test ARGS='tests/Unit/RealCardManifestTest.php'` a réussi avec
**47 tests et 200 assertions**.

## Corrections après la revue du lot

Les 397 finitions attestées ont désormais un trait dans le catalogue. Le test
de la paire française EVO013 filtre séparément Rainbow Foil et Cold Foil et
retrouve leurs identifiants et jetons source. Au second passage, le filtre
retrouve aussi la finition ajoutée manuellement au tirage Cold Foil. Les
identifiants de toutes les affectations et les octets du visuel retouché
sont conservés. Les 203 impressions sans finition attestée gardent ce champ
vide. La préparation rejette une dimension de trait inconnue.

Les 51 faces Magic distinguent le coût imprimé de la valeur de mana et de
l’identité couleur calculées. Les six Magies françaises de _Darkwing Blast_
reprennent le sous-type indiqué par leur symbole. La définition de _Black
Feather Whirlwind_ indique « Continuous Spell ». Les deux faces du leader
Luke 005 FR portent une puissance de 4 et 7 PV.

Les 11 cas de régression ont échoué sur les anciennes données. Après
correction, `make test ARGS='--filter="RealCardManifestTest|CardRealSeederTest"'`
a réussi avec **66 tests et 1 090 assertions** en 125,46 s. Un passage ciblé
a ensuite vérifié les libellés des motifs Inkwash, Illustration Rare et
Poké Ball Reverse Holo parmi **607 assertions**. La comparaison complète
avec les douze manifestes au commit `9cf4b98` retrouve exactement les
changements ci-dessus, avec les mêmes identités physiques et médias.

## Contrôles de livraison

Le premier `make check` a atteint le délai Composer de 600 s. Le test du
lot complet avait réussi en 453,21 s dans la suite. Avec le schéma isolé,
le même scénario a réussi dans la suite en 98,06 s.

La relance a validé la localisation, Pint, PHPStan et **693 tests PHP avec
71 849 assertions** en 409,17 s. Les 30 tests frontend ont réussi. La commande
s’est arrêtée sur le formatage de trois fichiers Markdown, corrigé ensuite
par un passage ciblé de `vp fmt`. Après correction, `make npm ARGS='run check'`
a validé les 30 tests frontend, le formatage et le lint.
`make npm ARGS='run types:check'` a validé TypeScript.

Après les corrections de revue, `make check` a réussi de bout en bout.
La localisation, Pint (423 fichiers), PHPStan (308 fichiers), **703 tests
PHP et 72 606 assertions** en 437,91 s, les 30 tests frontend et TypeScript
ont passé. Le scénario des 600 impressions a duré 112,30 s. Le contrôle
de formatage a couvert 198 fichiers et le lint a vérifié 110 fichiers sans
avertissement ni erreur.

Après `make up`, `make test-storage` a réussi avec **3 tests et 51
assertions** en 1,33 s sur Garage réel.

## Délai de la CI après fusion

La CI de la PR 12 a exécuté les 703 tests PHP en 437,33 s. Sur le même
arbre fusionné dans `main` (`43fa339`), Composer a interrompu le processus
`artisan test` au bout de 600 s. Le test des 600 impressions avait réussi
en 195,76 s contre 103,24 s sur la PR. Le test de conservation du profil
de jeu après chargement est également passé de 23,68 s à 39,64 s.
[Exécution de la PR](https://github.com/kederiku/GameStack-TCG/actions/runs/46726229421) ·
[Exécution sur main](https://github.com/kederiku/GameStack-TCG/actions/runs/46728448070)

`make check` lance les tests PHP en deux processus successifs. Le premier
exécute les tests hors du groupe `catalog-seeders`. Le second exécute
les deux classes d’intégration de ce groupe, `CardRealSeederTest` et
`TcgCatalogSeederTest`. Chacune des deux commandes est soumise au délai
Composer de 600 s et échoue si sa sélection est vide. Sur la PR 12,
ces deux classes représentaient ensemble environ 231 s de tests.

La comparaison des listes XML de PHPUnit, jeux de données compris,
retrouve 679 cas dans la première sélection et 24 dans la seconde.
Leur intersection est vide et leur union contient exactement les 703
identifiants de la suite d’origine. `make test` sans filtre continue
d’exécuter la suite entière.

Sur le checkout local, `make check` a réussi. Le premier processus a
exécuté 679 tests et 13 386 assertions en 175,22 s. Le second a exécuté
24 tests et 59 220 assertions en 247,86 s. Le total retrouve les 703 tests
et 72 606 assertions de la PR 12. Les 30 tests frontend, le formatage,
le lint et TypeScript ont également réussi. Après `make up`,
`make test-storage` a validé 3 tests et 51 assertions en 1,27 s sur Garage.

## Chargement dans l’installation locale

Parmi les 80 rattachements d’édition requis, 23 étaient absents. Leur ajout
par les actions du catalogue s’est accompagné de 3 marchés, 3 catalogues,
6 extensions et 8 sorties. Le script a comparé les empreintes des lignes
avant de valider la transaction. La sortie générale en Chine continentale de
_Collection 151: Journey_ (zh-Hans) correspondait encore à la référence
d’origine. La correction ciblée remplace la période « Printemps 2025 » par
le 17 janvier 2025 et renseigne la source de l’éditeur.
[Annonce Pokémon Chine](https://www.pokemon.cn/tcg/product/15573.html)

Le premier `make seed-cards-real` a résolu et créé 600 impressions et ajouté
602 visuels. Le contrôle par préfixe retrouve exactement 50 impressions du
lot par jeu. Avec les 26 impressions et 29 images déjà présentes, la base
locale compte 626 impressions et 631 lignes d’images. La comparaison des
empreintes des 29 tables du catalogue retrouve pour seul changement d’une
ligne préexistante la correction de la sortie 151C.

Le deuxième `make seed-cards-real` a réutilisé les 600 impressions. Le
rapport compte zéro création et zéro retouche préservée sur ce chargement
local. Les empreintes des 29 tables et tous les identifiants sont restés
identiques à la capture prise après le premier passage.

Après la revue, une prévisualisation en lecture seule a isolé les 58
observations et la définition à corriger parmi les lignes créées par le
premier chargement. La transaction a vérifié leurs empreintes et les
anciennes valeurs avant d’appliquer la correction. La relance de
`make seed-cards-real` a réutilisé les 600 impressions. La comparaison des
29 tables avec la capture précédant la correction a retrouvé les 59 lignes
modifiées prévues, 19 nouveaux termes de finition et 397 affectations.
Toutes les autres lignes ont conservé leur empreinte. Le lot comporte
toujours 50 impressions par jeu et 602 images.

## Parcours navigateur public

Le parcours a couvert 19 fiches distinctes, dont une impression française
de chaque jeu. Les numéros, raretés et visuels ont été inspectés sur les
fiches. Les deux faces de _Delver of Secrets / Insectile Aberration_ et du
leader Luke Skywalker ont été ouvertes. Les impressions Pokémon JA, KO,
zh-Hans et TH affichaient les caractères de leur langue et leurs images.

Sur Mickey, la navigation de la variante 51/204 à la 208/204 a affiché
l’illustration distincte, la rareté Enchantée et la finition foil. Le zoom
de Mystherbe a ouvert son visuel, puis le lien d’édition a ramené aux
18 impressions françaises d’_Obsidian Flames_.

La fiche Bartz a révélé le code source `{exburstlabel}` dans le texte.
Les dix faces concernées, en français, anglais, allemand et italien,
impriment le même libellé `EX BURST`. Les dix observations et quatre textes
de référence reprennent ce libellé. Après le deuxième chargement, la même
correction a été appliquée à ces 14 lignes ajoutées localement. Le contrôle
transactionnel a vérifié leurs anciens champs et le delta attendu. La fiche
Bartz a ensuite affiché `EX BURST` dans le texte imprimé et les règles de
référence, avec le visuel chargé.
[Bartz 1-080H](http://localhost:8000/fr/final-fantasy-tcg/cartes/versions/real-final-fantasy-tcg-opus-i-fr-4a0616ef)

Après la correction des finitions, les filtres de l’édition française
_Bright Lights_ ont affiché chacun un seul tirage EVO013, Rainbow Foil
puis Cold Foil. La fiche de _Bloodfell Caves_ EN a affiché la valeur de
mana 0 et l’identité couleur B/R dans la référence, avec la mention
« Non imprimé » pour les deux observations. La fiche française
DABL-FR052 a affiché « Magie Continue » et sa référence anglaise
« Continuous Spell ». La navigation entre le recto et le verso du leader
Luke 005 FR a affiché la puissance de 4 et les 7 PV sur chaque face.

Les codes de pictogrammes graphiques tels que `{d}` dans Flesh and Blood
et `:rb_might:` ou `:rb_rune_mind:` dans Riftbound restent affichés en texte.
La console Vite a signalé un avertissement `createRoot` dupliqué pendant
les navigations.

## Données et limites

Le lot représente les 16 langues du référentiel, avec des répartitions par
jeu conditionnées par les preuves disponibles. Les impressions Yu-Gi-Oh!
ES, IT, PT, zh-Hans et zh-Hant, les faces Lorcana ES et la promotion Naruto
Mythos IT sont attestées mais insuffisamment documentées pour ce lot. La matrice
consigne également les promotions Magic hors sélection, notamment en arabe,
grec ancien, hébreu, latin et sanskrit.

Le dépôt contient les manifestes normalisés. Les images et les réponses brutes
restent locales. Le cache vérifié se trouve sous
`storage/app/private/cards-real/`. Un futur chargement hors ligne dépend
de la présence des fichiers conformes à l’empreinte du manifeste. Le cache
préparé pour cette intégration contient 596 fichiers distincts pour les 602
faces, soit 67 864 873 octets. `make prepare-cards-real` a vérifié les 602
entrées en réutilisant ces fichiers, avec zéro téléchargement. La disponibilité
ultérieure des URL dépend des fournisseurs.
