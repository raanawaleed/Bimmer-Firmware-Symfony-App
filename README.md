# Bimmer Firmware Symfony App

## Requirements

* PHP 8.2+
* Composer
* MySQL
* Node.js

## Installation

```bash
git clone repo
cd project
composer install
npm install
npm run dev
```

## Setup Database

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```

## Run Project

```bash
symfony server:start
```

## Frontend

http://localhost:8000/software-download

## Admin Panel

http://localhost:8000/admin

## Features

* Firmware matching (safe)
* Admin panel (easy to use)
* Preview before saving firmware
* Audit logs (track all changes)
* Vue.js frontend

## Managing Firmware

1. Go to Admin
2. Click "Software Versions"
3. Add / Edit
4. Use Preview before saving

## Safety

System prevents incorrect firmware installation using:

* Hardware detection
* Version matching
* Compatibility validation

## API

POST /api/software/version

Payload:
{
"version": "3.3.5",
"hwVersion": "CPAA_2022.10.10"
}
