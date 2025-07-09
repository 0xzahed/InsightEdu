# InsightEdu - Course & Exam Management System

A comprehensive, modern Learning Management System (LMS) built with Laravel, featuring role-based dashboards for students and instructors.

## 🌟 Features

### 📚 Course Management
- **Dynamic Course Creation**: Instructors can create, edit, and manage courses
- **Course Enrollment**: Students can browse and enroll in available courses
- **Course Materials**: Upload and manage course materials with Google Drive integration
- **Student Management**: View enrolled students, remove students, and manage course access

### 📝 Assignment System
- **Multi-step Assignment Creation**: Modern, intuitive assignment creation interface
- **Assignment Submission**: Students can submit files, text, URLs, and comments
- **Dynamic Requirements**: Support for rubrics, file types, and submission guidelines
- **Assignment Management**: Duplicate, edit, and organize assignments

### 🎯 Exam System
- **Comprehensive Exam Builder**: Create exams with various question types
- **Advanced Security**: Browser lockdown, webcam monitoring, screen recording
- **Flexible Scheduling**: Set start/end times, duration, and access controls
- **Multiple Attempts**: Configure attempt limits and grading methods
- **Real-time Exam Taking**: Student exam interface with timer and auto-submit

### 👥 User Management
- **Role-based Access**: Separate dashboards for students and instructors
- **Student Dashboard**: Course overview, assignments, exams, and grades
- **Instructor Dashboard**: Comprehensive course and student management
- **Dynamic Statistics**: Real-time stats and performance metrics

### ☁️ Google Drive Integration
- **File Storage**: Seamless integration with Google Drive for course materials
- **Automatic Organization**: Course-specific folders created automatically
- **Secure Access**: OAuth-based authentication for Google Drive

## 🛠️ Technology Stack

- **Backend**: Laravel 12.20.0
- **Database**: MySQL with comprehensive migrations
- **Frontend**: Modern responsive design with Tailwind CSS
- **Icons**: Font Awesome 6.0
- **JavaScript**: Vanilla JS with modern ES6+ features
- **Authentication**: Laravel's built-in authentication system
- **File Storage**: Google Drive API integration

## 📋 System Requirements

- PHP 8.2+
- Composer
- MySQL 5.7+ or PostgreSQL
- Node.js & NPM (for asset compilation)
- Google Cloud Platform account (for Drive integration)

## 🚀 Installation

### 1. Clone the Repository
```bash
git clone https://github.com/0xzahed/InsightEdu.git
cd InsightEdu
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Setup
```bash
php artisan migrate
```

### 5. Google Drive Setup (Optional)
1. Create a Google Cloud Platform project
2. Enable Google Drive API
3. Create OAuth credentials
4. Add credentials to `.env`:
```env
GOOGLE_DRIVE_CLIENT_ID=your_client_id
GOOGLE_DRIVE_CLIENT_SECRET=your_client_secret
GOOGLE_DRIVE_REDIRECT_URI=your_redirect_uri
```

### 6. Start Development Server
```bash
php artisan serve
```

## 📊 Database Schema

### Core Tables
- `users` - Student and instructor accounts
- `courses` - Course information and settings
- `course_student` - Student enrollment relationships
- `assignments` - Assignment details and configurations
- `assignment_submissions` - Student assignment submissions
- `exams` - Exam configurations and settings
- `exam_attempts` - Student exam attempts and results
- `exam_questions` - Individual exam questions
- `course_materials` - Course files and resources

## 🎨 User Interface

### Modern Design Features
- **Responsive Layout**: Works perfectly on desktop, tablet, and mobile
- **Dark/Light Theme Support**: Consistent branding with InsightEdu colors
- **Interactive Components**: Smooth animations and hover effects
- **Accessibility**: WCAG compliant design patterns
- **Modern Typography**: Inter font family for excellent readability

### Dashboard Features
- **Real-time Statistics**: Dynamic data updates
- **Quick Actions**: One-click access to common tasks
- **Navigation**: Intuitive sidebar and breadcrumb navigation
- **Search & Filters**: Advanced filtering and search capabilities

## 🔒 Security Features

- **CSRF Protection**: Built-in Laravel CSRF protection
- **Role-based Access Control**: Strict permission system
- **Input Validation**: Comprehensive form validation
- **Secure File Upload**: File type and size restrictions
- **Exam Security**: Browser lockdown and monitoring options

## 🧪 Testing

Run the test suite:
```bash
php artisan test
```

## 📈 Performance

- **Optimized Queries**: Efficient database relationships
- **Caching**: Laravel caching for improved performance
- **Asset Optimization**: Minified CSS and JS assets
- **Database Indexing**: Proper indexing for fast queries

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is licensed under the MIT License - see the [LICENSE.md](LICENSE.md) file for details.

## 🙏 Acknowledgments

- Laravel Framework for the robust backend foundation
- Tailwind CSS for the beautiful, responsive design
- Font Awesome for the comprehensive icon set
- Google Drive API for seamless file management

## 📧 Support

For support, email support@insightedu.com or create an issue in this repository.

## 🗺️ Roadmap

- [ ] Mobile app development
- [ ] Advanced reporting and analytics
- [ ] Integration with external LMS platforms
- [ ] Multi-language support
- [ ] Video conferencing integration
- [ ] Advanced grading algorithms
- [ ] Plagiarism detection

---

Made with ❤️ by the InsightEdu Team

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
