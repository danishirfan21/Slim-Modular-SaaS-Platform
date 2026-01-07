# Complete Setup Guide

Follow these steps to get the Slim Modular SaaS Platform running on your local machine.

## Prerequisites Checklist

Before starting, ensure you have:

- [ ] PHP 8.2 or higher installed
- [ ] Composer installed
- [ ] MySQL 5.7+ or MariaDB 10.3+ installed and running
- [ ] Node.js 18+ and npm installed
- [ ] Git installed (optional)

### Verify Prerequisites

```bash
php -v        # Should show 8.2 or higher
composer -V   # Should show Composer version
mysql --version  # Should show MySQL version
node -v       # Should show v18 or higher
npm -v        # Should show npm version
```

## Step-by-Step Installation

### Part 1: Backend Setup (15 minutes)

#### 1. Navigate to Backend Directory

```bash
cd "Slim Modular SaaS Platform/backend"
```

#### 2. Install PHP Dependencies

```bash
composer install
```

This will install:
- Slim Framework 4
- PHP-DI container
- Eloquent ORM
- JWT library
- Twig template engine
- And other dependencies

**Wait for:** All packages to download and install (may take 2-5 minutes)

#### 3. Create Environment File

```bash
# Windows
copy .env.example .env

# Mac/Linux
cp .env.example .env
```

#### 4. Configure Database

Open `.env` in your text editor and update these lines:

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=slim_saas
DB_USERNAME=root
DB_PASSWORD=YOUR_MYSQL_PASSWORD
JWT_SECRET=your-random-secret-key-here-make-it-long-and-secure
```

**Important:** Replace `YOUR_MYSQL_PASSWORD` with your actual MySQL password.

#### 5. Create Database

Open MySQL command line or MySQL Workbench and run:

```sql
CREATE DATABASE slim_saas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or via command line:

```bash
# Windows
mysql -u root -p -e "CREATE DATABASE slim_saas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Mac/Linux
mysql -u root -p -e "CREATE DATABASE slim_saas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

#### 6. Run Database Migrations

```bash
php cli/migrate.php
```

**Expected output:**
```
Running migrations...

✓ Created companies table
✓ Created users table
✓ Created modules table
✓ Created company_modules table

✅ All migrations completed successfully!
```

#### 7. Seed Demo Data

```bash
php cli/seed.php
```

**Expected output:**
```
Seeding database...

✓ Created company: Acme Corporation
✓ Created admin user: admin@acme.com (password: password123)
✓ Created regular user: user@acme.com (password: password123)
✓ Created Article module

✅ Seeding completed successfully!

Login credentials:
Email: admin@acme.com
Password: password123
```

#### 8. Start Backend Server

```bash
php -S localhost:8000 -t public
```

**Expected output:**
```
PHP 8.2.x Development Server (http://localhost:8000) started
```

**Test it:** Open browser and go to `http://localhost:8000` - you should see a redirect to `/admin/login`

**Keep this terminal open!**

---

### Part 2: Frontend Setup (10 minutes)

#### 1. Open New Terminal

Keep the backend terminal running and open a new terminal window.

#### 2. Navigate to Frontend Directory

```bash
cd "Slim Modular SaaS Platform/frontend"
```

#### 3. Install Node Dependencies

```bash
npm install
```

This will install:
- React 18
- TypeScript
- Vite
- React Router
- Axios
- And other dependencies

**Wait for:** All packages to download and install (may take 3-5 minutes)

#### 4. Create Environment File

```bash
# Windows
copy .env.example .env

# Mac/Linux
cp .env.example .env
```

The default configuration should work:
```env
VITE_API_URL=http://localhost:8000
```

#### 5. Start Frontend Development Server

```bash
npm run dev
```

**Expected output:**
```
VITE v5.0.8  ready in 500 ms

➜  Local:   http://localhost:5173/
➜  Network: use --host to expose
```

**Test it:** Open browser and go to `http://localhost:5173`

---

## Verification & Testing

### 1. Test Admin Panel (Twig)

1. Open: `http://localhost:8000/admin/login`
2. Login with:
   - Email: `admin@acme.com`
   - Password: `password123`
3. You should see the dashboard

### 2. Test React Frontend

1. Open: `http://localhost:5173/login`
2. Login with same credentials
3. You should see the React dashboard

### 3. Test Module Installation

#### Via Admin Panel:
1. Go to `http://localhost:8000/admin/modules`
2. Click "Install" on Article module
3. Go to `http://localhost:8000/admin/articles`
4. Create a test article

#### Via React Frontend:
1. Go to `http://localhost:5173/articles`
2. Click "Create New Article"
3. Fill in the form and submit

### 4. Test API Directly

```bash
# Get JWT token
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password123"}'

# Copy the token from response, then:
curl -X GET http://localhost:8000/api/articles \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

---

## What You Should See

### Backend (Port 8000)
- ✅ API endpoints responding at `/api/*`
- ✅ Twig admin panel at `/admin/*`
- ✅ JSON responses for API calls
- ✅ Working authentication

### Frontend (Port 5173)
- ✅ React app loading
- ✅ Login/Register working
- ✅ Dashboard showing articles
- ✅ Article CRUD operations working

---

## Common Issues & Solutions

### Issue: "Database connection failed"

**Solution:**
1. Check MySQL is running: `mysql -u root -p`
2. Verify credentials in `backend/.env`
3. Ensure database exists: `SHOW DATABASES;`

### Issue: "composer: command not found"

**Solution:**
1. Install Composer from https://getcomposer.org/
2. Restart terminal after installation

### Issue: "CORS error in browser console"

**Solution:**
1. Check backend is running on port 8000
2. Verify `CORS_ALLOWED_ORIGINS` in `backend/.env` includes `http://localhost:5173`

### Issue: "Module not found" when installing Article module

**Solution:**
1. Ensure `backend/modules/Article/` directory exists
2. Check `backend/modules/Article/Routes/api.php` exists
3. Try reinstalling: `POST /api/modules/uninstall/article` then install again

### Issue: "Port already in use"

**Solution:**
```bash
# Backend (change port)
php -S localhost:8001 -t public

# Frontend (Vite will auto-increment to 5174)
npm run dev
```

Then update `VITE_API_URL` in frontend `.env`

---

## Next Steps

Now that everything is running:

1. **Explore the Admin Panel:**
   - Install/uninstall modules
   - Manage articles
   - View company information

2. **Explore the React Frontend:**
   - Create articles
   - Test authentication flow
   - Explore responsive design

3. **Review the Code:**
   - Backend structure in `backend/src/`
   - Module structure in `backend/modules/Article/`
   - React components in `frontend/src/`

4. **Create Your Own Module:**
   - Follow the guide in main README.md
   - Test module installation
   - Add custom features

5. **Test Multi-Tenancy:**
   - Register a new company via `/register`
   - Login with new account
   - Notice data isolation

---

## Production Deployment

When ready for production:

### Backend
1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false`
3. Generate strong `JWT_SECRET`
4. Enable Twig caching
5. Use production web server (Apache/Nginx)
6. Enable HTTPS

### Frontend
1. Build: `npm run build`
2. Upload `dist/` folder to hosting
3. Configure redirects for SPA routing
4. Update `VITE_API_URL` to production API

---

## Support

If you encounter issues:

1. Check the main README.md
2. Review error messages carefully
3. Verify all prerequisites are met
4. Check terminal output for clues

---

**Congratulations!** You now have a fully functional modular SaaS platform running locally.

Happy coding! 🚀
