# Vérification de la finition des fiches de carte

Finition du 1er décembre 2026 sur la branche
`codex/card-catalogue-and-variants`, à partir de
`c9c0fdf6e99f97202969cb6b4b18922a2ca41c60`. La section 7 de la
[conception approuvée](specs/2026-11-30-card-catalogue-and-variants-design.md#7-navigation-et-fiche-publiques)
et le [plan de finition](plans/2026-12-01-card-polish.md) définissent la portée.

## Présentation

Les règles précèdent les variantes dans la fiche et dans le DOM. Le jeu reste
nommé dans le fil d’Ariane. Les caractéristiques suivent une grille de
définitions à deux ou trois colonnes, avec des chiffres tabulaires. La largeur
des textes longs est limitée à `65ch`. Une flèche
décorative signale les liens de variantes. Le libellé du zoom est souligné au
survol et au focus clavier. Le titre d’impression distinct, les badges, les
libellés complets et les visuels entiers sont préservés.

## Confirmation navigateur

Le contrôleur a vérifié la version locale en thème sombre dans le navigateur
intégré après l’ensemble des retouches.

- **Nami standard, 1440 × 1000.** Les règles précèdent les variantes. Les
  caractéristiques s’affichent sans encadrés imbriqués. Le paragraphe de règles
  est limité à `65ch`, soit environ 606 px, avec un interligne de 24 px. Le
  contraste mesuré pour le libellé de caractéristique sur son panneau est de
  7,13:1.
  Entrée ouvre le zoom. Échap le ferme et rend le focus au bouton, dont
  l’anneau de 3 px est visible.
- **Nami parallèle, 390 × 844.** Le lien de variante ouvre une URL distincte.
  La fiche conserve OP01-016, les valeurs 2000 et 1000, DON!! et le texte de
  repli. La largeur du contenu reste de 390 px.
- **Urza, 820 × 1180.** Le verso sélectionné utilise `side=back` et affiche
  Urza Planeswalker, le fragment « Haut », la loyauté 7 et les six blocs
  attendus, dont les valeurs +2, +1, 0, −3 et −10. Le lien d’assemblage ouvre
  l’ancre `#assembly-demo-urza-meld`.
  Les liens des membres sont présents et le panneau tient dans la largeur
  disponible.

Le serveur Vite affiche toujours l’avertissement de développement connu sur
le double appel à `createRoot` lors du HMR. Cette confirmation couvre les
trois tailles et le navigateur indiqués.

## Vérifications automatisées

- `make check` réussit. La localisation, Pint (396 fichiers), PHPStan, les
  600 tests PHP (70 511 assertions), les 30 tests frontend, le formatage, le
  lint et TypeScript passent. Les tests PHP utilisent `gamestackr_testing`.
- `make assets` réussit en 3,70 s avec 2 400 modules transformés.
  Le build signale l’absence du module optionnel Fontaine pour optimiser les
  polices de repli.
- `git diff --check` passe sur le delta.

## Périmètre des vérifications

Le lanceur Impeccable n’a pas pu charger son moteur dans cet environnement.
La conception approuvée, les composants voisins et les tokens du projet ont
servi de référence. Les tests de rendu et de navigation existants couvrent
les valeurs, la transcription et les sélections. La suite locale Garage
reste hors de cette passe de présentation.
