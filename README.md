# Hospital Management System (PHP + MySQL)

## Overview
This is a basic Hospital Management System built with PHP and MySQL. It supports three roles (admin, doctor, patient), patient registration, appointment booking, and simple dashboards. The project is intentionally minimal and easy to extend for coursework or learning purposes.

## Features
- Role-based login (admin, doctor, patient)
- Patient self-registration
- Appointment booking for patients
- Admin dashboards for viewing doctors and patients
- Doctor and patient dashboards with appointment lists
- Clean UI with shared CSS

## Tech Stack
- PHP (mysqli)
- MySQL
- HTML, CSS, JavaScript

## Project Structure
```
hospital-management/
│
├── database/
│   ├── hospital_db.sql
│   └── seed.sql
│
├── includes/
│   ├── config.php
│   ├── functions.php
│   └── header.php
│
├── css/
│   └── style.css
│
├── js/
│   └── script.js
│
├── admin/
│   ├── dashboard.php
│   ├── manage_doctors.php
│   └── manage_patients.php
│
├── doctors/
│   └── dashboard.php
│
├── patients/
│   └── dashboard.php
│
├── index.php
├── login.php
├── register.php
├── appointments.php
├── logout.php
└── setup.php
```

## Setup Instructions
### Option A (Recommended): Setup Wizard
1. Install XAMPP (or any PHP + MySQL stack).
2. Start **Apache** and **MySQL**.
3. Copy the project folder into your web root:
   - Example (XAMPP): `C:\xampp\htdocs\hospital-management`
4. Open the setup wizard:
   - `http://localhost/hospital-management/setup.php`
5. Fill in DB credentials and admin account details.
6. Click **Run Setup**. It will:
   - Create the database
   - Create tables from `database/hospital_db.sql`
   - Create the admin user you provide
   - (Optional) load demo data from `database/seed.sql`
7. After success, delete `setup.php` or keep `setup.lock` to prevent re-running.
8. Open the live site:
   - `http://localhost/hospital-management/index.php`

### Option B (Manual)
1. Create a database (for example `hospital_db`).
2. Import `database/hospital_db.sql` into that database.
3. (Optional) Import `database/seed.sql` for demo doctor/patient data.
4. Update database credentials in `includes/config.php`:
   - `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`
5. Open the project in your browser:
   - `http://localhost/your-project-folder/index.php`

## Quick Local Server (Optional)
If you have PHP installed, you can run:
```
php -S localhost:8000
```
Then open:
```
http://localhost:8000/index.php
```

## Default Accounts (Seed Data)
If you select **Install demo data** during setup (or import `database/seed.sql`), you will get:
- Doctor
  - Username: `drsmith`
  - Password: `doctor123`
- Patient
  - Username: `patient1`
  - Password: `patient123`

## Admin Account (Local Demo)
If you followed the local setup I ran on this machine:
- Username: `admin`
- Password: `admin123`

For other computers, the admin account is created during setup with the credentials you enter.

## Database Tables
- `users`: stores login credentials and role
- `patients`: patient profile linked to a user
- `doctors`: doctor profile linked to a user
- `appointments`: patient-doctor appointment details
- `billing`: billing records and payment status
- `rooms`: room information

## Pages
- `index.php`: landing page with login form and quick links
- `login.php`: role-based login
- `register.php`: patient registration
- `appointments.php`: book appointment (patient role)
- `admin/dashboard.php`: admin stats and navigation
- `admin/manage_doctors.php`: view doctors
- `admin/manage_patients.php`: view patients
- `doctors/dashboard.php`: doctor appointment list
- `patients/dashboard.php`: patient appointment list
- `logout.php`: end session

