# Drupal 11 – Task 1: Custom Theme

This repository contains a minimal custom theme **`icecream_custom`** for Drupal 11.

## What’s included

- Base theme: **Olivero**
- One Twig override: `templates/block--page-title-block.html.twig`
- Tiny CSS file: `css/style.css`
- Theme logo: `logo.svg`

## Why this meets the spec

1. Followed the Drupal theming docs and best practices.
2. Improved a simple “ice-cream” theme variant by adding a custom title and logo.
3. Created/updated a Twig template (block override) while keeping Olivero layout intact.
4. Kept changes super simple and non-invasive.
5. Looked at core/base theme patterns for reference.

## Install

```bash
composer install
vendor/bin/drush cr
vendor/bin/drush theme:enable icecream_custom -y
vendor/bin/drush config:set system.theme default icecream_custom -y
vendor/bin/drush cr
php -S 127.0.0.1:8080 -t web web/.ht.router.php
```
