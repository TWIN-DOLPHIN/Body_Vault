# 🩸 BodyVault

### Every Body Has Its Own Value.

> **Welcome to BodyVault — where the inventory is classified, the records are restricted, and curiosity comes at a price.**

BodyVault is a fictional medical-themed inventory and e-commerce website developed as a web development project.

Designed with a dark, mysterious atmosphere and a classified-information aesthetic, the platform combines product browsing, customer accounts, shopping features, and an administrative management system.

**This is a fictional demonstration project. It is not a real medical service or marketplace.**

---

## ✦ Features

### 🛒 Customer Experience

- Browse the product inventory.
- View individual product details.
- Search products and website content.
- Add products to the shopping cart.
- Manage personal wishlist and favourites.
- Register and log in to customer accounts.
- View account activity and order history.
- Submit contact messages and inquiries.

### 🔐 Account System

- Customer registration and authentication.
- Session-based account management.
- Remember-device functionality.
- Login and registration restrictions for existing sessions.
- Customer account activity tracking.

### ⚙️ Admin Dashboard

- Administrative login.
- Dashboard overview.
- Product management.
- Customer management.
- Order and payment management.
- Blog and content management.
- Contact message management.

### 🎨 Design

- Dark medical / classified aesthetic.
- Custom CSS styling.
- Anime-inspired GIFs and visual elements.
- Interactive navigation and search.
- Responsive layouts for different screen sizes.

---

## 🛠️ Technologies Used

| Technology   | Purpose                        |
| ------------ | ------------------------------ |
| HTML5        | Website structure              |
| CSS3         | Styling and responsive layouts |
| JavaScript   | Interactive functionality      |
| PHP          | Backend development            |
| MySQL        | Database management            |
| Remix Icon   | Interface icons                |
| Font Awesome | Additional icons               |
| Google Fonts | Typography                     |

---

## 📂 Project Structure

```text
Body_Vault/
│
├── admin/
│   ├── components/
│   ├── css/
│   ├── js/
│   └── *.php
│
├── components/
│   ├── connection.php
│   ├── auth.php
│   ├── header.php
│   ├── navbar.php
│   ├── footer.php
│   └── ...
│
├── css/
│   └── style.css
│
├── js/
│   └── script.js
│
├── images/
│
├── database/
│
└── *.php
```

---

## 🚀 Installation

### Requirements

- XAMPP or WAMP
- PHP
- MySQL
- phpMyAdmin
- A modern web browser

### Step 1 — Download the Project

Clone the repository:

```bash
git clone YOUR_REPOSITORY_URL
```

Or download the ZIP file and extract it.

### Step 2 — Move the Project

Place the project folder inside your local server directory.

For WAMP:

```text
C:\wamp64\www\Body_Vault
```

### Step 3 — Create the Database

1. Start Apache and MySQL.
2. Open phpMyAdmin.
3. Create a database named:

```text
bodyvault
```

4. Select the `utf8mb4_unicode_ci` collation.

### Step 4 — Import the SQL File

1. Select the `bodyvault` database.
2. Open the **Import** tab.
3. Choose the project's SQL file.
4. Click **Import**.

### Step 5 — Configure Database Connection

Open:

```text
components/connection.php
```

Configure your local database credentials:

```php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "bodyvault";
```

Adjust these values if your local MySQL configuration is different.

### Step 6 — Run the Website

Open your browser and visit:

```text
http://localhost/Body_Vault/
```

---

## 🖥️ Project Pages

The project includes several sections:

| Section  | Description                      |
| -------- | -------------------------------- |
| Home     | Main landing page                |
| Shop     | Product inventory                |
| Discover | Website information and archives |
| About    | About the project                |
| Team     | Personnel profiles               |
| Blog     | Articles and internal archives   |
| Contact  | Customer inquiries               |
| Cart     | Shopping cart                    |
| Account  | Customer account features        |
| Admin    | Administrative dashboard         |

---

## ⚠️ Important Notice

BodyVault is an educational and fictional web development project.

- All product concepts and website scenarios are fictional.
- No real medical products or human organs are sold.
- Do not use this project for real-world medical or commercial transactions.
- The included database configuration is intended for local development.
- Development and testing utilities are included for demonstration purposes.

**Do not deploy this project publicly without reviewing its authentication, database configuration, test utilities, and security settings.**

---

## 🎯 Project Purpose

This project was developed to practise and demonstrate:

- PHP backend development.
- MySQL database integration.
- CRUD operations.
- Authentication and session management.
- Frontend and backend integration.
- Responsive web design.
- JavaScript interactions.
- Administrative dashboard development.

---

## 📌 Project Status

**Development Status:** Completed academic demonstration project.

Further improvements and refinements may be added in the future.

---

---

<div align="center">

### BODYVAULT

`CLASSIFIED INVENTORY // EST. 1988`

**Every Body Has Its Own Value.**

<sub>END OF FILE — ACCESS RESTRICTED</sub>

</div>
