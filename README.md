# 📦 ImmaLend

### School Inventory Lending System

ImmaLend is a web-based school inventory lending system designed to make borrowing school equipment and rooms easier, more organized, and more efficient.

From requesting a projector for a presentation to borrowing a studio for school activities, ImmaLend brings the entire lending process into one simple platform.

🔗 **Repository:** [github.com/ExDora/ImmaLend](https://github.com/ExDora/ImmaLend)

---

## 📑 Table of Contents

- [What is ImmaLend?](#-what-is-immalend)
- [Features](#-features)
- [User Roles](#-user-roles)
- [Main Entities](#-main-entities)
- [How It Works](#-how-it-works)
- [Business Rules](#-business-rules)
- [Design](#-design)
- [Tech Stack](#-tech-stack)
- [Project Structure](#-project-structure)
- [Database](#️-database)
- [Access and Routes](#-access-and-routes)
- [Installation](#️-installation)
- [Demo Accounts](#-demo-accounts)
- [Testing](#-testing)
- [Troubleshooting](#-troubleshooting)
- [Development Status](#-development-status)
- [Development Team](#-development-team)
- [Project Goals](#-project-goals)
- [Future Improvements](#-future-improvements)
- [Project Information](#-project-information)

---

## ✨ What is ImmaLend?

Managing school inventory can sometimes be complicated when everything is handled manually.

ImmaLend provides a centralized platform where students, teachers, and administrators can manage the lending process more easily.

With ImmaLend, you can:

- 👨‍🎓 View available school equipment and rooms
- 📝 Submit borrowing requests
- 🔎 Track borrowing status
- 📚 View borrowing history
- 👨‍💼 Manage borrowing requests
- 📦 Manage school inventory
- 🔄 Confirm returned items

> **Our goal is simple: Make school borrowing easier, clearer, and more organized.**

---

## 🚀 Features

### 👤 User Features (Student & Teacher)

#### 🔐 Authentication
- Login with email and password through a dedicated user login page
- "Remember me" option and logout

#### 🏠 Home Dashboard
- Summary of available units, current borrowings, upcoming borrowings, and pending requests
- List of up to three borrowed items with the nearest return time

#### 📦 Item List
- Browse equipment and rooms with images and availability
- Filter by category: **All Items**, **Technology**, **Music**, and **Facilities** (rooms)
- Search items by name
- Paginated list (8 items per page)

#### 📝 Borrowing Form
- Item preview with code, category, location, condition, and specifications
- Choose the quantity, borrow date and time, return date and time, and reason
- Date picker with time slots from **07:00 to 17:00**, every 30 minutes
- Confirmation page after the request is submitted

#### 📋 My Borrowings
- **Current**, **Upcoming**, and **Pending** tabs, each with a counter
- View borrowing details
- Cancel a pending or upcoming borrowing
- Send a return request for a borrowed item

#### 📚 Borrowing History
- Completed, overdue, cancelled, and rejected borrowings
- Search by item name or code
- Filter by status and borrow date range
- View borrowing details

#### 💡 Request New Items
- Ask the school to add an item that is not in the inventory
- Fill in name, class, item name, category, and reason
- Confirm the Request Conditions before submitting

#### 👤 Profile
- View name, email, class, NIS, NISN, phone number, address, and city (read-only)

### 🛠️ Admin Features

#### 🔐 Authentication
- Separate admin login page that only accepts active administrator accounts

#### 📦 Inventory Management
- View all items with pagination (10 items per page)
- Search by item name or code
- Filter by category and stock status (available or out of stock)
- Add and edit items: name, code, category, quantity, and image
- Upload item images (PNG, JPG, or JPEG, up to 2 MB)
- Delete items that have no borrowing records

#### 📨 Item Requests
- View and search new item requests from users
- Sidebar badge for unread requests
- Mark one request or all requests as read
- Add a requested item to the inventory with its name and category pre-filled

#### 📋 Borrowing Requests
- **Pending**, **Approved**, and **Rejected** tabs
- Search by borrower name, item name, or item code
- Filter by category and borrow date
- Approve or reject pending requests

#### 🔄 Return Confirmation
- View items that users have asked to return
- Search and filter by category and return request date
- Confirm returns and restore item stock automatically

#### 📚 Lending History
- History of all users, including overdue borrowings
- Search by borrower or item, and filter by borrow date range
- Total borrowers and total transactions summary
- View borrowing details

#### 👥 Users *(interface only)*
- The user list page is designed, but it still shows sample data. See [Development Status](#-development-status).

#### 👤 Admin Profile
- View account name, email, role, and status

### 🛡️ Security and Data Integrity

- Role-based middleware protects the admin area
- Only active accounts can log in
- Login is rate limited after 5 failed attempts per email and IP address
- Passwords are hashed
- CSRF protection on forms
- Sessions are regenerated on login and invalidated on logout
- Users can only view, cancel, or return their own borrowings
- Database transactions and row locking protect stock during approval, cancellation of an upcoming borrowing, and return confirmation

---

## 🔑 User Roles

| Role | Login Page | Access |
|---|---|---|
| 🎓 **Student** | `/login` | Browse, borrow, return, and request items |
| 👩‍🏫 **Teacher** | `/login` | Same access as Student |
| 🛠️ **Administrator** | `/admin/login` | Manage inventory, item requests, borrowings, and returns |

Each account has an **Active** or **Inactive** status.

---

## 🧩 Main Entities

ImmaLend is built around these main entities:

| Entity | Description |
|---|---|
| 👤 **User** | Accounts for students, teachers, and administrators, separated by role |
| 🪪 **User Profile** | Additional data such as NIS, NISN, phone number, and address |
| 🏫 **School Class** | List of classes, for example `XII TKJ 3` |
| 🗂️ **Category** | Item groups: Technology, Music, and Room |
| 📦 **Item** | School equipment and rooms available for lending |
| 📋 **Lending** | Records of borrowing requests and their status |
| 💡 **Item Request** | Requests from users for new items |

> Administrators do not have a separate table. They are users with the `admin` role.

---

## 🔄 How It Works

### 👤 User Flow

```text
Login
  ↓
Homepage
  ↓
View Items
  ↓
Fill in Borrowing Form
  ↓
Wait for Approval
  ↓
Borrow Item
  ↓
Press "Return Item" and hand it to the admin
  ↓
Borrowing History
```

### 🛠️ Admin Flow

```text
Admin Login
     ↓
Manage Inventory & Review Item Requests
     ↓
Review Borrowing Requests
     ↓
Approve / Reject
     ↓
Confirm Item Return
     ↓
Lending History
```

### 🔁 Borrowing Status Flow

```mermaid
stateDiagram-v2
    [*] --> pending : User submits request
    pending --> approved : Admin approves
    pending --> rejected : Admin rejects
    pending --> cancelled : User cancels
    approved --> cancelled : User cancels before borrow time
    approved --> return_requested : User requests return
    return_requested --> returned : Admin confirms return
    rejected --> [*]
    cancelled --> [*]
    returned --> [*]
```

### 🏷️ Displayed Status

Some labels are calculated from the stored status and the current date.

| Displayed Status | Condition |
|---|---|
| **Pending** | Waiting for admin approval |
| **Upcoming** | Approved, and the borrow time has not arrived |
| **Borrowed** | Approved, and within the borrowing period |
| **Overdue** | Approved, and past the return time |
| **Waiting confirmation** | Return requested, waiting for the admin |
| **Completed** | Return confirmed by the admin |
| **Rejected** | Request rejected by the admin |
| **Cancelled** | Cancelled by the user |

---

## 📏 Business Rules

- An item must have available stock before its borrowing form can be opened.
- The requested quantity cannot exceed the available stock.
- The borrow time cannot be in the past, and the return time must be after the borrow time.
- Stock is **reduced when a request is approved**, not when it is submitted. It is checked again at approval.
- Stock is **restored** when the admin confirms a return, or when an upcoming borrowing is cancelled.
- Only pending requests can be approved or rejected.
- A return can only be requested after the borrow time has started.
- Item codes must be unique and are saved in uppercase.
- An item's total quantity cannot be lower than the number of units currently borrowed.
- Items with borrowing records cannot be deleted, so history stays complete.
- New items added through the form start with the location `Storage Room` and the condition `good`.

---

## 🎨 Design

ImmaLend uses a clean, modern, and user-friendly interface designed for a school environment.

### Design Principles

- 🎯 Simple and intuitive navigation
- 🧹 Clean and organized layouts
- 📝 Easy-to-understand forms
- 🔵 Blue-based visual identity
- 🧩 Consistent design components, such as confirmation dialogs, detail popups, and date pickers
- 👤 Separate User and Admin experiences
- 📱 Responsive and practical interface

The interface focuses on making every important action easy to find, from requesting an item to checking its borrowing status.

---

## 💻 Tech Stack

| Technology | Purpose |
|---|---|
| 🐘 **PHP 8.4.1+** | Backend programming language |
| 🔥 **Laravel 13** | Web application framework |
| 🧱 **Blade** | Laravel templating engine |
| 🎨 **Tailwind CSS 4** | User interface styling |
| ⚡ **Vite 8** | Frontend development and asset bundling |
| 📅 **Flatpickr** | Date picker |
| 🔤 **Google Fonts** | Poppins and Inter typefaces |
| ⭐ **Font Awesome** | Icons on the login pages |
| 🗄️ **MySQL / MariaDB** | Database |
| 🧪 **Pest 5** | Automated testing |
| ✨ **Laravel Pint** | PHP code formatting |
| 🖥️ **Laragon** | Local development environment |

> The login pages load Tailwind from its CDN. Flatpickr, fonts, and icons also come from external services, so an internet connection is needed to display the interface correctly.

---

## 📂 Project Structure

```text
ImmaLend/
│
├── app/
│   ├── Enums/
│   │   ├── LendingStatus.php
│   │   ├── Role.php
│   │   └── UserStatus.php
│   │
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── AdminLoginController.php
│   │   │   │   ├── LogoutController.php
│   │   │   │   └── UserLoginController.php
│   │   │   │
│   │   │   ├── LendingAction/
│   │   │   │   ├── ApproveLendingController.php
│   │   │   │   ├── CancelLendingController.php
│   │   │   │   ├── RejectLendingController.php
│   │   │   │   ├── RequestReturnController.php
│   │   │   │   └── ReturnLendingController.php
│   │   │   │
│   │   │   ├── AdminController.php
│   │   │   ├── Controller.php
│   │   │   ├── HomeController.php
│   │   │   ├── ItemController.php
│   │   │   ├── ItemRequestController.php
│   │   │   ├── LendingController.php
│   │   │   └── UserController.php
│   │   │
│   │   └── Middleware/
│   │       └── RoleMiddleware.php
│   │
│   ├── Models/
│   │   ├── Category.php
│   │   ├── Item.php
│   │   ├── ItemRequest.php
│   │   ├── Lending.php
│   │   ├── SchoolClass.php
│   │   ├── User.php
│   │   └── UserProfile.php
│   │
│   └── Providers/
│       └── AppServiceProvider.php
│
├── bootstrap/
├── config/
│
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│
├── public/
│   └── images/
│       ├── items/
│       ├── login/
│       ├── logo/
│       ├── rooms/
│       └── user/
│
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       ├── admin/
│       │   ├── items/
│       │   ├── lendings/
│       │   ├── users/
│       │   └── profile.blade.php
│       ├── auth/
│       ├── items/
│       │   └── show.blade.php
│       ├── layouts/
│       │   ├── partials/
│       │   ├── admin.blade.php
│       │   └── app.blade.php
│       ├── partials/
│       ├── public/
│       │   ├── items/
│       │   ├── lendings/
│       │   └── users/
│       ├── home.blade.php
│       └── welcome.blade.php
│
├── routes/
│   ├── console.php
│   └── web.php
│
├── storage/
├── tests/
│   ├── Feature/
│   └── Unit/
│
├── .env.example
├── artisan
├── composer.json
├── package.json
├── phpunit.xml
├── vite.config.js
└── README.md
```

---

## 🗄️ Database

```mermaid
erDiagram
    users ||--o| user_profiles : has
    school_classes |o--o{ user_profiles : groups
    categories ||--o{ items : contains
    users ||--o{ lendings : borrows
    items ||--o{ lendings : "is borrowed in"
    users |o--o{ lendings : processes
    users ||--o{ item_requests : submits
```

| Table | Main Columns |
|---|---|
| `users` | `name`, `email`, `password`, `role`, `status`, `deleted_at` |
| `user_profiles` | `user_id`, `school_class_id`, `nis`, `nisn`, `phone`, `address`, `city` |
| `school_classes` | `name` |
| `categories` | `name`, `code_prefix` |
| `items` | `category_id`, `code`, `name`, `image`, `location`, `condition`, `specifications`, `quantity`, `available` |
| `lendings` | `user_id`, `item_id`, `amount`, `borrow_at`, `return_at`, `return_requested_at`, `returned_at`, `reason`, `status`, `processed_by` |
| `item_requests` | `user_id`, `requester_name`, `class_name`, `item_name`, `category`, `reason`, `status` |

Item request statuses are `pending` (unread), `read`, and `added`.

Laravel's supporting tables for sessions, cache, queues, and password reset tokens are also created by the migrations.

---

## 🔐 Access and Routes

### 👤 User Login

```text
/login
```

Students and teachers access the system through the standard login page.

### 🛠️ Admin Login

```text
/admin/login
```

Administrators have a separate login page with access to management features that are not available to regular users.

### 🧭 Pages for Logged-in Accounts

These pages require login. They are designed for students and teachers, except `/profile`, which also has an admin version.

| URL | Page |
|---|---|
| `/` | Home dashboard |
| `/items` | Item list |
| `/items/request` | Request a new item |
| `/lendings` | My Borrowings |
| `/lendings/create?item={id}` | Borrowing form |
| `/user/lending-history` | Borrowing history |
| `/profile` | Profile |

### 🧭 Admin Pages

| URL | Page |
|---|---|
| `/inventory` | Inventory |
| `/items/create` | Add item |
| `/items/{item}/edit` | Edit item |
| `/admin/item-requests` | Item requests |
| `/admin/borrowing-requests` | Borrowing requests |
| `/admin/return-confirmation` | Return confirmation |
| `/admin/lending-history` | Lending history |
| `/users` | Users (interface only) |

To see every route, run:

```bash
php artisan route:list
```

---

## ⚙️ Installation

Follow these steps to run ImmaLend on your local machine.

### ✅ Requirements

- **PHP 8.4.1 or newer** (required by the locked dependencies)
- **Composer**
- **Node.js 22.12 or newer** and npm
- **MySQL** or **MariaDB**
- **Git**
- **Laragon** (optional, recommended on Windows). Check that its PHP and Node.js versions meet the requirements above.

### 1. Clone the Repository

```bash
git clone https://github.com/ExDora/ImmaLend.git
```

### 2. Open the Project Folder

```bash
cd ImmaLend
```

### 3. Install PHP Dependencies

```bash
composer install
```

### 4. Install Frontend Dependencies

```bash
npm install
```

### 5. Create the Environment File

```bash
cp .env.example .env
```

For Windows Command Prompt:

```bash
copy .env.example .env
```

### 6. Generate the Application Key

```bash
php artisan key:generate
```

### 7. Configure the Database

Create an empty database:

```sql
CREATE DATABASE immalend;
```

Then check these settings in the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=immalend
DB_USERNAME=root
DB_PASSWORD=
```

The default time zone is `Asia/Jakarta` (WIB). To change it, add `APP_TIMEZONE` to `.env`.

### 8. Run Migrations and Seeders

```bash
php artisan migrate --seed
```

This creates the tables and adds sample classes, accounts, categories, items, and borrowings. Run the seeders only on a fresh database.

To reset a local database:

```bash
php artisan migrate:fresh --seed
```

> ⚠️ `migrate:fresh` deletes all existing data.

### 9. Start the Application

```bash
composer run dev
```

This runs the Laravel server, the queue listener, and Vite together.

Then open the application in your browser:

```text
http://localhost:8000/login
```

To build the frontend assets for deployment:

```bash
npm run build
```

---

## 🧪 Demo Accounts

These accounts are created by the seeder.

| Role | Email | Password |
|---|---|---|
| 🛠️ Admin | `admin@ski.sch.id` | `admin12345` |
| 👩‍🏫 Teacher | `andika.001@ski.sch.id` | `password` |
| 🎓 Student | `andreas.001@ski.sch.id` | `password` |

All other seeded teacher and student accounts also use `password`.

> ⚠️ These accounts are for local development only. Do not use them in production.

---

## 🧪 Testing

Run the automated tests with:

```bash
composer run test
```

Tests use an in-memory SQLite database, so PHP needs the `pdo_sqlite` extension.

The feature tests cover the admin Borrowing Requests tabs, request rejection, and access restrictions.

> The default `tests/Feature/ExampleTest.php` still expects `/` to return status `200`. Because the homepage now requires login, this test needs to be updated.

---

## 🩺 Troubleshooting

| Problem | Solution |
|---|---|
| `composer install` reports a PHP version error | Use PHP 8.4.1 or newer |
| `Vite manifest not found` | Run `composer run dev`, or run `npm run build` |
| Database connection error | Make sure MySQL is running and check the `.env` settings |
| `No application encryption key has been specified` | Run `php artisan key:generate` |
| Cannot log in with a demo account | Run the seeders, and use the login page that matches the account role |

---

## 🚧 Development Status

ImmaLend is a school project that is still being developed. These parts are not complete yet:

- **User management:** the Users page shows static sample data. Search, filters, add, edit, delete, and pagination are not connected to the database.
- **Admin resource routes:** `/admins` is registered, but its pages have not been built.
- **Item detail page:** `/items/{item}` does not yet display the bundled or newly uploaded images correctly. Its "Request this item" button does not pass the selected item to the borrowing form.
- **Edit borrowing:** a view file exists, but it has no route or controller action.
- **Help** and **Forgot password:** these links are placeholders.
- **Schedule conflicts:** availability is based on current stock. Borrowing schedules are not checked for overlaps.

---

## 👥 Development Team

| Member | Role |
|---|---|
| **Forensya Hani** | Backend Developer |
| **Hernandez Lim** | Frontend Developer |
| **Quinlen Medelline** | Backend Developer |
| **Sandrika Marcella Jolie** | UI/UX Designer |

### 🎯 Team Contributions

#### Forensya Hani

Responsible for backend development and server-side functionality, including system logic and data processing.

#### Hernandez Lim

Responsible for frontend development and implementing the user interface into the web application.

#### Quinlen Medelline

Responsible for backend development and supporting the implementation of system functionality and data management.

#### Sandrika Marcella Jolie

Responsible for UI/UX design, interface layout, visual consistency, and overall user experience.

---

## 📌 Project Goals

ImmaLend was developed with the following goals:

1. Make the school borrowing process easier.
2. Reduce manual inventory management.
3. Help students and teachers track their borrowing requests.
4. Help administrators manage inventory efficiently.
5. Keep borrowing records organized.
6. Provide a simple and user-friendly experience.
7. Create a practical solution to a real school environment problem.

---

## 🌱 Future Improvements

ImmaLend can be further developed with additional features such as:

- 👥 Complete user management
- 🔑 Password reset
- 📧 Email notifications for borrowing status
- 📊 Admin dashboard with borrowing statistics and charts
- 🔔 Real-time borrowing notifications
- 📱 Improved mobile responsiveness
- 🔎 More advanced item search and filtering
- 📅 Calendar-based borrowing schedules with conflict detection
- 🧾 Location, condition, and specification fields in the item form
- 🛡️ More detailed role and permission management
- 📈 Inventory usage reports

---

## 📚 Project Information

| Information | Details |
|---|---|
| **Project Name** | ImmaLend |
| **School** | SMK Kristen Immanuel Pontianak |
| **Type** | School Web Application |
| **Category** | Inventory & Lending Management System |
| **Framework** | Laravel 13 |
| **Frontend** | Blade + Tailwind CSS |
| **Backend** | Laravel + PHP |
| **Database** | MySQL / MariaDB |
| **Development Environment** | Laragon |
| **Repository** | [ExDora/ImmaLend](https://github.com/ExDora/ImmaLend) |

---

## 💙 Built With

ImmaLend was built as a collaborative school project by a team of students with different roles in backend development, frontend development, and UI/UX design.

The project combines technical development and interface design to create a practical lending management system for schools.

---

## ⭐ ImmaLend

> **Borrow smarter. Manage better. Stay organized.** 📦

Made with 💙 by the ImmaLend Team.
