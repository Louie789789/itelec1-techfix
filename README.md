# TechFix — TECHFIX: Computer Repair Shop Management System (IT ELEC 1)

A Laravel + MySQL web application for tracking customer repair tickets, device diagnostics, technician assignments, and repair billing.

## Team Members
* **Rich Loue Y. Arapoc** — Project Lead / Database & Backend Architecture
* **Eric Tejas Inoc** — Hardware Repair Module & Seeding
* **Clark Amores** — Diagnostics & Ticket Workflow

## Tech Stack
* **Framework:** Laravel (PHP 8.2+)
* **Database:** MySQL (`techfix_db` via XAMPP)
* **Frontend:** Blade Templates (Upcoming M3)

## Database Schema Overview
* `customers` — Stores client contact details (`hasMany` devices)
* `technicians` — Stores shop technicians and specializations (`hasMany` repair tickets)
* `devices` — Tracks customer laptops/desktops (`belongsTo` customer, `hasMany` repair tickets)
* `repair_tickets` — Tracks repair status, issue descriptions, diagnosis notes, and costs (`belongsTo` device & technician)

## Local Setup Instructions
1. Clone the repository:
   ```bash
   git clone [https://github.com/Louie789789/itelec1-techfix.git](https://github.com/Louie789789/itelec1-techfix.git)
   cd itelec1-techfix
