# Membership Application

A Laravel 10 based membership application with social login (Google & Facebook) and tiered content access control.

## Features

### ✅ Core Features
- **Manual Registration & Login**: Traditional email/password authentication
- **Social Login**: Google and Facebook OAuth integration
- **Membership Tiers**: 3 membership types with different access levels
- **Content Access Control**: Articles and videos with membership-based restrictions
- **Responsive Design**: Built with Tailwind CSS

### 🎯 Membership Types

1. **Type A (Free)**
   - Access to 3 articles
   - Access to 3 videos
   - Price: Free

2. **Type B (Standard)**
   - Access to 10 articles
   - Access to 10 videos
   - Price: $50.00/year

3. **Type C (Premium)**
   - Unlimited articles access
   - Unlimited videos access
   - Price: $100.00/year

## Installation

### Prerequisites
- PHP 8.1+
- MySQL 5.7+
- Composer
- Node.js & NPM

### Setup Instructions

1. **Clone and Install Dependencies**
```bash
git clone <repository-url>
cd membership-app
composer install
npm install
```

2. **Environment Configuration**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Database Setup**
```bash
# Create MySQL database
mysql -u root -p
CREATE DATABASE memberships_app;

# Configure .env with database credentials
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=memberships_app
DB_USERNAME=root
DB_PASSWORD=your_password
```

4. **Social Media Credentials**
```bash
# Google OAuth
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT_URI=http://localhost/auth/google/callback

# Facebook OAuth
FACEBOOK_CLIENT_ID=your_facebook_app_id
FACEBOOK_CLIENT_SECRET=your_facebook_app_secret
FACEBOOK_REDIRECT_URI=http://localhost/auth/facebook/callback
```

5. **Run Migrations and Seed Database**
```bash
php artisan migrate
php artisan db:seed
```

6. **Build Frontend Assets**
```bash
npm run build
```

7. **Start Development Server**
```bash
php artisan serve
```

## Usage

### User Registration & Login

1. **Manual Registration**
   - Visit `/register`
   - Fill in name, email, and password
   - After registration, choose a membership plan

2. **Social Login**
   - Visit `/login` or `/register`
   - Click "Continue with Google" or "Continue with Facebook"
   - After successful OAuth, choose a membership plan

### Membership Selection

1. After login, users are redirected to membership selection page
2. Choose from 3 membership types (A, B, or C)
3. Free users can upgrade anytime from dashboard

### Content Access

- **Articles**: Access based on membership tier
- **Videos**: Access based on membership tier
- **Upgrade Path**: Easy upgrade from dashboard or content pages

## Configuration

### Social Media Setup

#### Google OAuth
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create new project
3. Enable Google+ API
4. Create OAuth 2.0 credentials
5. Add authorized redirect URI: `http://localhost/auth/google/callback`

#### Facebook OAuth
1. Go to [Facebook Developers](https://developers.facebook.com/)
2. Create new app
3. Add Facebook Login product
4. Configure OAuth redirect URI: `http://localhost/auth/facebook/callback`

### Database Schema

```
users
- id, name, email, password, membership_type_id, provider, provider_id, provider_token

membership_types
- id, name, max_articles, max_videos, price, description

user_memberships
- id, user_id, membership_type_id, start_date, end_date, is_active

articles
- id, title, content, featured_image, slug, is_published

videos
- id, title, description, video_url, thumbnail_url, duration, slug, is_published
```

## API Routes

### Authentication
- `POST /register` - Manual registration
- `POST /login` - Manual login
- `GET /auth/google` - Google OAuth redirect
- `GET /auth/google/callback` - Google OAuth callback
- `GET /auth/facebook` - Facebook OAuth redirect
- `GET /auth/facebook/callback` - Facebook OAuth callback

### Membership
- `GET /membership/select` - Membership selection page
- `POST /membership/choose` - Choose membership plan
- `GET /membership/upgrade` - Membership upgrade page

### Content
- `GET /articles` - Articles listing (membership restricted)
- `GET /articles/{id}` - Single article (membership restricted)
- `GET /videos` - Videos listing (membership restricted)
- `GET /videos/{id}` - Single video (membership restricted)

## Security Features

- Password hashing
- OAuth token encryption
- Membership access control middleware
- CSRF protection
- SQL injection prevention
- XSS protection

## Testing

```bash
# Run PHPUnit tests
php artisan test

# Run Laravel Dusk tests (if installed)
php artisan dusk
```

## Contributing

1. Fork the repository
2. Create feature branch
3. Make your changes
4. Add tests for new features
5. Submit pull request

## License

This project is licensed under the MIT License.

## Support

For support and questions:
- Email: support@example.com
- Documentation: [Project Wiki](wiki-url)
- Issues: [GitHub Issues](issues-url)

---

Built with ❤️ using Laravel 10, MySQL, and Tailwind CSS

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
