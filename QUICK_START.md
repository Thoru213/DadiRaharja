# 🚀 Quick Start Guide

## Start Development Server

```powershell
cd d:\HERDIN\CODE\LARAPEL\DadiRaharja\BackEnd
php artisan serve
```

Then visit: **http://localhost:8000**

---

## Available Routes

### Public Pages
- **Homepage:** http://localhost:8000/
- **Pertanian:** http://localhost:8000/cakupan/pertanian
- **Pariwisata:** http://localhost:8000/cakupan/pariwisata
- **UMKM:** http://localhost:8000/cakupan/umkm

### Admin Pages
- **Admin Login:** http://localhost:8000/admin/login
- **Admin Dashboard:** http://localhost:8000/admin

### Authentication
- **Login:** http://localhost:8000/login
- **Register:** http://localhost:8000/register
- **Dashboard:** http://localhost:8000/dashboard

---

## File Locations

### Add New Public Page
1. Create Blade file: `resources/views/frontend/page-name.blade.php`
2. Create controller method in `PageController.php`
3. Add route in `routes/web.php`

### Edit Existing Pages
- **Homepage:** `resources/views/frontend/index.blade.php`
- **Pertanian:** `resources/views/frontend/cakupan/pertanian.blade.php`
- **Pariwisata:** `resources/views/frontend/cakupan/pariwisata.blade.php`
- **UMKM:** `resources/views/frontend/cakupan/umkm.blade.php`

### Edit Layout/Design
- **Main Layout:** `resources/views/layouts/frontend.blade.php`
- **Header/Navigation:** `resources/views/partials/header.blade.php`
- **Footer:** `resources/views/partials/footer.blade.php`

### Assets
- **CSS:** `public/assets/css/`
- **JavaScript:** `public/assets/js/`
- **Images:** `public/assets/images/`

---

## Common Tasks

### Clear Cache
```bash
php artisan route:clear
php artisan view:clear
php artisan config:clear
php artisan cache:clear
```

### View All Routes
```bash
php artisan route:list
```

### Run Database Migrations
```bash
php artisan migrate
```

### Create New Admin User
```bash
php artisan tinker
```
Then in tinker:
```php
$admin = new App\Models\Admin();
$admin->name = 'Admin';
$admin->email = 'admin@example.com';
$admin->password = bcrypt('password');
$admin->save();
```

---

## Troubleshooting

### Page Not Found (404)
1. Clear route cache: `php artisan route:clear`
2. Check routes: `php artisan route:list`
3. Verify view exists in `resources/views/`

### Assets Not Loading
1. Check file exists in `public/assets/`
2. Clear browser cache (Ctrl + Shift + R)
3. Check browser console for errors

### Database Error
1. Check `.env` file has correct database credentials
2. Run migrations: `php artisan migrate`
3. Verify database exists

---

## Development Workflow

1. **Edit Blade Template** → Changes appear immediately
2. **Edit Controller** → May need to refresh
3. **Edit Routes** → Run `php artisan route:clear`
4. **Edit .env** → Run `php artisan config:clear`

---

**Need help? Check `MIGRATION_COMPLETE.md` for detailed information.**
