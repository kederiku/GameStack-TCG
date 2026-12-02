# Amélioration de GitHub Actions

**Objectif :** accélérer la préparation et faciliter le diagnostic de la CI,
en conservant le job obligatoire `ci` et tous les contrôles existants.

**Périmètre :** branche `codex/design-audit-fixes`, PR ouverte, aucune fusion
sans accord du propriétaire. La dernière exécution de référence est
`46893842159` : environ 18 min 30, dont 2 min 40 de préparation et 14 minutes
pour les deux groupes de tests PHP.

## Choix

Conserver un seul job avec `make init`, `make check` et `make test-storage`.
Le parallélisme des suites PHP demanderait des environnements indépendants
et une évolution du contrat du check obligatoire ; il est hors de cette passe.
Les caches ne remplacent ni l'installation depuis les lockfiles, ni le build,
ni les tests. Aucun assouplissement des transactions PostgreSQL.

- [x] Ajouter un cache BuildKit à partir du même fichier Compose, avec les
      mêmes UID/GID que Make. `make init` réutilise le builder puis conserve
      l'installation complète.
- [x] Monter uniquement les téléchargements Composer/npm dans un répertoire
      temporaire du runner via une surcharge Compose propre à la CI.
- [x] Exécuter les contrôles frontend avant les tests PHP longs.
- [x] Produire un résumé des étapes et conserver les diagnostics des
      conteneurs en cas d'échec, pendant sept jours.
- [ ] Vérifier syntaxe Actions, configuration Compose, cache et installation
      propre sur GitHub ; vérifier localement `make check`, `make assets`,
      `make up` puis `make test-storage`.
- [ ] Faire relire le delta, publier la branche et attendre la CI sur le
      dernier SHA ; laisser la PR ouverte.

## Points de revue

Cache absent ou inaccessible : l'installation complète reste possible.
Changement de lockfile : nouvelle clé, installation systématique.
Échec d'un contrôle : aucun succès masqué ; diagnostics et arrêt tentés.
PR externe : permissions minimales, aucun secret requis ni artefact sensible.
Environnement local : surcharge CI inactive par défaut, données préservées.

Les validations et mesures finales seront consignées dans la PR sur le SHA
effectivement testé. Les durées varient avec les runners ; aucun gain chiffré
n'est annoncé avant observation.

## Vérifications de configuration

- Actionlint 1.7.12 : syntaxe et expressions GitHub validées.
- Compose : surcharge valide ; chemins de cache confirmés dans les conteneurs.
- Plan Bake généré par `docker compose build --print app`, puis relu par
  Buildx ; mêmes contexte, Dockerfile, tag et UID/GID que Compose.
- Huit sondes exécutent les commandes shell du workflow avec un `make`
  substitué : succès et code d'échec 23 conservés pour installation, contrôles,
  stockage et arrêt ; stdout et stderr présents dans les logs.
- Résumé vérifié avec résultats `failure`, `skipped` et échec du cleanup.
- Revue indépendante : cache inaccessible traité par repli vers `make init`,
  délais bornés et upload des diagnostics déplacé après l'arrêt des services.

Les tests applicatifs restent séquentiels sur `gamestackr_testing`. Le cache
GitHub et ses permissions réelles sont vérifiés par l'exécution distante ;
les sondes locales ne simulent pas le service GitHub.

Validation locale avant publication : `make check` réussi (708 tests PHP,
72 674 assertions ; 42 tests frontend ; Pint, PHPStan, lint et TypeScript),
`make assets` réussi, puis `make up` et `make test-storage` réussis
(3 tests, 51 assertions). Aucun changement de comportement visuel dans cette
passe CI ; les contrôles navigateur de la passe design restent applicables.
