SHELL := /bin/sh
.DEFAULT_GOAL := help
ifeq ($(shell uname -s),Linux)
export DOCKER_UID ?= $(shell id -u)
export DOCKER_GID ?= $(shell id -g)
endif
DC := docker compose --profile local
RUN := $(DC) run --rm --no-deps app
EXEC := $(DC) exec app
ARGS ?=

.PHONY: help env init up down stop restart logs ps admin artisan composer npm shell migrate seed seed-cards-demo prepare-cards-real seed-cards-real test test-storage check build assets translations format storage-init storage-password

help: ## Afficher les commandes disponibles
	@awk 'BEGIN {FS = ":.*## "} /^[a-zA-Z_-]+:.*## / {printf "  %-12s %s\n", $$1, $$2}' $(MAKEFILE_LIST)

env: ## Créer .env s’il n’existe pas
	@test -f .env || cp .env.example .env

init: env ## Installer le projet puis démarrer tous les services
	$(DC) build app
	$(DC) stop app vite queue service-status
	$(DC) up -d --wait postgres mailpit
	$(RUN) composer install --no-interaction --prefer-dist
	$(RUN) php artisan config:clear
	$(RUN) php docker/initialize-key.php
	$(MAKE) storage-init
	$(RUN) php artisan localization:check
	$(RUN) php artisan migrate --force
	$(RUN) php artisan localization:sync-languages
	$(RUN) sh -c 'test -L public/storage || php artisan storage:link'
	$(RUN) npm ci
	$(RUN) npm run build
	$(DC) up -d --wait

up: env storage-init ## Démarrer les services (après make init)
	$(DC) stop service-status
	$(DC) up -d --wait

storage-init: env ## Initialiser Garage sans effacer les objets ni renouveler les accès
	$(RUN) php docker/garage/configure.php
	$(DC) up -d --wait garage
	$(RUN) php docker/garage/initialize.php
	$(RUN) php artisan config:clear

storage-password: env ## Renouveler le mot de passe Web UI (fichier privé garage/login.txt)
	$(RUN) php docker/garage/configure.php --password
	$(DC) up -d --no-deps --force-recreate garage-webui

down: ## Arrêter les services en conservant la base et les images
	$(DC) down --remove-orphans
	@rm -f public/hot

stop: ## Suspendre les services sans supprimer les conteneurs
	$(DC) stop
	@rm -f public/hot

restart: ## Redémarrer les services
	$(DC) restart

logs: ## Suivre les logs (ARGS=app pour un service)
	$(DC) logs -f $(ARGS)

ps: ## Afficher l’état des services
	$(DC) ps

admin: ## Créer un administrateur (saisie interactive)
	$(EXEC) php artisan app:create-admin

artisan: ## Exécuter Artisan : make artisan ARGS='route:list'
	$(EXEC) php artisan $(ARGS)

composer: ## Exécuter Composer : make composer ARGS='show'
	$(RUN) composer $(ARGS)

npm: ## Exécuter npm : make npm ARGS='run types:check'
	$(RUN) npm $(ARGS)

shell: ## Ouvrir un shell dans l’application
	$(EXEC) bash

migrate: ## Exécuter les migrations
	$(EXEC) php artisan migrate

seed: ## Charger ou rétablir le catalogue TCG de référence
	$(EXEC) php artisan db:seed

seed-cards-demo: ## Ajouter les cartes de démonstration manquantes en local
	$(EXEC) php artisan cards:seed-demo

prepare-cards-real: ## Préparer le cache local des images des cartes réelles
	$(EXEC) php artisan cards:prepare-real

seed-cards-real: ## Charger les cartes réelles depuis le cache vérifié
	$(EXEC) php artisan cards:seed-real

test: ## Exécuter les tests dans une base PostgreSQL dédiée
	$(RUN) php artisan config:clear
	$(RUN) php artisan test $(ARGS)

test-storage: ## Vérifier le cycle des images sur Garage réel (après make up)
	$(RUN) php artisan config:clear
	$(RUN) php artisan test tests/Integration/GarageStorageTest.php

check: ## Vérifier PHP, frontend, types et tests
	$(RUN) php artisan localization:check
	$(RUN) composer run-script --timeout=600 test
	$(RUN) npm run check
	$(RUN) npm run types:check

build: ## Construire l’image Docker
	$(DC) build app

assets: ## Compiler les assets de production
	$(RUN) npm run build

translations: ## Générer les routes, les dictionnaires et les types React
	$(RUN) npm run translations:export

format: ## Formater PHP et frontend
	$(RUN) composer lint
	$(RUN) npm run check:fix
