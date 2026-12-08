# TechFix Computer Repair Shop Management System

Laravel + MySQL system for a local computer and cellphone repair shop: public pages, repair requests with ticket tracking, an admin area, and a JSON web service.

## Features
- Public pages: Home, About, Catalog (search + category filter), Contact Us
- Repair request form (database transaction, validation, session flash) and Track Status page
- Admin catalog management at `/admin/catalog` (create, list, edit, delete with confirmation)
- Admin ticket queue at `/admin/tickets` with search (customer, ticket number, serial) and status filter
- Quick status update per ticket (Pending, Diagnosing, In Progress, Completed, Released)
- Ticket edit page: technician, diagnosis notes, status, and parts/service line items with automatic total
- Ticket deletion with confirmation (its line items are deleted too)
- JSON endpoint: `GET /api/catalog` (optional `?search=` and `?category=`)

## Requirements
PHP 8.2+, Composer, MySQL (XAMPP), Git

## Setup
1. `git clone https://github.com/Louie789789/itelec1-techfix.git` and `cd itelec1-techfix`
2. `composer install`
3. Copy `.env.example` to `.env` (`copy .env.example .env` on Windows, `cp .env.example .env` on Mac/Linux)
4. In `.env` set `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=techfix_db`, `DB_USERNAME=root`, `DB_PASSWORD=` (blank for XAMPP)
5. Start Apache and MySQL in XAMPP and create an empty database `techfix_db`
6. `php artisan key:generate`
7. `php artisan migrate:fresh --seed`
8. `php artisan serve` then open http://127.0.0.1:8000

## Pages
| URL | Purpose |
|---|---|
| `/` , `/about`, `/catalog`, `/contact` | Public pages |
| `/request` | Submit a repair request |
| `/status` , `/status/{id}` | Track a repair ticket |
| `/admin/catalog` | Manage catalog items |
| `/admin/tickets` | Ticket queue, search, status filter and status update |
| `/admin/tickets/{id}/edit` | Diagnosis, technician, line items and total |
| `/api/catalog` | Catalog as JSON |

Run `php artisan route:list` to see every route.

## Admin usage
- `/admin/catalog`: Add Catalog Item, Edit, and Delete (a confirmation page appears before anything is deleted).
- `/admin/tickets`: search by customer, ticket number or serial; change a ticket's status from the dropdown; Edit opens diagnosis notes and line items.
- `/api/catalog`: read-only JSON, e.g. `/api/catalog?category=Upgrades`.

## Known limitation
The `/admin` pages have no login. Anyone who knows the URL can open them. Statuses can also be moved in any order.

## Milestone tags
m1, m2, m3, m4, m5, m6

## Group
TechFix: Rich Louie Y. Arapoc, Clark Kent Amores, Eric T. Inoc

Never commit `.env` or any file containing passwords. Use `.env.example` instead.
 
 
- Run `php artisan migrate:fresh --seed` on a fresh database. 
 
- Rich Louie Y. Arapoc - Project Lead / Database & Backend Architecture 
- Clark Kent Amores - Hardware Repair Module & Seeding 
- Eric Tejas Inoc - Diagnostics & Ticket Workflow 
 
- Verified M5 and M6 milestone tags (`m5` and `m6`). 
