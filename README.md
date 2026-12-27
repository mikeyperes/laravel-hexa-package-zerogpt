# laravel-hexa-package-zerogpt

Asks ZeroGPT how much of a text was written by AI and returns the percentages and the sentences it marks. It keeps no results.

## Identity

- Kind: Laravel package, a connector to one outside service
- Package slug: `zerogpt`
- Composer name: `hexawebsystems/laravel-hexa-package-zerogpt`
- PHP namespace: `hexa_package_zerogpt`
- Version: `2.1.0`
- Installed on: Code, Publish

## Required packages and tools

- PHP `^8.2`.
- `hexawebsystems/laravel-hexa-core` `^11.20.0`: the settings page, guarded web requests (`SafeOutboundHttpClient`), encrypted credentials, settings, the AI usage record (`AiTransactionRecorder`), sign-in checks and the package list.

## Features

### AI detection

`ZeroGptService::detect($text)` gives `success`, `message` and `data`: `is_human_written` and `fake_percentage` (0 to 100), `ai_words`, `text_words`, `sentences` (the ones ZeroGPT marks as AI) and `raw` (its own answer). It refuses without an API key or when the package is off. Main file: `src/Services/ZeroGptService.php`.

### Debug mode

With debug mode on, only the first three sentences are sent.

## How it is used

Every route needs a signed-in user whose role allows that route name (`web`, `auth`, `locked`, `system_lock`, `two_factor`, `role`).

| Route | Name | What it does |
| --- | --- | --- |
| `GET /raw-zerogpt` | `zerogpt.raw` | A page to try a text |
| `POST /zerogpt/detect` | `zerogpt.detect` | Checks `text`, at least 10 characters |
| `GET /zerogpt/settings` | `zerogpt.settings` | The settings page |
| `POST /zerogpt/settings` | `zerogpt.settings.save` | Saves the settings |
| `POST /zerogpt/settings/test` | `zerogpt.settings.test` | The connection test: checks a two-word text with the saved key |

It also adds a card to Core's settings page. The package has no commands.

## Settings

Changed on the settings page:

- The ZeroGPT API key: stored encrypted by Core's credential store as `zerogpt`, `api_key`. The older setting `zerogpt_api_key` is read only when that is empty.
- `zerogpt_enabled`: on or off. Default: `enabled` in the config, `true`.
- `zerogpt_debug_mode`: debug mode. Default off.
- `zerogpt_status`: the answer of the last connection test, without the key.

`config/zerogpt.php` holds `version`, `enabled` and `api_url`.

## Stored data

No tables. Core keeps the settings and credentials.

## What it calls

- `api.zerogpt.com`.
- Hexa Core: `SafeOutboundHttpClient`, `CredentialService`, `Setting`, `AiTransactionRecorder` (one entry per check or test), `PackageRegistryService` and the shared settings page in `Library\ServiceSettings`, which `SettingsService` fills in.

## Code layout

- `src/Services`: the ZeroGPT client.
- `src/Http/Controllers`: the pages and their actions.
- `src/Providers`: registration.
- `config`, `routes`, `resources/views`: defaults, routes and pages.

## Tests

Covered: the connection test, safe failures, what a detection returns, the settings page, its switches and who may open it, and the sign-in checks of the routes.

Run from the application root: `php scripts/test-packages.php --package=laravel-hexa-package-zerogpt`
