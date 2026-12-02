# UCC IT Portal

## Student Information
- **Duo Number:** Duno2
- **Member 1 Name:** DIAN PATTERSON
- **Member 1 ID:** 20241932
## Project Description
A Laravel web portal for the UCC IT Department. Public users can view courses, staff directory, admissions, social and contact pages. Admin users can manage courses, manage staff, and view contact messages.

Built with Laravel, Blade, MySQL, and PWA features (manifest, service worker, offline page).

## Setup Steps

### 1. Clone the repository
```bash
git clone https://github.com/Dane10-IT/ucc-it-portal-phase2.git
cd ucc-it-portal-phase22. Install dependenciesbashcomposer install3. Copy environment filebashcp .env.example .env4. Configure .env settings
Open .env and set:envAPP_NAME="UCC IT Portal"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ucc_phase2
DB_USERNAME=root
DB_PASSWORD=5.

## Project Description
A Laravel web portal for the UCC IT Department. Public users can view courses, staff directory, admissions, social and contact pages. Admin users can manage courses, manage staff, and view contact messages.

Built with Laravel, Blade, MySQL, and PWA features (manifest, service worker, offline page)

### 1. Clone the repository
```bash
git clone https://github.com/Dane10-IT/ucc-it-portal-phase2.git
cd ucc-it-portal-phase2

Install dependencies
composer install

Copy environment file
cp .env.example .env

Configure .env settings
Open .env and set:
APP_NAME="UCC IT Portal"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ucc_phase2
DB_USERNAME=root
DB_PASSWORD=

Generate key and migrate with seed
php artisan key:generate
php artisan migrate --seed

 Link storage
php artisan storage:link+

Run the app
php artisan serve

Admin Test Login
Email:admin@ucc.edu.jm
Password:password


Task
Project Planning and Task Breakdown
Routes and Auth Fix, dashboard redirect
Courses CRUD, Admin Create Edit Delete
Staff CRUD, Admin Create Edit Delete
Messages View, Admin
Public Pages, Courses, Staff, Admissions, Contact, Social
Database Migrations and Seeders
PWA Config, manifest, service worker, offline page
Testing, route list, migrate fresh seed, serve
GitHub Setup and README

AI Use StatementI used only Meta AI to generate ideas, explain Laravel and PWA concepts, draft and debug PHP Blade JavaScript and config, help plan tasks, and give feedback on README language.
I did my own research too, I checked each suggestion against my code and docs, so I did not follow blindly.

Prompt Log
Meta AI ideas for pages and features, kept my structure, rejected extra pages.
Meta AI explained Laravel routing controllers Blade migrations seeders and PWA manifest service worker, kept simple explanation, rejected complex package.
Meta AI drafted and debugged PHP Blade JavaScript and config for routes Courses Staff Messages and table style, kept my fields, rejected image upload and full CSS.
Meta AI helped plan tasks and GitHub checklist, kept my repo name, rejected public repo.
Meta AI gave feedback on README language, kept clear headings, rejected duo certification and changed to solo.

This is my own work except Meta AI help above. I researched, understood, tested it, and take responsibility.
Name: DIAN PATTERSON
ID: 20241932
Signature: D.Patterson
Date: 12/02/2026


