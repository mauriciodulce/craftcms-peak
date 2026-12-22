<p align="center">
  <img src="public/visuals/statamic-peak-logo.svg" width="220" alt="Peak Logo" />
</p>

> 🚧 **Under construction.** This is an early draft of the Craft CMS port of Peak.

> **Credits.** Peak for Craft CMS is a port of [Statamic Peak](https://github.com/studio1902/statamic-peak). Peak, its design, templates, content model and documentation are the work of [Rob de Kort](https://github.com/robdekort) and [Studio 1902](https://1902.studio). This port brings that work to Craft CMS.

## Start out on top!

Peak is your personal development sherpa. It's an opinionated starter kit for all your Craft CMS sites. It's design agnostic but comes bundled with tools like Tailwind CSS and AlpineJS and a workflow you can use to build anything you want. Peak features a page builder, a rich collection of starter templates, fields, entry types, SEO functionality, configuration and more to get you started on your clients' site straight away. Peak is easy to extend or edit to fit your clients' website needs and will drastically improve your development speed.

The aim of Peak is to make it easy to start new projects as they often share much of the same principles. Whether you're new to Craft CMS or a veteran, there will be something interesting in here for you. Please participate and discuss on how to make our websites better.

[Read the docs](https://peak.1902.studio).

## Installation

Craft CMS 6 is currently in beta. Peak for Craft CMS ships with a [DDEV](https://ddev.com) config (PHP 8.6, PostgreSQL 18, Node.js 24), the local environment recommended by Craft.

```bash
git clone https://github.com/mauriciodulce/craftcms-peak.git my-site
cd my-site
make start
make initial
```

`make initial` creates your `.env`, installs the Composer dependencies, generates the app key, runs `craft:install` (which applies the project config in `config/craft/project`) and builds the frontend assets.

### Without DDEV

You can also use [Laravel Herd](https://herd.laravel.com) or any other LAMP/LEMP environment, with any database [supported by Craft CMS 6](https://craftcms.com/docs/6.x/requirements.html): MySQL, MariaDB or PostgreSQL. This project is developed with PostgreSQL. You need PHP 8.5 or later, Composer and Node.js.

```bash
git clone https://github.com/mauriciodulce/craftcms-peak.git my-site
cd my-site
composer install
cp .env.example .env
php artisan key:generate
```

Set your database connection (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) and `APP_URL` in `.env`, then:

```bash
php artisan craft:install
npm install
npm run build
```

## Commands

The `Makefile` runs everything through DDEV. Run `make` to list all commands.

| Command | Description |
|---|---|
| `make start` / `make stop` | Start or stop DDEV |
| `make initial` | First install: `.env`, Composer, app key, Craft install, npm and build |
| `make install-all` | `ddev composer install` and `ddev npm install` |
| `make dev` | Vite dev server with HMR |
| `make build` | Vite build |
| `make clear` | Clear caches, run migrations and apply project config (`craft:up`) |
| `make backup-db` | Export the database to `storage/backups` |
| `make lint` / `make format` | Laravel Pint |
| `make composer …` / `make npm …` / `make artisan …` | Run any Composer, npm or Artisan command in DDEV |

## Contributing
Contributions and discussions are always welcome, no matter how large or small.

Read more about [how you can contribute](https://peak.1902.studio/other/contributing.html) here.

## License
Peak for Craft CMS is licensed under the GNU General Public License v3.0. Please see [License File](LICENSE) for more information. Craft CMS itself is commercial software and has its own license.
