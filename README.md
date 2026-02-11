# Volunteer Management System

A full-stack volunteer management application built with **Next.js** (React) and **Laravel**.

## Features

### Frontend (Next.js + React)
- ✅ Login page with JWT authentication
- ✅ Dashboard with total, active, and inactive volunteer statistics
- ✅ Volunteer list with pagination, search, and filter
- ✅ Add/Edit volunteer form with validation and image upload
- ✅ Clean UI with reusable components
- ✅ API handling with loading & error states
- ✅ Responsive design with Tailwind CSS

### Backend (Laravel)
- ✅ JWT authentication (tymon/jwt-auth)
- ✅ CRUD APIs for volunteers
- ✅ Pagination, search, and filter APIs
- ✅ Image upload API
- ✅ Status toggle API
- ✅ Proper validation and API resources
- ✅ Clean architecture

### Bonus Features
- ✅ Excel import functionality
- ✅ Role-based access control (admin/user)
- ✅ RESTful API structure

## Tech Stack

**Frontend:**
- Next.js 14
- React 18
- TypeScript
- Tailwind CSS
- Axios
- React Hook Form
- React Hot Toast

**Backend:**
- Laravel 10
- PHP 8.2
- MySQL 8.0
- JWT Authentication
- Laravel Excel (Maatwebsite)

## Prerequisites

- PHP >= 8.2
- Composer
- Node.js >= 18
- npm or yarn
- MySQL >= 8.0
- Docker & Docker Compose (optional)

## Installation

### Option 1: Docker Setup (Recommended)

1. Clone the repository:
```bash
git clone <repository-url>
cd task
```

2. Start Docker containers:
```bash
docker-compose up -d
```

3. Install backend dependencies:
```bash
docker exec -it volunteer_backend composer install
```

4. Set up backend environment:
```bash
docker exec -it volunteer_backend cp .env.example .env
docker exec -it volunteer_backend php artisan key:generate
docker exec -it volunteer_backend php artisan jwt:secret
```

5. Run migrations:
```bash
docker exec -it volunteer_backend php artisan migrate
```

6. Install frontend dependencies:
```bash
docker exec -it volunteer_frontend npm install
```

7. Create frontend environment file:
```bash
cd frontend
cp .env.local.example .env.local
```

### Option 2: Manual Setup

#### Backend Setup

1. Navigate to backend directory:
```bash
cd backend
```

2. Install dependencies:
```bash
composer install
```

3. Copy environment file:
```bash
cp .env.example .env
```

4. Generate application key:
```bash
php artisan key:generate
```

5. Generate JWT secret:
```bash
php artisan jwt:secret
```

6. Configure database in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=volunteer_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

7. Run migrations:
```bash
php artisan migrate
```

8. Create storage link:
```bash
php artisan storage:link
```

9. Start Laravel server:
```bash
php artisan serve
```

#### Frontend Setup

1. Navigate to frontend directory:
```bash
cd frontend
```

2. Install dependencies:
```bash
npm install
```

3. Create environment file:
```bash
cp .env.local.example .env.local
```

4. Update `.env.local`:
```env
NEXT_PUBLIC_API_URL=http://localhost:8000/api
```

5. Start development server:
```bash
npm run dev
```

## Default Credentials

After running migrations, create a user via the registration endpoint or use:

**Email:** admin@example.com  
**Password:** password

You can create a user via the registration API or seed the database.

## API Endpoints

### Authentication
- `POST /api/register` - Register new user
- `POST /api/login` - Login user
- `POST /api/logout` - Logout user
- `GET /api/me` - Get current user
- `POST /api/refresh` - Refresh JWT token

### Volunteers
- `GET /api/volunteers` - Get volunteers list (with pagination, search, filter)
- `GET /api/volunteers/{id}` - Get volunteer details
- `POST /api/volunteers` - Create volunteer
- `PUT /api/volunteers/{id}` - Update volunteer
- `DELETE /api/volunteers/{id}` - Delete volunteer
- `POST /api/volunteers/{id}/toggle-status` - Toggle volunteer status
- `GET /api/volunteers/statistics` - Get volunteer statistics
- `POST /api/volunteers/import` - Import volunteers from Excel

### Query Parameters (for GET /api/volunteers)
- `page` - Page number (default: 1)
- `per_page` - Items per page (default: 10)
- `search` - Search term (searches name, email, mobile)
- `status` - Filter by status (active/inactive)
- `sort_by` - Sort field (default: created_at)
- `sort_order` - Sort order (asc/desc, default: desc)

## Database Structure

### Users Table
- id
- name
- email
- password
- role (admin/user)
- timestamps

### Volunteers Table
- id
- name
- email
- country_code
- mobile
- profile_image
- status (active/inactive)
- timestamps

## Testing

Run backend tests:
```bash
cd backend
php artisan test
```

## Excel Import Format

The Excel file should have the following columns:
- name (required)
- email (required, must be unique)
- country_code (optional, default: +1)
- mobile (required)
- status (optional, active/inactive, default: active)

## Project Structure

```
task/
├── backend/                 # Laravel API
│   ├── app/
│   │   ├── Http/
│   │   │   └── Controllers/
│   │   │       └── Api/
│   │   ├── Models/
│   │   └── Http/
│   │       └── Resources/
│   ├── database/
│   │   ├── migrations/
│   │   └── factories/
│   ├── routes/
│   │   └── api.php
│   └── tests/
├── frontend/                # Next.js App
│   ├── app/                # App router pages
│   ├── components/        # Reusable components
│   ├── lib/                # API services & utilities
│   └── public/
├── docker-compose.yml
└── README.md
```

## Screenshots

### Login Page
- Clean, modern login interface with form validation

### Dashboard
- Statistics cards showing total, active, and inactive volunteers
- Quick action buttons

### Volunteers List
- Table view with pagination
- Search and filter functionality
- Status badges
- Action buttons (Edit, Toggle Status, Delete)

### Add/Edit Volunteer Form
- Form validation
- Image upload with preview
- Country code and mobile number fields
- Status selection

## Development

### Backend Development
```bash
cd backend
php artisan serve
```

### Frontend Development
```bash
cd frontend
npm run dev
```

## Production Build

### Frontend
```bash
cd frontend
npm run build
npm start
```


## Troubleshooting

### CORS Issues
- Ensure CORS is properly configured in `config/cors.php`
- Check that `supports_credentials` is set to `true`

### Image Upload Issues
- Ensure storage link is created: `php artisan storage:link`
- Check file permissions on `storage/app/public`

### JWT Token Issues
- Ensure JWT secret is generated: `php artisan jwt:secret`
- Check token expiration settings in `config/jwt.php`


