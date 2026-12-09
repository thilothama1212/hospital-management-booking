# CarePoint – Hospital Appointment Booking System

A web-based hospital appointment booking and management portal built using **PHP, MySQL, HTML, CSS, and JavaScript**. CarePoint provides a patient portal for booking and managing appointments and an administrator dashboard for managing doctors, patients, and appointment records.

The project demonstrates web application development, database integration, CRUD operations, authentication, input validation, and appointment scheduling.

## Project Overview

CarePoint simplifies the hospital appointment booking process by allowing patients to register, explore available doctors, and manage their appointments online.

It also provides an administrator interface to maintain doctor information, manage patient accounts, and oversee appointment records through a centralized dashboard.

## Key Features

### Patient Portal
- Patient registration and login
- Password validation and secure password hashing
- Browse available doctors
- Book appointments with selected doctors
- View, cancel, and delete appointments
- Update personal profile information
- Delete patient account
- Appointment dashboard

### Administrator Dashboard
- Initial administrator account setup
- Secure administrator login and logout
- Add, edit, deactivate, and delete doctor records
- View, edit, and delete patient accounts
- View and manage appointments
- Update appointment date, time, and status
- Centralized management of hospital booking records

### Validation and Security
- Name validation using specified character patterns
- Email and phone number validation
- Password complexity and confirmation checks
- Age eligibility validation (18 years and above)
- Client-side and server-side input validation
- Password hashing using PHP `password_hash()`
- Database queries using PDO prepared statements
- HTML output escaping to reduce cross-site scripting (XSS) risks
- Duplicate appointment slot prevention through database constraints

## Technologies Used

| Technology | Purpose |
|---|---|
| HTML | Webpage structure |
| CSS | Styling and responsive layout |
| JavaScript | Client-side validation and interaction |
| PHP | Server-side logic and authentication |
| MySQL | Database management and storage |
| phpMyAdmin | Database import and administration |
| XAMPP | Local development environment |
| Git | Version control |
| GitHub | Source code hosting |

## System Modules

| Module | Description |
|---|---|
| Patient Authentication | Registration, login, logout, and account management |
| Doctor Directory | Browse available doctors |
| Appointment Booking | Book and manage doctor appointments |
| Patient Dashboard | View appointments and account information |
| Administrator Authentication | Initial setup and admin login |
| Doctor Management | Add, edit, deactivate, and delete doctors |
| Patient Management | Review and manage patient accounts |
| Appointment Management | Edit appointment details, status, and records |

## Project Structure

```text
hospital-appointment-booking/
│
├── index.php
├── login.php
├── register.php
├── dashboard.php
├── doctors.php
├── appointments.php
├── profile.php
├── logout.php
│
├── admin_setup.php
├── admin_login.php
├── admin_logout.php
├── admin.php
├── admin_doctors.php
├── admin_patients.php
├── admin_appointments.php
│
├── config.php
├── database.sql
├── style.css
├── script.js
│
├── README.md
└── Hospital_Management_System_Report.md
```

## Installation and Setup

CarePoint is designed to run locally using XAMPP.

### Prerequisites

- XAMPP
- PHP
- MySQL or MariaDB
- Web browser

### Step 1: Start XAMPP

1. Install and open XAMPP Control Panel.
2. Start **Apache**.
3. Start **MySQL**.

### Step 2: Copy the Project

Copy the project folder into the XAMPP `htdocs` directory.

Example:

```text
C:\xampp\htdocs\hospital-appointment-booking
```

### Step 3: Import the Database

1. Open phpMyAdmin:

   http://localhost/phpmyadmin

2. Select the **Import** tab.
3. Choose the project's `database.sql` file.
4. Click **Import** or **Go** to execute the SQL file.

The script creates the `hospital_booking` database and the following tables:

- `patients`
- `doctors`
- `appointments`

It also inserts sample doctor records.

Alternatively, you can execute the SQL script through the SQL tab in phpMyAdmin.

### Step 4: Configure the Database

Open `config.php` and verify the database connection settings.

The default settings are intended for a fresh XAMPP installation:

```php
DB_HOST = localhost
DB_NAME = hospital_booking
DB_USER = root
DB_PASS = 
```

If your MySQL installation uses a password, configure the appropriate database password.

**Note:** Default XAMPP database settings are intended for local development, not public production deployment.

### Step 5: Run the Application

Open the following URL in your browser:

http://localhost/hospital-appointment-booking/

Register a patient account, log in, browse doctors, and book an appointment.

### Step 6: Set Up the Administrator

1. Open:

   http://localhost/hospital-appointment-booking/admin_setup.php

2. Create the first administrator username and password.
3. Open the administrator login page:

   http://localhost/hospital-appointment-booking/admin_login.php

4. Sign in to access the management dashboard.

Administrator setup is intended for initial local configuration. For any public deployment, disable or securely restrict the setup endpoint after creating the administrator.

## Database Design

The application uses a relational MySQL database with three primary tables.

| Table | Description |
|---|---|
| `patients` | Stores patient account and profile information |
| `doctors` | Stores doctor information and availability |
| `appointments` | Stores patient appointment bookings, date, time, and status |

The appointment system associates patients and doctors with their respective booking records.

Database constraints help prevent duplicate bookings for the same doctor and appointment slot.

## Validation and Test Cases

| No. | Test Scenario | Expected Result |
|---|---|---|
| 1 | Enter a name containing numbers | Validation error |
| 2 | Enter an invalid phone number | Validation error |
| 3 | Register a patient under 18 | Registration rejected |
| 4 | Enter a password missing required characters | Password validation error |
| 5 | Enter mismatched password confirmation | Error message displayed |
| 6 | Book the same doctor's slot twice | Duplicate booking rejected |
| 7 | Book a doctor with valid date and time | Appointment successfully created |
| 8 | Cancel a future appointment | Appointment status updated and slot released |
| 9 | Sign in with an incorrect password | Login rejected |
| 10 | Add or edit a doctor as administrator | Doctor record updated |
| 11 | Deactivate a doctor | Doctor unavailable for new bookings |
| 12 | Delete an appointment | Appointment record removed |
| 13 | Delete a patient as administrator | Patient and linked appointments removed |

## Screenshots

Screenshots of the application's patient portal, doctor directory, appointment booking page, and administrator dashboard can be added here to demonstrate the application's interface and functionality.

## Learning Outcomes

This project provided practical experience in:

- Developing a full-stack web application
- Integrating PHP with a MySQL database
- Implementing user authentication and session handling
- Performing database CRUD operations
- Applying input validation and password hashing
- Managing appointment scheduling and database constraints
- Using Git and GitHub for source code version control

## Limitations and Future Improvements

This project is intended for educational and portfolio purposes.

It is not a production-ready hospital information system and does not implement hospital-grade clinical data security, email verification, advanced staff authorization, or complete deployment hardening.

Possible future enhancements include:

- Email-based appointment confirmation
- Password reset functionality
- Appointment reminder notifications
- Advanced doctor availability scheduling
- Improved administrative access controls
- Deployment with production-grade security configuration

## Author

Developed as an academic and portfolio project to demonstrate web development, database management, and application security fundamentals.

