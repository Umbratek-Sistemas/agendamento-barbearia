# Barbershop Appointment Booking System

A complete online appointment booking system with an administrative back office, built with **PHP 8+, CodeIgniter 4.7.4, MySQL, Bootstrap 5, and vanilla JavaScript**, ready to deploy on Hostinger shared hosting.

## What the system does

**Public page (`/`)**
- Customers choose a service, view genuinely available time slots (calculated in real time, with no scheduling conflicts), enter their details, and confirm the appointment.
- After confirming, they see a success page with the appointment code and a button to confirm via WhatsApp.
- If the customer provides an email address, they automatically receive a confirmation email.

**Back office (`/admin`)**
- Protected login (`/admin/login`).
- Dashboard showing the day's appointments, pending appointments, and monthly revenue.
- Create and edit services and prices.
- Configure opening hours for each day of the week (with an optional lunch break) and block specific dates/holidays.
- View all appointments, filter by date/status, and confirm, cancel, or mark appointments as completed.

## Preconfigured services (seed data)

| Service | Price | Duration |
|---|---:|---:|
| Haircut | R$ 35.00 | 40 min |
| Beard Trim | R$ 15.00 | 20 min |
| Eyebrow Shaping | R$ 5.00 | 10 min |
| Hairline Trim | R$ 10.00 | 15 min |
| Hair Coloring | R$ 15.00 | 20 min |
| Hair Straightening | R$ 35.00 | 45 min |
| Highlights with Haircut | R$ 100.00 | 90 min |
| Platinum Blonde with Haircut | R$ 130.00 | 120 min |

You can edit prices and durations, and add or remove services under **Admin > Services**.

## Default opening hours (seed data)

Tuesday through Saturday, 9:00 AM–7:00 PM, with a lunch break from 12:00 PM–1:00 PM (on Saturdays, open until 5:00 PM with no lunch break). Closed on Sundays and Mondays. All hours can be edited under **Admin > Hours**.

## Default admin login

- **Email:** `admin@barbearia.com`
- **Password:** `admin123`

**Change this password as soon as you deploy the website** (see the "Changing the admin password" section below).

---

## How to deploy on Hostinger

### 1. Create the database

In hPanel, go to **Databases > MySQL Databases**. Create a database and a database user, then note the host, username, password, and database name.

### 2. Upload the files

Upload **all project files** to the server (using the hPanel File Manager or FTP), preferably to a directory outside `public_html`, and point your domain to the project's `public/` directory (in hPanel: **Domains > Manage > Change Document Root** to `.../public`). This is important for security: the rest of the project (`app/`, `system/`, etc.) should not be publicly accessible.

If you prefer a simpler setup and cannot change the document root, copy the contents of the `public/` directory into `public_html/`, and place the rest of the project (`app`, `system`, `writable`, etc.) in a directory **above** `public_html`. Then adjust `public/index.php` as described in the CodeIgniter documentation (`FCPATH`/`../app`).

### 3. Configure the `.env` file

Rename the `env` file (without the leading dot) to `.env` and edit the following settings:
- `app.baseURL` → your website URL
- `database.default.*` → the database credentials from step 1
- `barbearia.nome` and `barbearia.whatsapp` → the barbershop's name and the WhatsApp number that will receive appointment notifications

### 4. Create the database tables

There are two options:

**Option A — via terminal (SSH), if available on your hosting plan:**
```bash
php spark migrate --all
php spark db:seed DadosIniciaisSeeder
```

**Option B — without terminal access (phpMyAdmin):**

Import the `sql/instalacao.sql` file (located in the project root) into the database you created, using phpMyAdmin. It creates all tables and inserts the services, opening hours, and default admin user.

### 5. Permissions

Make sure the `writable/` directory (and its subdirectories) has write permissions (usually 755; if you encounter an error, try 775). CodeIgniter uses this directory for cache files, sessions, and logs.

### 6. Test the installation

Visit your domain: the appointment booking page should appear. Go to `/admin/login` to access the back office.

---

## Changing the admin password

Generate a hash for your new password (you can run this in any PHP environment, including locally):

```php
<?php echo password_hash('your_new_password', PASSWORD_DEFAULT);
```

Copy the generated hash and update it in phpMyAdmin:

```sql
UPDATE usuarios SET senha = 'PASTE_THE_HASH_HERE' WHERE email = 'admin@barbearia.com';
```

## Email delivery

By default, the system uses PHP's `mail()` function, which works on Hostinger without additional configuration. If emails end up in spam or are not delivered, configure SMTP in `.env` (there is a commented example in the `env` file) using an email account on your domain (for example, Hostinger's Titan Email).

## WhatsApp integration

The system does not use the official WhatsApp Business API (which is paid and requires approval). Instead, it uses `wa.me` links, which open a conversation with a pre-filled message. This is used both by customers to confirm their appointments and by you, from the admin panel, to contact customers directly from the appointment details page.

## Project structure

```text
app/Controllers/Agendamento.php        → public appointment booking flow
app/Controllers/Admin/                 → back office (Auth, Dashboard, Servicos, Horarios, Agendamentos)
app/Libraries/AgendaService.php        → available time-slot calculation (core business logic)
app/Models/                            → ServicoModel, AgendamentoModel, HorarioFuncionamentoModel, BloqueioHorarioModel, UsuarioModel
app/Views/publico/                     → booking wizard and success page
app/Views/admin/                       → admin panel pages
app/Views/emails/confirmacao.php       → confirmation email template
app/Database/Migrations/               → database table structure
app/Database/Seeds/DadosIniciaisSeeder.php → initial data (services, opening hours, admin)
sql/instalacao.sql                     → alternative installation via phpMyAdmin
```

## Technical note about `vendor/`

This project uses the CodeIgniter 4 "framework" distribution (which already includes the `system/` directory, so Composer is not required for it to run). The only two external core dependencies (`laminas/laminas-escaper` and `psr/log`) are already included in the `vendor/` directory with a minimal autoloader. You do not need to run `composer install` for the website to work.

If you prefer, you can run `composer install` on the server to generate Composer's official autoloader. The project will continue to work normally either way.
