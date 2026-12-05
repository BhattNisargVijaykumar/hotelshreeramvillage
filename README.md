# Hotel Shree Ram Village (હોટલ શ્રી રામ વિલેજ)

Responsive bilingual (**Gujarati + English**) restaurant website built with **HTML5, CSS3, JavaScript, PHP (PDO), and MySQL / phpMyAdmin**.

## Project Structure

- `index.php` — Main responsive website (Hero carousel, Specialty Gujarati Thali, Live Serving & Family Selfie Spot, Dynamic Menu, Online Table Booking, Meet Our Management, Location Map, Contact Form, and Footer)
- `config/db.php` — MySQL PDO connection settings (pre-configured for XAMPP/phpMyAdmin)
- `includes/data_loader.php` — Loads settings, menu categories/items, and management team from MySQL (with clean fallback if DB isn't imported yet)
- `api/book_table.php` — Saves Online Table Booking submissions to `table_bookings`
- `api/send_message.php` — Saves Contact messages to `contact_messages`
- `bullhorn/index.php` — Management Panel (`/bullhorn`) to dynamically add/edit/remove menu items, check & update table reservations, update owner names/designations/photos, and view contact messages
- `database/shreeramvillage.sql` — Complete MySQL schema + seed data (`utf8mb4_unicode_ci`)
- `assets/css/style.css`, `assets/js/main.js`, `assets/images/*` — Styling, interactions, and photography assets

## Setup with XAMPP & phpMyAdmin

1. Copy or point your Apache DocumentRoot / folder to `f:\shreeramvillage` (e.g., `C:\xampp\htdocs\shreeramvillage` or an Apache VirtualHost).
2. Start **Apache** and **MySQL** in the **XAMPP Control Panel**.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
4. Click **Import** → choose `database/shreeramvillage.sql` → click **Go**.
   - This creates the `shreeramvillage` database with `site_settings`, `menu_categories`, `menu_items`, `table_bookings`, `contact_messages`, and `management_team`.
5. If your MySQL username/password differs from `root` / `""`, update `config/db.php`.
6. Open `http://localhost/shreeramvillage/` in your browser (all bookings, messages, and menu items are managed directly via phpMyAdmin).
