<p align="center">
  <img src="logo/L1.png" alt="Clone Tracker logo" width="420">
</p>

# Clone Tracker

Clone Tracker is a PHP and MySQL web application for checking whether an electronic device is original or a clone. A user enters a device's serial number, and the system looks it up in a product database and reports the result.

It was built as a university project by undergraduate students of SLTC Research University, Sri Lanka.

## Features

- **Device check:** look up a serial number and see whether the device is original, fake or not found.
- **User accounts:** registration, login and logout, with hashed passwords and PHP sessions.
- **Three portals:** separate login and dashboard pages for customers, sellers and manufacturers.
- **Product database:** sample data covering manufacturers, companies, categories, shops, sellers and products.
- **Seller and manufacturer forms:** page designs for entering device and selling details (interface only, see [Known limitations](#known-limitations)).

## Tech stack

| Layer | Technology |
| --- | --- |
| Backend | PHP (MySQLi with prepared statements) |
| Database | MySQL / MariaDB |
| Frontend | HTML, CSS, JavaScript, jQuery 3.3.1, Bootstrap 3.3.7 |
| Icons and fonts | Font Awesome, Boxicons, Google Fonts |

Bootstrap, the icons and the fonts load from CDNs, so pages need an internet connection to display correctly.

## Getting started

### Requirements

- [XAMPP](https://www.apachefriends.org/), or any setup with Apache, PHP and MySQL/MariaDB. The main database was exported from PHP 8.2 and MariaDB 10.4.
- Git

### Installation

1. Clone the repository into your web server's root folder. For XAMPP on Windows:

   ```bash
   cd C:/xampp/htdocs
   git clone https://github.com/Madhawa17/Parking-Management-System.git clone-tracker
   ```

2. Start **Apache** and **MySQL** from the XAMPP Control Panel.

3. Open [phpMyAdmin](http://localhost/phpmyadmin) and create two empty databases, then import the matching file into each:

   | Database | Import file | Used for |
   | --- | --- | --- |
   | `signup` | `sql/signup.sql` | User accounts |
   | `clone_tracker` | `sql/clone_tracker.sql` | Products and serial numbers |

4. Check the database settings. The defaults are host `localhost`, user `root` and an empty password. If yours differ, change them in both places:

   - `lib/DataSource.php` for the `signup` database
   - `search.php` for the `clone_tracker` database

5. Open <http://localhost/clone-tracker/> in your browser.

## Usage

1. Select **Register** on the home page and create an account.
2. Select **Login**, then choose a role: Customer, Seller or Manufacturer.
3. On the dashboard, select **Check Now** under a device type.
4. Enter a serial number and select **Check Status**.

Try these serial numbers from the sample data:

| Serial number | `Sold_States` | Result |
| --- | --- | --- |
| `A0001` | `YES` | Original device |
| `A0002` | `NO` | Fake device |
| `X9999` | No record | Serial number not found |

The result depends only on the `Sold_States` column of the `products` table: `YES` is reported as original, and any other value as fake.

## Database structure

The `clone_tracker` database has seven related tables. Table names are spelled as they appear in the schema.

```mermaid
erDiagram
    manufacturer ||--o{ company : "has"
    company ||--o{ brand_products : "offers"
    catogery ||--o{ brand_products : "groups"
    brand_products ||--o{ products : "includes"
    seller ||--o{ shop : "runs"
    shop ||--o{ products : "stocks"
```

The separate `signup` database has one table, `tbl_member`, which stores user accounts.

## Project structure

```text
├── index.php                 Entry point, loads Home.html
├── Home.html                 Landing page
├── about.html                Team page
├── selecting.html            Role selection
├── user-registration.php     Sign up
├── login.php                 Customer login
├── login2.php                Seller login
├── login3.php                Manufacturer login
├── account.php               Customer dashboard
├── account2.php              Seller dashboard
├── account3.php              Manufacturer dashboard
├── search.php                Serial number check
├── selling_info.html         Seller form
├── device_info.html          Manufacturer form
├── logout.php                Ends the session
├── Model/                    Registration and login logic for each role
├── lib/DataSource.php        Database connection and query helper
├── sql/                      Database exports
├── assets/, images/, logo/   Styles and images
└── vendor/jquery/            jQuery
```

## Known limitations

This is a learning project and is not ready for production use.

- The seller and manufacturer forms do not save anything to the database yet.
- Roles are not enforced. All accounts share one table, so any user can log in through any of the three portals.
- `search.php` can be opened without logging in.
- Only serial numbers can be checked. IMEI lookup is not implemented, although the dashboard mentions it.
- "Remember Me", "Forgot password?" and several navigation links are placeholders.
- Database credentials are written directly in the source code.

## Team

- G.A Gamage
- W.M.M.P.M Wickramasingha
- G.V.S Pulsara
- J.A.D.D Hirushan
- L.B.I.R Lakshan

## Credits

The database helper in `lib/DataSource.php` is by [Phppot](https://phppot.com/) and is distributed under the MIT License.
"# Clone-tracker-Parking-Management-System" 
