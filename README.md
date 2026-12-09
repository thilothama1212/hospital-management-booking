# CarePoint Hospital Appointment Booking

PHP + MySQL portal for XAMPP with patient self-service and an administrator area. Patients can register, sign in, browse doctors, book appointments, review/cancel/delete their bookings, update their profile, and delete their account. Administrators can add/edit/deactivate/delete doctors, review/edit/delete patient accounts, and edit status/date/time or delete appointments.

## Run it with XAMPP

1. Install/start XAMPP and start **Apache** and **MySQL** in the Control Panel.
2. Copy this whole `hospital-appointment-booking` folder into XAMPP's `htdocs` folder. For example: `C:\xampp\htdocs\hospital-appointment-booking`.
3. Open `http://localhost/phpmyadmin` in a browser.
4. Select **Import**, choose this folder's `database.sql`, then select **Import** at the bottom. This creates the `hospital_booking` database and its three tables (`patients`, `doctors`, `appointments`) plus sample doctors. Alternatively, paste the SQL into phpMyAdmin's **SQL** tab and click **Go**.
5. Open `config.php`. The defaults match a fresh XAMPP install (`root`, blank password). If you set a MySQL root password, enter it in `DB_PASS`.
6. Visit `http://localhost/hospital-appointment-booking/`. Register an account, sign in, then use **Find a doctor** to book.
7. For management options, open `http://localhost/hospital-appointment-booking/admin_setup.php` once and create the first administrator username and password. Then sign in at `admin_login.php`. Setup closes after the first administrator is saved. Keep the administrator password private.

## Validation and data safety

Name, email and phone use the requested patterns. Registration also checks password complexity, matching confirmation, a real date of birth, and age 18+ (JavaScript and PHP). Booking requires one doctor, date and time; each doctor/time slot can only be booked once. The sample cart quantity and subtotal/discount rules are specific to a book cart and have no hospital appointment equivalent, so they are not applied to appointments. Slot availability is enforced in MySQL, and a failed booking shows an error. Server-side checks remain active if browser JavaScript is disabled.

Passwords are stored as PHP password hashes. Queries use PDO prepared statements and output is HTML-escaped. Change default database credentials for any non-local deployment; this sample is for local learning and does not implement hospital-grade clinical records, email verification, or staff administration.

## Files

- `login.php`, `register.php`: client authentication and registration
- `dashboard.php`, `doctors.php`, `appointments.php`, `profile.php`: patient portal pages
- `logout.php`: ends the session
- `admin_setup.php`, `admin_login.php`, `admin.php`: first administrator setup, sign-in, and overview
- `admin_doctors.php`, `admin_patients.php`, `admin_appointments.php`: administrator CRUD screens
- `admin_logout.php`: administrator sign-out
- `config.php`: session, database connection, shared validation and page helpers
- `style.css`, `script.js`: responsive styling and browser validation
- `database.sql`: schema and sample doctor data

## Report test cases

| No. | Input | Expected result |
|---|---|---|
| 1 | Name `Ravi123` | Registration/profile error: letters and spaces only |
| 2 | Phone `12345` | Error: 10 digits starting 6–9 |
| 3 | DOB for a 17-year-old | Error: patient must be at least 18 |
| 4 | Password missing uppercase/digit/symbol or under 8 characters | Password validation error |
| 5 | Confirmation differs from password | Error: passwords do not match |
| 6 | Book same doctor's date/time twice | Second booking fails; choose another slot |
| 7 | Book a doctor with valid date/time | Confirmation appears in My appointments and dashboard |
| 8 | Cancel a booked future appointment | Status changes to cancelled; slot is freed for booking |
| 9 | Sign in with wrong password | Error shown; account is not opened |
| 10 | Admin adds or edits a doctor | Doctor is saved and appears in the directory if active |
| 11 | Admin deactivates a doctor | Doctor is hidden from new patient bookings |
| 12 | Patient deletes their appointment | Appointment record is permanently removed |
| 13 | Admin deletes a patient | Patient and linked appointment records are permanently removed |
