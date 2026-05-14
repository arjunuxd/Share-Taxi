# 🚕 Share Taxi

> **Ride Together. Save Together.**
> A beginner-friendly ride-sharing web application built with PHP, MySQL, Bootstrap 5, and vanilla JavaScript.

---

## ✨ Features

- 🔐 **User Authentication** — Register, login, and logout with secure sessions
- 🚕 **Offer a Ride** — Post your route, date, time, seats, and price
- 🔍 **Browse Rides** — View all available rides with live search/filter
- 🎫 **Book a Seat** — Reserve seats with dynamic total price calculation
- 📊 **Personal Dashboard** — Track your rides offered and bookings made
- 📱 **Responsive Design** — Works on desktop, tablet, and mobile
- 🛡️ **Security First** — Prepared statements, bcrypt passwords, XSS protection

---

## 🛠️ Tech Stack

| Layer        | Technology                          |
|--------------|-------------------------------------|
| Backend      | PHP 8+ (MySQLi, Sessions)           |
| Database     | MySQL 5.7+                          |
| Frontend     | Bootstrap 5.3, CSS3, JavaScript ES6 |
| Fonts        | Syne (headings) · DM Sans (body)    |
| Local Server | XAMPP / WAMP / MAMP / Laragon       |

---

## 📁 Project Structure

```
share-taxi/
│
├── index.php          ← Home page — hero, stats, ride preview
├── login.php          ← User login
├── register.php       ← New user registration
├── ride.php           ← Browse all available rides
├── add_ride.php       ← Post a new shared ride
├── book.php           ← Book a seat on a ride
├── dashboard.php      ← Personal dashboard (rides + bookings)
├── logout.php         ← Destroy session and redirect
├── db.php             ← MySQL database connection
├── database.sql       ← DB schema + sample data
│
├── css/
│   └── style.css      ← Custom styling and design tokens
│
├── js/
│   └── main.js        ← Search filter, price calc, UI interactions
│
└── images/            ← (reserved for future assets)
```

---

## ⚙️ Requirements

Before you begin, make sure you have:

- **PHP** 7.4 or higher
- **MySQL** 5.7 or higher
- A local development server — one of:
  - [XAMPP](https://www.apachefriends.org/) *(recommended for beginners)*
  - [WAMP](https://www.wampserver.com/)
  - [MAMP](https://www.mamp.info/)
  - [Laragon](https://laragon.org/)

---

## 🚀 Getting Started

Follow these 5 steps to run the project locally.

### Step 1 — Start your local server

Open **XAMPP Control Panel** (or equivalent) and start:

- ✅ **Apache**
- ✅ **MySQL**

---

### Step 2 — Place the project files

Copy the `share-taxi/` folder into your server's web root directory:

| Server  | Web Root Location              |
|---------|-------------------------------|
| XAMPP   | `C:/xampp/htdocs/`            |
| WAMP    | `C:/wamp64/www/`              |
| MAMP    | `/Applications/MAMP/htdocs/` |
| Laragon | `C:/laragon/www/`             |

After copying, your path should look like:
```
C:/xampp/htdocs/share-taxi/
```

---

### Step 3 — Set up the database

1. Open your browser and go to: `http://localhost/phpmyadmin`
2. In the left sidebar, click **"New"**
3. Enter database name: **`share_taxi`** → click **"Create"**
4. Select the `share_taxi` database → click the **"Import"** tab
5. Click **"Choose File"** → select **`share-taxi/database.sql`**
6. Scroll down and click **"Go"**

This will create all tables and load sample data automatically.

---

### Step 4 — Configure the database connection

Open `db.php` and update the credentials to match your setup:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');    // ← Your MySQL username
define('DB_PASS', '');        // ← Your MySQL password (blank by default in XAMPP)
define('DB_NAME', 'share_taxi');
```

> ✅ The default XAMPP MySQL credentials are `root` with no password — no changes needed.

---

### Step 5 — Open the application

Visit in your browser:

```
http://localhost/share-taxi/
```

You're all set! 🎉

---

## 🔐 Demo Accounts

Use these pre-loaded accounts to explore the app immediately.

> **Password for all accounts:** `password123`

| Name          | Email                | Role   |
|---------------|----------------------|--------|
| Ravi Kumar    | ravi@example.com     | Driver |
| Priya Sharma  | priya@example.com    | Driver |
| Arjun Mehta   | arjun@example.com    | Driver |

> Any registered user can both **offer** rides and **book** rides.

---

## 📄 Pages Reference

| Page        | URL             | Login Required | Description                    |
|-------------|-----------------|----------------|--------------------------------|
| Home        | `index.php`     | No             | Landing page with ride preview |
| Register    | `register.php`  | No             | Create a new account           |
| Login       | `login.php`     | No             | Sign into your account         |
| View Rides  | `ride.php`      | No             | Browse all available rides     |
| Add Ride    | `add_ride.php`  | ✅ Yes          | Post a new shared taxi route   |
| Book a Ride | `book.php`      | ✅ Yes          | Reserve seats on a ride        |
| Dashboard   | `dashboard.php` | ✅ Yes          | View your rides and bookings   |
| Logout      | `logout.php`    | ✅ Yes          | End your session               |

---

## 🗄️ Database Schema

### `users`
| Column       | Type         | Description            |
|--------------|--------------|------------------------|
| `id`         | INT (PK)     | Auto-increment user ID |
| `name`       | VARCHAR(100) | Full name              |
| `email`      | VARCHAR(150) | Unique email address   |
| `password`   | VARCHAR(255) | Bcrypt hashed password |
| `phone`      | VARCHAR(20)  | Contact number         |
| `created_at` | TIMESTAMP    | Registration date      |

### `rides`
| Column            | Type          | Description                      |
|-------------------|---------------|----------------------------------|
| `id`              | INT (PK)      | Auto-increment ride ID           |
| `driver_id`       | INT (FK)      | References `users.id`            |
| `from_location`   | VARCHAR(150)  | Pickup location                  |
| `to_location`     | VARCHAR(150)  | Drop location                    |
| `ride_date`       | DATE          | Date of the ride                 |
| `ride_time`       | TIME          | Departure time                   |
| `seats_available` | INT           | Remaining bookable seats         |
| `price_per_seat`  | DECIMAL(10,2) | Cost per passenger               |
| `status`          | ENUM          | `active`, `full`, `cancelled`    |
| `notes`           | TEXT          | Optional driver notes            |
| `created_at`      | TIMESTAMP     | Listing creation time            |

### `bookings`
| Column         | Type      | Description               |
|----------------|-----------|---------------------------|
| `id`           | INT (PK)  | Auto-increment booking ID |
| `ride_id`      | INT (FK)  | References `rides.id`     |
| `passenger_id` | INT (FK)  | References `users.id`     |
| `seats_booked` | INT       | Number of seats reserved  |
| `status`       | ENUM      | `confirmed`, `cancelled`  |
| `booked_at`    | TIMESTAMP | Time of booking           |

---

## 🛡️ Security

| Feature          | Implementation                                 |
|------------------|------------------------------------------------|
| Password storage | `password_hash()` with bcrypt algorithm        |
| SQL injection    | All queries use **MySQLi prepared statements** |
| XSS protection   | All output escaped with `htmlspecialchars()`   |
| Authentication   | PHP session-based with redirect guards         |
| Access control   | Protected pages redirect unauthenticated users |

---

## 💡 Customisation Tips

| What to change         | Where to look                                 |
|------------------------|-----------------------------------------------|
| Currency symbol (₹)    | Search & replace `₹` across all `.php` files  |
| App name / branding    | `navbar-brand` in each page + CSS variables   |
| Colour scheme          | CSS variables at the top of `css/style.css`   |
| Max seats per ride     | Validation in `add_ride.php` (currently 1–8)  |
| Database credentials   | `db.php`                                      |
| Reset to sample data   | Re-import `database.sql` in phpMyAdmin        |

---

## 🔭 Possible Extensions

- [ ] Cancel a booking or ride
- [ ] Star ratings for drivers
- [ ] Email notifications on booking
- [ ] In-app messaging between driver and passenger
- [ ] Google Maps route preview
- [ ] Admin panel for managing users and rides
- [ ] REST API for a mobile app

---

## 🐛 Troubleshooting

**"Connection failed" error**
→ Make sure MySQL is running in XAMPP and credentials in `db.php` are correct.

**Blank page or PHP errors**
→ Temporarily add this at the top of any page to see errors:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

**Database import fails**
→ Make sure you created the `share_taxi` database *before* importing the SQL file.

**Rides not showing**
→ Sample rides use `CURDATE()` — they are set for today and tomorrow, so they always appear fresh on import.

---

## 📝 License

This project is open source and free to use for learning and personal projects.

---

<div align="center">

Made with ❤️ for beginner PHP developers

</div>