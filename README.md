# National Health System

A secure, full-stack, object-oriented PHP web application designed to manage a National Health Database. The system features role-based access control (RBAC), secure database interactions, and a responsive, modern user interface.

## 🚀 Features

- **Role-Based Access Control (RBAC):** Distinct dashboards and capabilities for Admins, Doctors, and Patients.
- **Secure Authentication:** Robust user session management, password hashing, and restricted administrative registration.
- **Object-Oriented Architecture:** Clean, maintainable, and scalable PHP codebase using OOP principles.
- **Data Security:** Secure database interactions using PDO and prepared statements to prevent SQL injection.
- **Medical Management:** Comprehensive modules for managing patient medical records and doctor prescriptions.
- **Modern UI:** Fully responsive and aesthetically pleasing frontend built using Tailwind CSS v4.

## 🛠️ Technology Stack

- **Backend:** PHP (Object-Oriented)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Styling:** Tailwind CSS v4
- **Server Environment:** Apache (via XAMPP/LAMPP)

## 📁 Project Structure

```
National Health System/
├── assets/         # Static assets (images, compiled CSS/JS)
├── classes/        # PHP Object-Oriented classes (User, Admin, Doctor, Patient, Database)
├── config/         # Database configuration and environment variables
├── includes/       # Reusable components (header, footer, navigation)
├── pages/          # Role-specific modules and views (dashboard, records, auth)
└── index.php       # Application entry point
```

## ⚙️ Installation & Setup

1. **Prerequisites:** Ensure you have [XAMPP](https://www.apachefriends.org/index.html) (or an equivalent LAMP/WAMP stack) installed.
2. **Clone the Repository:** Clone or extract the project folder into your web server's document root (e.g., `htdocs` or `/var/www/html/`).
3. **Database Configuration:**
   - Import the provided SQL database schema (if available) into your MySQL server via phpMyAdmin.
   - Update the database connection credentials in the `config/` directory (e.g., `db.php` or `config.php`) to match your local setup.
4. **Tailwind CSS (Development):** If you need to modify styles, ensure you have Node.js installed to recompile the Tailwind CSS v4 classes if necessary.
5. **Run the Application:** Start the Apache and MySQL modules in your XAMPP control panel. Navigate to `http://localhost/National%20Health%20System` in your browser.

## 🔒 Security Notes

- This project strictly enforces a "single admin" policy where administrative account creation is isolated from standard user management to prevent unauthorized privilege escalation.
- Input validation and sanitization are implemented across all forms.

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).
