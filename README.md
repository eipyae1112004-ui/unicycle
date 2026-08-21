# UniCycle — Web Platform for Recycling Academic Materials

A student-team marketplace where students can post, browse, and buy secondhand academic materials (textbooks, uniforms, and other course items) instead of throwing them away at the end of a semester. Built as a mini-project for a full-stack web development module.

## What it does

- **Browse & shop** — a marketplace page (`marketplace_01/`) lists items by category with a shopping cart flow.
- **Accounts** — registration and login (`login_register/`), with profile editing (`edit_profile/`, `profile_01/`).
- **Selling** — students can post their own items for sale (`post/`).
- **Checkout** — cart management, a payment step, and order cancellation/success states (`cart/`, `payment_01/`, `cancel/`, `success/`).

## Tech stack

- **Backend:** PHP (`mysqli`), procedural per-module scripts
- **Database:** MySQL — schema + seed data in [`userdata.sql`](./userdata.sql)
- **Frontend:** HTML, CSS, vanilla JavaScript

## My role

I worked on the web platform end of this team project: the marketplace/shopping flow, cart and payment pages, and the PHP/MySQL backend wiring behind login, profile editing, and product listings. A teammate built the companion Android app (Java, RESTful APIs) that talks to the same backend.

## Running it locally

This is a classic PHP/MySQL app — it expects a local server stack like XAMPP/WAMP:

1. Drop this folder into your server's web root (e.g. `htdocs/unicycle`).
2. Import [`userdata.sql`](./userdata.sql) into MySQL to create the `userdata` database and seed a few test products/users.
3. Start Apache + MySQL and visit `http://localhost/unicycle/login_register/`.

> Note: `login_register/config.php` uses default local XAMPP credentials (`root` / no password) and will also auto-create the schema on first run if `userdata.sql` hasn't been imported yet. Test user records in the seed data are placeholders, not real accounts.

## Demo

See the demo video on the project's portfolio page for a walkthrough of the marketplace, cart, and checkout flow.
