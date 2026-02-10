# Employee Tracking System

A comprehensive employee time tracking and task management system built with CodeIgniter 3, MySQL, Bootstrap, jQuery, and AJAX.

## Features

- Employee login/logout tracking
- Real-time work session monitoring
- Task management and tracking
- Admin dashboard with employee activity monitoring
- Detailed reporting and analytics
- Export functionality (CSV, PDF)
- Responsive design for all devices
- Role-based access control (Admin/Employee)

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- CodeIgniter 3.x
- Modern web browser with JavaScript enabled

## Installation

1. Clone the repository to your web server directory:
```bash
git clone https://github.com/yourusername/employee-tracking.git
```

2. Create a MySQL database named `employee_tracking`

3. Import the database schema:
```bash
mysql -u your_username -p employee_tracking < application/sql/employee_tracking.sql
```

4. Configure your database connection in `application/config/database.php`:
```php
$db['default'] = array(
    'hostname' => 'localhost',
    'username' => 'your_username',
    'password' => 'your_password',
    'database' => 'employee_tracking',
    'dbdriver' => 'mysqli',
    // ... other settings ...
);
```

5. Set up your web server to point to the project directory

6. Access the system through your web browser:
```
http://localhost/employee-tracking
```

7. Login with the default admin credentials:
- Username: admin
- Password: admin123

## Default Admin Account

The system comes with a default admin account for initial setup:

- Username: admin
- Password: admin123

**Important**: Change the default admin password after first login!

## Directory Structure

```
employee-tracking/
├── application/
│   ├── config/
│   ├── controllers/
│   ├── models/
│   ├── views/
│   └── sql/
├── system/
└── index.php
```

## Security Considerations

1. Change the default admin password immediately after installation
2. Configure proper file permissions
3. Use HTTPS in production
4. Regularly backup the database
5. Keep the system and dependencies updated

## Contributing

1. Fork the repository
2. Create your feature branch
3. Commit your changes
4. Push to the branch
5. Create a new Pull Request

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Support

For support, please open an issue in the GitHub repository or contact the system administrator. 