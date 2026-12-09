# Hospital Appointment Booking System

## Project Report

**Project title:** Hospital Appointment Booking System – Patient Registration and Doctor Appointment Scheduling  
**Submitted by:** ______________________________  
**Register number:** ___________________________  
**Course / class:** _____________________________  
**Institution:** ________________________________  
**Project guide:** ______________________________  
**Academic year:** ______________________________

> Replace the blank details above with your information. Add your own screenshots in the screenshot checklist and fill the Actual Result column in the test-case table after running the project.

## 1. Introduction

The Hospital Appointment Booking System is a browser-based application for patients to create an account, sign in, view doctors, and schedule appointments. It also provides a basic administrator area for managing the doctor directory, patient accounts, and appointment records.

The application is built using PHP for server-side processing, MySQL for persistent data storage, HTML for page structure, CSS for presentation, and JavaScript for browser-side validation. It is intended to run locally using XAMPP. Patients access the system through a web browser; administrators use a separate sign-in and management area.

Patients can enter their personal details, select a doctor, choose a date and time, and optionally enter a reason for the visit. The system prevents a doctor from receiving two active bookings for the same appointment slot. Patients can review, cancel, or delete their own appointments and update or delete their account. Administrators can add, edit, activate or deactivate doctors; edit or delete patient accounts; and update or delete appointments.

This is an educational appointment-booking prototype. It does not store medical records, process payments, send appointment notifications, or replace a hospital's clinical or emergency systems.

## 2. Objectives

- Provide a separate patient registration and login flow.
- Validate patient name, email, mobile number, password, password confirmation, and date of birth.
- Allow signed-in patients to browse active doctors and request an appointment.
- Prevent duplicate active bookings for the same doctor, date, and time.
- Let patients view and manage their appointments and profile.
- Provide administrator pages for managing doctors, patients, and appointments.
- Store the application's records in related MySQL tables.
- Demonstrate a responsive interface and basic security practices suitable for a local learning project.

## 3. System Requirements

### 3.1 Hardware

- Computer capable of running XAMPP and a modern web browser.
- Approximately 4 GB RAM or more recommended for comfortable use.
- Disk space for XAMPP, the project files, and the MySQL database.

### 3.2 Software

- Windows, macOS, or Linux.
- XAMPP with Apache, PHP, MySQL/MariaDB, and phpMyAdmin.
- PHP with PDO MySQL and the `mbstring` extension enabled.
- A MySQL/MariaDB version that supports stored generated columns.
- A modern browser such as Chrome, Edge, or Firefox.
- Visual Studio Code or another text editor to review/edit the project files.

### 3.3 Project Setup

1. Copy the `hospital-appointment-booking` project folder into XAMPP's `htdocs` directory.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin` and import `database.sql`.
4. Confirm that the `hospital_booking` database and its tables have been created.
5. Check the database credentials in `config.php`. A fresh XAMPP installation commonly uses `root` with a blank password; change `DB_PASS` if a password is configured.
6. Open `http://localhost/hospital-appointment-booking/` to reach the patient login page.
7. Register a patient account. To access the management area, create the first administrator once at `http://localhost/hospital-appointment-booking/admin_setup.php`, then sign in through `admin_login.php`.

PHP pages must be served by Apache through a `localhost` URL. Opening a `.php` file directly or using VS Code Live Server does not run the PHP application.

## 4. Module Description

### 4.1 Patient Registration

`register.php` collects the patient's name, email address, phone number, date of birth, password, and password confirmation. The fields are checked in the browser and validated again in PHP before a patient record is inserted. Email addresses must be unique. The password is saved as a password hash rather than as plain text.

### 4.2 Patient Login and Logout

`login.php` accepts the registered email and password. It verifies the password against the stored hash, regenerates the session ID after successful authentication, and sends the patient to the dashboard. Invalid credentials display an error. `logout.php` clears the patient session and returns to the login page.

### 4.3 Patient Dashboard

`dashboard.php` greets the signed-in patient, provides shortcuts to doctor search, appointments, and profile management, and displays up to three upcoming booked appointments. If the patient has no upcoming appointments, it shows an empty-state message and a link to browse doctors.

### 4.4 Doctor Directory and Appointment Booking

`doctors.php` displays active doctors and their specialty, qualification, and short biography. Each doctor card contains a booking form with a date, time, and optional reason for visit. The offered times are half-hour appointment slots from 9:00 a.m. through 4:00 p.m., with a midday break in the displayed choices.

The server checks that the doctor exists and is active, the appointment date is not in the past, the date and time use valid formats, and the reason is no longer than 500 characters. The form presents half-hour appointment choices from 9:00 a.m. to 4:00 p.m., with a midday break. The HTML selection control presents those choices to normal users; PHP validates the submitted time format. The database uses a unique key for each doctor and active slot, so a second active booking for the same doctor/date/time is rejected. A successful booking is saved with the `booked` status.

### 4.5 Appointment Management

`appointments.php` lists the signed-in patient's appointment records with the doctor, date, time, reason, and status. A patient can cancel a future booked appointment or permanently delete an appointment record. Cancelling changes its status to `cancelled`; deleting removes the record. Both actions are restricted to appointments belonging to the signed-in patient.

### 4.6 Patient Profile

`profile.php` displays the patient's name, email, phone, and date of birth. The patient can update these values using the same name, email, phone, and age checks as registration. The page also provides an account deletion action. Deleting a patient cascades to that patient's appointment records through the database foreign key.

### 4.7 Administrator Setup, Login, and Dashboard

`admin_setup.php` creates the first administrator account and becomes unavailable once an administrator exists. `admin_login.php` authenticates an administrator separately from patients, and `admin_logout.php` ends that administrator session. `admin.php` shows counts for patients, active doctors, and booked appointments and links to the management pages.

### 4.8 Doctor Management

`admin_doctors.php` lets an administrator add or edit a doctor's name, specialty, qualifications, and biography. Administrators can activate or deactivate a doctor; inactive doctors do not appear in the patient booking list. Permanent deletion may be blocked by the database if appointment history still refers to the doctor, in which case deactivation is the available alternative.

### 4.9 Patient Management

`admin_patients.php` lists patient accounts and lets the administrator edit their name, email, phone, and date of birth or delete an account. Deleting a patient also deletes that patient's appointment rows because of the configured cascade relationship.

### 4.10 Appointment Administration

`admin_appointments.php` displays appointment, patient, and doctor details. The administrator can update an appointment's date, time, and status (`booked`, `cancelled`, or `completed`), or delete its record. The database's unique active-slot rule prevents conflicting active appointments for a doctor.

### 4.11 Shared Configuration, Database, and Interface

`config.php` starts sessions, creates the PDO database connection, defines login guards and shared page helpers, escapes rendered text, and contains the shared patient validation rules. `database.sql` creates the database and tables and inserts six sample doctors. `style.css` provides the responsive CarePoint layout, while `script.js` provides browser-side age and password-confirmation checks and delete confirmations.

## 5. Validation Rules

| Field / action | Rule implemented | Where it is checked |
|---|---|---|
| Patient name | `^[A-Za-z ]{3,30}$` | Browser pattern and PHP |
| Email | `^[\w.-]+@[\w-]+\.[A-Za-z]{2,}$` | Browser email input and PHP |
| Phone | `^[6-9]\d{9}$` | Browser pattern and PHP |
| Password | At least 8 characters, one uppercase letter, one digit, and one symbol | Browser script/form and PHP |
| Confirm password | Must match password | JavaScript and PHP |
| Date of birth | Must be a valid calendar date, not in the future, and age must be at least 18 | JavaScript and PHP `DateTime` |
| Appointment date | Valid date and not earlier than today | PHP and date input minimum |
| Appointment time | A time is selected from the offered half-hour choices; server checks the submitted time format | Required dropdown in the form and PHP time parsing |
| Appointment reason | Optional; maximum 500 characters | Browser `maxlength` and PHP |
| Doctor slot availability | Only one active booking for a doctor/date/time | Unique database key; conflict is caught and shown as an error |

The quantity, cart, subtotal, and discount validations from the example belong to a book-shopping cart and are not applicable to this hospital appointment system. The appointment equivalent is selecting one active doctor/time slot and enforcing its availability.

## 6. Database Design

The database is named `hospital_booking` and uses InnoDB tables.

| Table | Purpose | Important fields |
|---|---|---|
| `patients` | Patient accounts | `id`, `name`, unique `email`, `phone`, `dob`, `password_hash`, `created_at` |
| `admin_users` | Administrator accounts | `id`, unique `username`, `password_hash`, `created_at` |
| `doctors` | Doctor directory | `id`, `name`, `specialty`, `qualification`, `bio`, `active` |
| `appointments` | Patient bookings | `id`, `patient_id`, `doctor_id`, date, time, reason, status, `created_at`, generated `active_slot` |

Each appointment references one patient and one doctor. A patient may have multiple appointments, and a doctor may have many appointments at different slots. Deleting a patient cascades to their appointments. The doctor/date/time active-slot key prevents duplicate active bookings; cancelled appointments no longer reserve that active slot. A unique email prevents duplicate patient accounts.

## 7. Screenshots of Pages and Error States

Add your own screenshots in the spaces below. Capture the page as it appears in the browser at a readable size. For error-state screenshots, submit invalid data so the relevant message is visible. Do not include real patient information in report screenshots; use test data.

### 7.1 Page Screenshots

1. Patient login page (`login.php`): **[Insert screenshot]**
2. Patient registration page (`register.php`): **[Insert screenshot]**
3. Patient dashboard with upcoming appointment(s) (`dashboard.php`): **[Insert screenshot]**
4. Patient dashboard empty state (if available): **[Insert screenshot]**
5. Doctor directory and booking forms (`doctors.php`): **[Insert screenshot]**
6. My appointments with a booked appointment (`appointments.php`): **[Insert screenshot]**
7. My appointments empty state (if available): **[Insert screenshot]**
8. Patient profile (`profile.php`): **[Insert screenshot]**
9. First administrator setup (`admin_setup.php`, before creating the admin): **[Insert screenshot]**
10. Administrator login (`admin_login.php`): **[Insert screenshot]**
11. Administrator overview (`admin.php`): **[Insert screenshot]**
12. Doctor administration (`admin_doctors.php`): **[Insert screenshot]**
13. Patient administration (`admin_patients.php`): **[Insert screenshot]**
14. Appointment administration (`admin_appointments.php`): **[Insert screenshot]**
15. Successful appointment-booking confirmation / appointments list: **[Insert screenshot]**
16. Appointment cancelled or deleted state: **[Insert screenshot]**
17. Patient profile updated state: **[Insert screenshot]**

`index.php` redirects to the login page when signed out or the dashboard when signed in. The logout scripts redirect after ending the session, so they do not have separate content pages to capture.

### 7.2 Error-State Screenshots

Capture each error that you can reproduce and place it below its label. Some errors are shown inline on a form; browser-native validation may instead appear beside the field.

1. Invalid name, such as `Ravi123`: **[Insert screenshot]**
2. Invalid email: **[Insert screenshot]**
3. Invalid phone, such as `12345`: **[Insert screenshot]**
4. Password too short or missing uppercase/digit/symbol: **[Insert screenshot]**
5. Password confirmation does not match: **[Insert screenshot]**
6. Invalid date of birth or age below 18: **[Insert screenshot]**
7. Registration with an email already in use: **[Insert screenshot]**
8. Login with an incorrect email/password: **[Insert screenshot]**
9. Booking a past/invalid appointment date: **[Insert screenshot]**
10. Attempt to book a doctor slot that is already occupied: **[Insert screenshot]**
11. Profile update with invalid or duplicate details: **[Insert screenshot]**
12. Administrator login with incorrect credentials: **[Insert screenshot]**
13. Administrator reschedules into an occupied doctor slot: **[Insert screenshot]**
14. Attempt to permanently delete a doctor with appointment history: **[Insert screenshot, if reproduced]**

## 8. Test-Case Table

Fill the **Actual Result** column from your own run and attach/cross-reference the relevant screenshot. Do not enter a result until you have performed the test.

| No. | Test input / action | Expected result | Actual result (fill after testing) |
|---:|---|---|---|
| 1 | Register with name `Ravi123` | Registration error: name must use letters and spaces only | |
| 2 | Register with phone `12345` | Registration error: phone must be 10 digits starting from 6–9 | |
| 3 | Register with an invalid email format | Email validation error; account is not created | |
| 4 | Register with a password missing an uppercase letter, digit, or symbol | Password validation error; account is not created | |
| 5 | Enter different password and confirmation values | Password confirmation error; account is not created | |
| 6 | Enter an invalid, future, or under-18 date of birth | Date-of-birth/age validation error; account is not created | |
| 7 | Register using an email already in the database | Duplicate-email error | |
| 8 | Sign in with an incorrect password | Error message is shown; patient remains signed out | |
| 9 | Book a past date or invalid appointment time | Booking validation error; appointment is not saved | |
| 10 | Book the same doctor, date, and time twice | First booking is saved; second booking is rejected as unavailable | |
| 11 | Book an active doctor at an available date/time | Appointment is saved and appears in My appointments and dashboard | |
| 12 | Cancel a future booked appointment | Appointment status becomes cancelled and its active slot is released | |
| 13 | Patient deletes their appointment | The selected appointment record is permanently removed | |
| 14 | Update patient profile with valid details | Profile is updated and the new details are displayed | |
| 15 | Admin adds or edits a doctor | Doctor record is saved; active doctor is available to patients | |
| 16 | Admin deactivates a doctor | Doctor is hidden from new patient bookings | |
| 17 | Admin updates appointment date/time/status | Appointment record reflects the saved values; conflicting slot is rejected | |
| 18 | Admin deletes a patient | Patient account and linked appointments are deleted | |

## 9. Conclusion

The Hospital Appointment Booking System demonstrates a complete basic flow from patient registration and login to doctor selection and appointment management. It combines client-side and server-side validation, stores user and appointment data in MySQL, and includes an administrator area for maintaining the doctor directory and appointment records. Prepared database statements, password hashing, output escaping, session checks, and database constraints are used as foundational safeguards in this learning project.

The system is suitable for demonstrating web application concepts and appointment scheduling. It is not intended to handle confidential clinical records or to be deployed as a production hospital system without substantial security, privacy, operational, and clinical review.

## 10. Future Enhancements

- Add patient accounts for minors with parent/guardian registration, since the current registration rule requires patients to be at least 18.
- Add doctor/staff accounts with role-based access and doctor-specific schedules.
- Add configurable working days, holidays, appointment durations, and clinic time zones.
- Add email/SMS booking confirmations, reminders, and cancellation notifications.
- Add appointment rescheduling for patients and configurable cancellation deadlines.
- Add password reset, email verification, stronger session protections, and CSRF protection.
- Add search and filters by doctor name, specialty, date, and availability.
- Add audit logs and reports for administrators.
- Add secure clinical records only after privacy, access-control, retention, and regulatory requirements are defined.
- Improve accessibility, localization, automated testing, and deployment configuration.
