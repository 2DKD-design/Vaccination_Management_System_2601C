==================================================
VACCINATION MANAGEMENT SYSTEM
ReadMe
==================================================

1. PROJECT DETAILS
--------------------------------------------------
Project Title   : Vaccination Management System
Project Team    :
                  Noel Enosh Khan - Student ID: 1726401
                  Abu Hanan - Student ID: 1723166
                  Muzahir Rehan - Student ID: 1726402
                  Najeeb Hussain - Student ID: 1726406
                  Rehan Ali - Student ID: 1726408
Curriculum      : 7144
Course          : DISM
Batch           : 2601C
Semester        : Second
Centre Name     : Aptech Garden
Faculty         : Wajhiya Abdul Aziz
Submission Date : 24-12-2026


2. PROJECT DESCRIPTION
--------------------------------------------------
The Vaccination Management System is a Laravel web application that
helps parents, hospitals and administrators manage vaccination activities.
Parents can register and maintain child profiles, submit appointment
requests and view vaccination schedules and records. Hospitals can manage
vaccine stock, review bookings and record vaccinations. Administrators can
approve or deny requests and manage hospitals, parents, children and reports.


3. MAIN FEATURES
--------------------------------------------------
- User registration and login for parents, hospitals and administrators
- Parent and child profile management
- Hospital registration and hospital activation/deactivation
- Vaccine inventory and stock management
- Appointment request submission, approval and denial
- Appointment booking and schedule management
- Vaccination recording and vaccination history
- Parent in-app appointment decision notifications
- Mark individual notifications as read
- Database-channel three-day appointment reminders
- Hospital search and vaccination schedule information
- Admin dashboards, reports and summaries


4. TECHNOLOGIES USED
--------------------------------------------------
Framework  : Laravel 12
Language   : PHP 8.2 or higher
Database   : MySQL
Front End  : Blade, HTML, CSS, JavaScript, Bootstrap
Build Tool : Vite, Tailwind CSS
Server     : WAMP, XAMPP or Laragon


5. SYSTEM REQUIREMENTS
--------------------------------------------------
- PHP 8.2 or higher
- Composer
- MySQL
- Node.js and npm
- A web browser (Chrome, Edge or Firefox)
- WAMP, XAMPP or Laragon


6. HOW TO INSTALL AND RUN
--------------------------------------------------
1. Copy the project folder to the computer.
2. Open a terminal inside the project folder.
3. Run: composer install
4. Run: npm install
5. Copy ".env.example" to ".env".
6. Create a MySQL database named VMS.
7. Set these values in ".env":
       DB_CONNECTION=mysql
       DB_HOST=127.0.0.1
       DB_PORT=3306
       DB_DATABASE=VMS
       DB_USERNAME=root
       DB_PASSWORD=
8. Run: php artisan key:generate
9. Run: php artisan migrate --seed
10. Optional: add demo workflow data with:
        php artisan db:seed --class=DemoWorkflowSeeder
11. Run: npm run build
12. Run: php artisan serve
13. Open: http://127.0.0.1:8000


7. LOGIN DETAILS
--------------------------------------------------
Test account created by DatabaseSeeder:
User  -> Email: test@example.com  Password: password

Demo accounts created by DemoWorkflowSeeder:
Parent   -> Email: demo-parent@example.test
Hospital -> Email: demo-hospital@example.test
Password for both demo accounts: password

Admin setup (fresh database only):
Run: php artisan tinker
Then create the administrator:

$admin = new App\Models\User();
$admin->name = 'Demo Administrator';
$admin->email = 'admin@example.test';
$admin->password = 'REPLACE_WITH_A_PASSWORD_YOU_CHOOSE';
$admin->role = App\Models\User::ROLE_ADMIN;
$admin->email_verified_at = now();
$admin->save();
exit

Replace the password placeholder with a private password you choose.
Do not put the actual password in this README.


8. PROJECT FOLDER STRUCTURE
--------------------------------------------------
app/                 - application controllers and models
routes/              - web and API routes
resources/views/     - Blade templates
database/migrations/ - database table definitions
database/seeders/    - sample vaccine and demo workflow data
public/              - images, CSS and JavaScript assets


9. KNOWN LIMITATIONS
--------------------------------------------------
- Laravel's reminder scheduler is registered; hosted environments must
  configure a recurring server cron or scheduler service.
- No reminder is sent when no scheduled appointment is exactly three days away.
- The current seeders do not create a default administrator account.
- Verification and email configuration may need to be completed for a
  live production environment.


10. ACKNOWLEDGEMENT
--------------------------------------------------
I would like to thank my faculty, Wajhiya Abdul Aziz, and Aptech for
their guidance and support during this project.

==================================================
