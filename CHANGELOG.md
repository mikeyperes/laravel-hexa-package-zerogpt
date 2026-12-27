# Changelog

## 2.1.0 - 2026-12-27
- Changed: the settings page is Core's shared one: setup steps, the key, both switches and the test, one below the other. The address, the saved values and the answers of the test are the same. Needs Core 11.20.0.
- Added: each save writes a line to the activity log that says which switch changed. It was only in the system log before.
- Changed: the connection test is at `POST /zerogpt/settings/test` (`zerogpt.settings.test`). The old address `POST /zerogpt/test` is gone; nothing else called it.
- Removed: the save address no longer takes a key. The page saves it through Core's key field, as before.

## 2.0.11 - 2026-12-26
- Removed: the list `setting_keys` in the settings file. Nothing read it.

## 2.0.10 - 2026-09-08
- Added: This changelog starts here; earlier history is in Git.
