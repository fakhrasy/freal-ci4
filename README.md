# FReal — CodeIgniter 4 Buy & Sell App

[![CI](https://github.com/fakhrasy/freal-ci4/actions/workflows/ci.yml/badge.svg)](https://github.com/fakhrasy/freal-ci4/actions/workflows/ci.yml)
A buy-and-sell (jual-beli) web application built with CodeIgniter 4 for the
Web Programming (Pemrograman Web) course at Cyber University.

## Features

- Buy form (`/beli`) with server-side validation and a printable receipt
- Sell form (`/jual`) to list items into the session catalog
- Shared catalog helper with Rupiah price formatting
- Form error feedback and mobile-friendly layout

## Screenshots

![Buy form](docs/screenshots/1-form-beli.svg)
![Buy receipt](docs/screenshots/3-nota-beli.svg)
![Sell form](docs/screenshots/4-form-jual.svg)

## Tech Stack

PHP 8, CodeIgniter 4, HTML/CSS

## Run Locally

This repository contains the application layer (`app/`). Drop it into a
fresh CodeIgniter 4 appstarter project, copy `.env.example` to `.env`,
then run:

```bash
composer install
php spark serve
```

## Highlights

- Server-side form validation with friendly error feedback on both flows
- Printable buy receipt and a session-based sell catalog
- Shared catalog helper with Indonesian Rupiah price formatting
- CI lints every PHP file (`php -l`) on each push

## Repository Structure

```
app/Controllers/     Beli (buy) and Jual (sell) controllers
app/Helpers/         Catalog + Rupiah formatting helper
app/Views/           Forms, results, receipt, shared layout parts
app/Config/Routes.php   Route definitions
docs/screenshots/    UI screenshots used above
.env.example         Environment template (no real values)
.github/workflows/ci.yml   PHP syntax CI
```

## Roadmap

- [ ] Persist the catalog in a database instead of the session
- [ ] Add product photos and search/filter on the catalog
- [ ] Unit tests for the catalog helper and validation rules

## Author

Fakhri Rasyid — Information Systems and Technology, Cyber University.
