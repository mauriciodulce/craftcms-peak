.PHONY: start stop vendor-reinstall initial demo install-all composer artisan dev build npm logs clear backup-db lint format help
.DEFAULT_GOAL := help

# Everything runs through DDEV (Craft 6 runs on Laravel: Craft commands go through `ddev artisan craft:*`).

## start : ddev start
start:
	ddev start

## stop : ddev stop
stop:
	ddev stop

## vendor-reinstall : remove vendor and composer install
vendor-reinstall:
	ddev exec rm -rf vendor && ddev composer install

## initial : .env, composer, app key, craft install, npm + build
initial:
	@test -f .env || cp .env.example .env
	ddev composer install
	@grep -q '^APP_KEY=base64:' .env || ddev artisan key:generate
	ddev artisan craft:install
	ddev npm install && ddev npm run build

## demo : load the demo content (replaces the current database)
demo:
	ddev import-db --file=database/demo/demo.sql.gz
	cp -R database/demo/images/. public/images/
	ddev artisan craft:up

## install-all : ddev composer install and npm install
install-all:
	ddev composer install && ddev npm install

## composer : use for ddev composer commands
composer:
	ddev composer \
	$(filter-out $@,$(MAKECMDGOALS)) $(MAKEFLAGS)

## artisan : use for ddev artisan commands (Craft: make artisan craft:up)
artisan:
	ddev artisan \
	$(filter-out $@,$(MAKECMDGOALS)) $(MAKEFLAGS)

## dev : vite dev with HMR
dev:
	ddev npm run dev

## build : vite build
build:
	ddev npm run build

## npm : use for ddev npm commands
npm:
	ddev npm \
	$(filter-out $@,$(MAKECMDGOALS)) $(MAKEFLAGS)

## logs : show ddev logs
logs:
	ddev logs

## clear : clear caches, run migrations and apply project config
clear:
	ddev artisan craft:clear-caches asset asset-indexing-data transform-indexes compiled-classes compiled-templates compiled-views data temp-files
	ddev artisan craft:up

## backup-db : export the database with DDEV
backup-db:
	@mkdir -p storage/backups
	ddev export-db --file=storage/backups/craft-db-$$(date +%Y%m%d-%H%M%S).sql.gz

## lint : Laravel Pint (check only)
lint:
	ddev php vendor/bin/pint --test

## format : Laravel Pint (fix)
format:
	ddev php vendor/bin/pint

help: Makefile
	@sed -n 's/^##//p' $<

%:
	@:
# ref: https://stackoverflow.com/questions/6273608/how-to-pass-argument-to-makefile-from-command-line
