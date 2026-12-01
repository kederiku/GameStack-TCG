# Vérification du catalogue de cartes

Branche `codex/card-catalogue-and-variants`, intégration du 1er décembre 2026.
La base Git vérifiée est `c9fab5a6b2a67ff73dee39deb5c9336700037eb5`.
La livraison prévoit une PR ouverte pour les essais utilisateur, avec le SHA
relu, la conclusion de la revue indépendante et le lien vers la CI sur ce SHA.

Le [plan](plans/2026-11-30-card-catalogue-and-variants.md) et la
[conception](specs/2026-11-30-card-catalogue-and-variants-design.md) définissent
les parcours. Le [guide de démonstration](../../database/seeders/data/cards-demo/README.md)
décrit les sources et la portée des observations.

## Essayer en local

Sur une installation neuve, lancer `make init`. Sur une installation qui utilise
déjà l’historique de migrations actuel, lancer `make up` puis `make migrate`.
Reprendre les [étapes du README](../../README.md#cartes-et-impressions-de-démonstration)
pour charger le catalogue de référence puis ses exemples avec `make seed` et
`make seed-cards-demo`. La commande de démonstration vérifie ses parents avant
d’écrire et préserve les retouches, les masquages et les médias existants.
Le jeu local a été inspecté après peuplement et réexécution. Il compte
23 impressions visibles sur 12 jeux, 2 assemblages et 28 visuels AVIF présents.
Les visuels neutres portent le type et le texte alternatif de démonstration.

- Dans _ROMANCE DAWN_ (édition anglaise), ouvrir Nami standard puis sa variante
  parallèle. Les deux URLs identifient des impressions différentes au même
  numéro OP01-016.
- Dans _Spark of Rebellion_ (édition anglaise), ouvrir Luke Skywalker, passer
  du recto au verso, puis changer la langue de l’interface. Les règles suivent
  la face et la sélection est conservée.
- Dans _Wings of the Captain_ (édition anglaise), vérifier sur Hyouzou le type
  de référence `Merfolk`, le type observé `Fish-Man` et le compteur non imprimé.
- Dans _The Brothers’ War_, ouvrir l’assemblage d’Urza et suivre le membre
  « Haut » vers le verso du fragment. Les quatre fragments Mewtwo de
  _SWSH Black Star Promos_ ouvrent l’assemblage V-UNION.
- Dans Filament, depuis une édition, créer une carte simple. Ajouter une
  variante cosmétique et une variante mécanique avec sa source. Éditer une
  observation de transcription, téléverser un visuel et publier la version.

## Vérifications automatisées locales

Les tests PHP ciblent exclusivement `gamestackr_testing`. Le rapport de PR
consigne les résultats de la CI distante et l’état de la revue indépendante.

| Commande            | Résultat local                                                                                                                         |
| ------------------- | -------------------------------------------------------------------------------------------------------------------------------------- |
| `make check`        | Code 0. Localisation, Pint, PHPStan, 600 tests PHP et 70 511 assertions en 292,55 s, 30 tests frontend, formatage, lint et TypeScript. |
| `make assets`       | Build réussi en 4,15 s lors de la vérification sur `ff31604`.                                                                          |
| `make up`           | Huit services sains. Les volumes existants sont conservés.                                                                             |
| `make test-storage` | Garage réel après `make up`, 3 tests et 51 assertions réussis en 1,36 s.                                                               |

Le dernier contrôle complet utilise le délai Composer de 600 s décrit
ci-dessous. Les vérifications antérieures comprennent une passe complète
sur `ff31604` avec 599 tests PHP et le test Filament ciblé du complément de
libellés (43 assertions). La modification du lanceur de tests a également
passé la vérification du stockage réel.

Les scénarios ajoutés à l’intégration vérifient l’annulation du graphe simple
quand le numéro imprimé échoue après création, une clé libre dans les trois
espaces du même jeu, les libellés de positions et les états vides FR/EN, le
rendu visible des langues de repli et la préservation d’une saisie plus récente
qu’une réponse de filtre.

## Corrections de la revue finale

La fiche et la liste d’édition utilisent chacune une transaction PostgreSQL
en lecture seule au niveau `REPEATABLE READ`. Les sélections, leurs chargements
par lots et la réponse Inertia voient le catalogue au même instant. Une édition
validée en cours de lecture apparaît à la requête suivante. Une fiche ouverte
juste avant un masquage peut donc encore présenter la révision publique précédente.
Le stockage conserve le fonctionnement des URL Garage déjà connues.

Si un appelant ouvre lui-même une transaction, PostgreSQL peut déjà avoir
fixé son isolation. Le middleware compare alors les snapshots au début et à
la fin de la lecture. Il rend une réponse 503 si leur ensemble de transactions
visibles change. Une écriture sans rapport avec le catalogue peut provoquer ce
refus conservateur dans une transaction englobante en `READ COMMITTED`. Les
deux routes HTTP ordinaires ouvrent leur propre transaction.

La première CI a reçu un 503 sur une extension masquée et deux réponses
inexploitables par Inertia. Les tests de lecture utilisant `RefreshDatabase`
ouvrent leur transaction avant la création des fixtures. En `READ COMMITTED`,
une seconde connexion qui valide un XID, même sans toucher de ligne, peut
interrompre la lecture. Un test sur `gamestackr_testing` reproduit le 503 lors
du chargement du jeu. Ces six suites ouvrent désormais leurs fixtures en
`REPEATABLE READ` avant la première requête. Le même commit concurrent laisse
alors la réponse 404 pour l’extension masquée et 200 pour l’extension visible.
Les écritures de la fixture restent lisibles dans sa propre transaction.
Pour vérifier un changement validé par une autre connexion entre deux
requêtes HTTP, il faut utiliser une fixture sans transaction englobante,
comme dans les tests de concurrence sur schéma isolé.

Le contrôle ciblé de ces fixtures et des tests de concurrence a réussi
avec 46 tests et 1 481 assertions. Le cas positif de concurrence a également
passé la vérification finale du snapshot après son explicitation en
`REPEATABLE READ` (3 tests et 135 assertions sur la classe). Une première
passe locale de `make check` sur ce correctif a atteint le délai Composer de
300 s après 545 succès affichés. Le résultat de la CI de la PR est rattaché
au SHA testé.

La CI suivante sur `e7a0fbc` a validé toute la classe `PublicCatalogTest`,
y compris la régression HTTP. Composer a ensuite interrompu le processus
`artisan test` au délai de 300 s. Le contrôle complet local du même code avait
réussi avec 600 tests PHP et 70 511 assertions en 293,65 s. La classe suivante
dans l’ordre d’exécution, `TcgCatalogSeederTest`, avait pris environ 120 s
sur la CI précédente et 136 s en local. Collision affiche les résultats
groupés par classe. Le journal interrompu ne permet donc pas d’identifier la
méthode en cours au moment de la coupure.

Dans `make check`, Composer accorde désormais 600 s à chaque processus lancé
par son script `test`, dont la suite PHP complète. Cette limite finie couvre
les variations mesurées entre machines. Un processus bloqué peut prendre
jusqu’à dix minutes avant l’arrêt par Composer. Le plafond de 30 minutes du
job CI reste applicable à l’ensemble de ses étapes.

Les tests Filament exercent les liens sourcés entre impressions depuis leurs
deux extrémités, les identifiants externes et leur rendu public. Les choix
d’impression affichent leur clé, leur numéro et leurs traits. La recherche
d’impressions et de parties retourne au plus 50 résultats par terme et résout
aussi l’option sélectionnée. Les tests de visibilité vérifient les parents
masqués. À ordre égal, les capacités suivent leur ordre d’insertion dans les
règles et la transcription copiée.

Une portée de source référence un marché existant. L’écriture conserve un
verrou partagé sur sa ligne jusqu’au commit. Une tentative de suppression
doit attendre puis vérifier chaque table porteuse de sources. Les anciennes
preuves dont la portée de marché est introuvable sont écartées à la lecture
publique. Les exemples d’Urza ajoutent, après le bloc statique, les cinq
capacités de loyauté dans l’ordre du texte éditeur. Un nouveau passage du seed
recrée un bloc réservé absent et préserve le texte modifié d’un bloc existant.
[Notes de publication de Wizards of the Coast](https://magic.wizards.com/en/news/feature/the-brothers-war-release-notes)

Les exemples contiennent des résumés et des transcriptions partielles. Les
essais locaux ne mesurent pas la capacité en production. La collection
personnelle, les prix, le moteur de règles et l’ajout de jeux relèvent de
travaux ultérieurs. Les observations navigateur ci-dessous précisent la
couverture des thèmes et des données de démonstration.

## Navigation vérifiée

- **Catalogue et fiches publiques.** L’extension de référence a été inspectée
  à 1440 × 1000 et 390 × 844 avant l’intégration de la liste de cartes. La
  liste de l’édition de test affichait trois impressions et une après
  recherche. Le changement de langue a conservé la recherche, la langue
  imprimée et, sur une fiche, la face, l’état et l’assemblage sélectionnés.
  Le passage à l’édition anglaise vide, puis le retour aux trois impressions
  de l’édition française, a également été essayé sur mobile.
- **Clavier et affichage.** Entrée ouvre le zoom, Échap le ferme et rend le
  focus au bouton. Flèche droite puis Espace sélectionnent le verso. À
  390 × 844, un long titre japonais passe à la ligne avec sa langue indiquée.
  La largeur du contenu reste celle de la fenêtre hors barre de défilement.
  Le visuel absent garde un état vide lisible. Le zoom s’ajuste au mobile.
  La fiche distingue `0`, « Inconnu » et une valeur symbolique.
- **Assemblages.** Le clic amène au panneau et son ancre survit aux retours
  d’historique et aux deux sens du changement de langue. Le panneau restait
  visible à 390 × 844. Les exemples Urza et Mewtwo affichent chacun une seule
  partie de résultat. Le membre d’Urza pointe au verso. Le test
  `PublicCardVisibilityTest` couvre le masquage d’un assemblage devenu
  incomplet. Dans Filament, la publication d’un panorama sans membres a
  été refusée, puis acceptée après ajout des deux membres.
- **Administration.** Le parcours Chrome sur un jeu synthétique a couvert
  création et traduction d’une référence, création d’une carte simple
  depuis une édition, variantes cosmétique et mécanique, ajout du verso,
  transcription saisie dans le formulaire et conservée à la réouverture,
  téléversement, publication puis masquage. L’interface anglaise a affiché
  la même référence et les mêmes membres avec ses propres libellés. Les
  données synthétiques ont retrouvé leurs champs et visibilités initiaux
  après les essais publics. Le média de démonstration reste sur la version
  synthétique masquée.

Le contrôle final dans Chrome a couvert les nouveaux formulaires français sur
des fiches synthétiques masquées. La recherche d’impressions a affiché les clés
et les numéros des variantes. Une relation éditoriale entre deux impressions a
été créée avec ses notes et sa source d’observation, puis rouverte avec les
mêmes valeurs. Sur la définition, l’identifiant externe `QA-REFERENCE-002`,
son système `qa-local` et son URL locale étaient présents après enregistrement,
rechargement et réouverture. Les fiches sont restées masquées. Ce parcours a
également révélé le texte générique de l’onglet sans relation. Le test Filament
vérifie désormais son titre et sa description en français et en anglais.

Après réexécution du seed, le navigateur intégré a ouvert _Urza, Lord
Protector_ avec l’assemblage sélectionné, puis _The Mightstone and Weakstone_
sur le placement du fragment inférieur au verso. Sous Vite, les deux fiches
affichaient un seul résultat de loyauté 7, le bloc statique puis les cinq
résumés dans l’ordre +2, +1, 0, −3, −10. La transcription du fragment
indiquait toujours « Non relevé ».

### Portée des essais navigateur

Le thème sombre du site a été utilisé en navigation interactive. Le thème
clair a été examiné sur des pages SSR statiques temporaires avec les vrais
composants et les feuilles de style compilées, en bureau et sur mobile. Ce
contrôle couvre la lisibilité et la mise en page statiques. Le thème clair
hydraté reste hors des essais effectués. Lors de l’essai additionnel des
nouvelles lignes de démonstration dans Filament, Chrome a répondu
`cgWindowNotFound`. La fenêtre est ensuite redevenue observable pendant
une navigation active de l’utilisateur. Le contrôle administrateur disponible
porte sur les données synthétiques.

Avec le serveur de développement Vite après HMR, la console a signalé un
double `createRoot` sur une fiche et à l’ouverture de l’accueil. Le diagnostic
a trouvé le point d’entrée `app.tsx` sous deux URL de module, dont une horodatée
par HMR. Le démarrage partagé et sa configuration sont identiques à ceux de
la base Git. L’auto-import de React Refresh était absent du bundle inspecté.
Sur le bundle de production, la console est restée sans erreur ni avertissement
à l’ouverture et après le parcours Urza. Le zoom clavier, le lien ancré, le
passage FR → EN et le verso du membre « Haut » ont fonctionné. Le panneau
contenait un seul résultat de loyauté 7. À 390 × 844, la largeur du contenu
et celle de la fenêtre hors barre de défilement étaient toutes deux de 375 px.
Dans l’édition, la recherche `Urza` a retourné deux impressions qui contiennent
la référence assemblée au verso, puis `225` a ramené la liste à une impression.
La saisie pendant un retard réseau est couverte par le test automatisé de
réconciliation du formulaire.
Le serveur Vite a été rétabli après ce contrôle.

## Décisions d’intégration

| Moment                                    | Décision et motif                                                                                                                                                                                                                                                                                               | Coût si le choix doit être revu                                                                              |
| ----------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------ |
| Départ                                    | Réutiliser la branche dédiée et le checkout propre.                                                                                                                                                                                                                                                             | Isoler le travail dans un autre checkout et déplacer le delta.                                               |
| Départ                                    | Insérer les fixtures anciennes en SQL avant l’application des migrations. Les modèles courants attendent des colonnes futures. Le SQL de test reste sur `gamestackr_testing` et les fixtures courantes utilisent les actions.                                                                                   | Adapter les fixtures de montée de version au schéma historique exact.                                        |
| Départ                                    | Relancer les services existants après avoir constaté l’absence de PostgreSQL, puis reprendre la validation.                                                                                                                                                                                                     | Temps de diagnostic et de relance. La base et les volumes sont conservés.                                    |
| Tâche 1                                   | Conserver le profil générique effectif d’un jeu déjà muni de références même lorsque son profil stocké est nul.                                                                                                                                                                                                 | Une réattribution silencieuse changerait la validation de règles existantes.                                 |
| Tâches 1 et 3                             | Introduire d’abord `lock_version` et ses valeurs par défaut, puis appliquer le verrou optimiste avec les patchs de traduction.                                                                                                                                                                                  | Reprendre la séquence de migration et de mise à jour des éditeurs.                                           |
| Tâche 1                                   | Ajouter `game_id` aux fixtures SQL du schéma final et réutiliser les schémas isolés pour la migration. Les assertions d’origine gardent leur portée.                                                                                                                                                            | Recréer des fixtures compatibles avec les contraintes du schéma.                                             |
| Tâche 1                                   | Protéger les alternatives de filtres PHPUnit par les guillemets intérieurs à `ARGS`. Sans ces guillemets, le shell interprète la barre verticale comme un pipeline.                                                                                                                                             | Le contrôle ciblé échoue avant PHPUnit et doit être relancé.                                                 |
| Tâches 1 et 2                             | Contenir le premier correctif de revue et reprendre la validation JSON imbriquée avec l’extension déjà prévue du validateur partagé. Un objet vide ne valide plus comme une liste vide.                                                                                                                         | Avancer le correctif dans le validateur partagé si un appel précédent dépend de cette distinction.           |
| Tâche 2                                   | Les observations de texte imprimé admettent plusieurs langues, notamment pour le nom, les types littéraux et les blocs. Les autres valeurs restent typées. `known` porte une valeur, dont une liste vide peut faire partie. `absent` et `unknown` n’en portent aucune. Une observation omise reste non relevée. | Réviser le contrat de transcription et ses données avant la première diffusion.                              |
| Tâches 2 et 3                             | Garder `card_part_id` et la relation `part`. Vérifier dès le brouillon les langues de transcription et leurs suppressions, puis la cardinalité lors de la publication.                                                                                                                                          | Adapter les relations de modèle, les contraintes et les usages des éditeurs.                                 |
| Tâche 4                                   | Le média est `overview` et `provided` par défaut, avec texte alternatif traduisible, crédit facultatif et la liste fermée de sources existante. Le côté absent peut être dérivé de l’état. Des propriétaires ou côtés contradictoires sont rejetés.                                                             | Modifier formulaire et valeurs par défaut avant la mise en service des médias.                               |
| Tâche 5                                   | Comparer la version des parties, blocs et placements supprimés sous verrou et conserver leur version d’origine dans le formulaire. L’éditeur sépare les métadonnées des parties et de leurs blocs ordonnés.                                                                                                     | Réviser les suppressions partielles si des appelants ne peuvent pas fournir les versions requises.           |
| Tâches 7 et 8, contrat préparé en tâche 5 | Compléter le DTO public fermé avec les sous-titres, descriptions, dates et références externes des règles, les crédits, traits de face, langues, métadonnées physiques et relations sourcées. Les relations publiques gardent le sens des observations enregistrées.                                            | Ajuster la projection et ses écrans avant V1. La base ne dépend pas de cet ajout au DTO.                     |
| Tâche 6                                   | Réserver aussi les ancêtres des propositions de nouvelles valeurs dans `CardCopyData`, avec les langues en premier et relecture après verrou. L’orchestration vise les trois graphes d’édition concernés.                                                                                                       | Reprendre le calcul des parents et revérifier les actions de copie et leur ordre de verrouillage.            |
| Tâche 6                                   | Mesurer la profondeur légitime des champs Livewire imbriqués et garder une limite finie qui accepte la saisie ordinaire. Les limites de taille, d’appels et de composants restent explicites.                                                                                                                   | Reprendre la structure du formulaire ou ajuster la limite après mesure d’un nouveau chemin légitime.         |
| Tâche 7                                   | Créer une entrée réelle minimale `games/card.tsx` dès l’ajout de la route pour satisfaire Inertia et Vite. La tâche d’interface étend ce même fichier.                                                                                                                                                          | Décaler la création du point d’entrée et les vérifications associées.                                        |
| Tâche 7                                   | Charger les membres et résultats publics avec contraintes, puis revalider leur statut et l’appartenance au graphe. Retirer le panneau entier dès qu’il devient incohérent et recalculer la sélection à partir des panneaux rendus.                                                                              | Revoir la cohérence des lectures et les cas concurrents qui pourraient exposer une donnée privée.            |
| Tâche 8                                   | Laisser Inertia défiler vers l’ancre d’un assemblage sélectionné lors du changement de langue. Réutiliser la pagination du catalogue et afficher la vue exacte de chaque membre.                                                                                                                                | Corriger l’option de défilement ou la projection du placement et revérifier les deux sens FR/EN.             |
| Tâche 8                                   | Vérifier le thème clair sur une fixture SSR avec les vrais composants et styles. Le thème d’usage public reste sombre.                                                                                                                                                                                          | Réaliser une vérification hydratée si le produit propose ce thème.                                           |
| Intégration                               | Générer les clés laissées vides sous le verrou du jeu dans les trois espaces concernés. À la réception d’un filtre, garder uniquement la saisie de recherche modifiée depuis l’envoi et appliquer les facettes reçues.                                                                                          | Reprendre la règle de sélection de clé ou la synchronisation du filtre sans modifier les données existantes. |
