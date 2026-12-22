# Contributing
Contributions and discussions are always welcome, no matter how large or small.

Peak for Craft CMS is a port of [Statamic Peak](https://github.com/studio1902/statamic-peak) by [Studio 1902](https://1902.studio). This repo contains the Craft CMS project itself.

## Repo structure

| Location | Purpose |
| --- | --- |
| `/` | The Craft CMS 6 project (Laravel) that gets installed for users. |
| `/config/craft/project/` | The project config: sections, entry types, fields and volumes. |
| `/resources/views/` | The Blade templates and components. |

## Development environment
Use the included [DDEV](https://ddev.com) config and run `make start && make initial`. [Laravel Herd](https://herd.laravel.com) or any other LAMP/LEMP environment works as well, see the [README](README.md#without-ddev).

When you change the content model in the control panel, commit the updated files in `config/craft/project/`. After pulling changes, run `make clear` (or `php artisan craft:up`) to apply them.

Maintaining the changelog and tagging releases is something the maintainer(s) of the project do.

## Docs
This port doesn't have its own documentation yet. Refer to the [Peak docs](https://peak.1902.studio).
