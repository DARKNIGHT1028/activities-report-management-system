# Activities Report Management System

A robust and secure Laravel-based web application designed to streamline the administration and tracking of student activities, event participations, and academic/extra-curricular achievements. 

The system features real-time progress monitoring, custom role-based portals for students and administrators, and an integrated **AI-Powered Controller Documentation Generator**.

---

## 🚀 Key Features

### 👨‍🎓 Student Portal
- **Dashboard Overview**: View overall progress, active participations, and recently earned achievements.
- **Activity Hub**: Explore active events published by administrators, accept/reject invitations, and track status in real-time.
- **Achievements Log**: Claim achievements upon completing activities and track the history of all earned rewards.
- **Academic Reports**: Download/view comprehensive PDF reports summarizing all activities and achievements.

### 🔑 Administrator Portal
- **Dashboard Analytics**: Overview of student registrations, active activities, and achievement distribution.
- **Activity Manager**: Fully featured CRUD dashboard to create, update, delete, and view activities.
- **Real-Time Tracking**: Monitor participant counts and approve completions for specific events.
- **Role Control**: Seamless transition and validation tools to manage administrative and student accounts.

### 🤖 AI-Powered Documentation Center
- **Automatic Analysis**: Automatically parses all Laravel controllers, routes, models, views, and database migration files.
- **Interactive Documentation**: Accessible at `/docs`, featuring searchable, clean tabs detailing each API endpoint and codebase element.
- **Dynamic Generation**: Generates comprehensive documentation using an LLM via the OpenAI API key.
- **PDF Export**: Print or download the complete system documentation directly.

---

## 🛠️ Tech Stack
- **Framework**: Laravel 11 (PHP)
- **Database**: MySQL / SQLite (configured via environment)
- **Frontend**: HTML5, Vanilla CSS (Modern CSS variables, responsive design), JavaScript (Blade template components)
- **Asset Bundler**: Vite
- **Integrations**: OpenAI API (for documentation generation)

---

## ⚙️ Access & Installation Guide

Follow these steps to set up the codebase and run it locally:

### 1. Prerequisites
Ensure you have the following installed on your machine:
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL/MariaDB server (or SQLite)
- Git

### 2. Clone the Repository
```bash
git clone https://github.com/DARKNIGHT1028/activities-report-management-system.git
cd activities-report-management-system
```

### 3. Install Dependencies
Run the following commands to install backend (PHP) and frontend (Node) packages:
```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 4. Environment Configuration
Copy the sample environment file to create your local `.env`:
```bash
cp .env.example .env
```
Open `.env` and configure your database settings:
```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=activitiesmanagement
DB_USERNAME=root
DB_PASSWORD=your_password
```
*(Optional) If you plan to generate new codebase documentation using AI, specify your OpenAI API key:*
```ini
OPENAI_API_KEY=your_openai_key_here
```

### 5. Generate Application Key & Migrate Database
```bash
# Generate the Laravel application key
php artisan key:generate

# Run database migrations and seeders to populate initial data
php artisan migrate --seed
```

### 6. Run the Application
Start the PHP built-in server and compile/serve assets using Vite:

**Terminal 1 (Laravel Server):**
```bash
php artisan serve
```

**Terminal 2 (Vite Compiler):**
```bash
npm run dev
```

The application will be available at `http://localhost:8000`.

---

## 📁 Codebase Navigation & Key Paths

- **Authentication Logic**: [AuthController.php](file:///C:/Xampp/htdocs/activities-report-management/app/Http/Controllers/AuthController.php)
- **Student Activities Control**: [StudentActivitiesController.php](file:///C:/Xampp/htdocs/activities-report-management/app/Http/Controllers/StudentActivitiesController.php)
- **Admin Activities Control**: [AdminActivityController.php](file:///C:/Xampp/htdocs/activities-report-management/app/Http/Controllers/AdminActivityController.php)
- **Documentation System Logic**: [DocumentationController.php](file:///C:/Xampp/htdocs/activities-report-management/app/Http/Controllers/DocumentationController.php)
- **Database Schema**: Check files under [database/migrations](file:///C:/Xampp/htdocs/activities-report-management/database/migrations)
- **Routes Configuration**: [routes/web.php](file:///C:/Xampp/htdocs/activities-report-management/routes/web.php) & [routes/api.php](file:///C:/Xampp/htdocs/activities-report-management/routes/api.php)

---

## 🧪 Testing and Verifying System
The project contains pre-configured test scripts to verify the core integrations:

- **Full System Integrity**: Run `php test_system.php` to run integration checks.
- **AI Docs System**: Run `php test_docs.php` to verify controller code analysis and OpenAI API connection.
- **Model and Database**: Run `php test_models_db.php` to verify basic database read/writes for all tables.
```bash
php test_system.php
php test_docs.php
php test_models_db.php
```

---

## 📄 License
This system is open-source software licensed under the [MIT License](LICENSE).
