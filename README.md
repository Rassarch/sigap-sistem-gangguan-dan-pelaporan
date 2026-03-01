# 🎫 SIGAP - Sistem Gangguan dan Pelaporan

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

**Modern Web-Based Trouble Ticketing System**

[Demo](#) · [Report Bug](#) · [Request Feature](#)

</div>

---

## 📋 Tentang Project

SIGAP (Sistem Gangguan dan Pelaporan) adalah aplikasi web trouble ticketing system yang dirancang untuk mengelola dan memonitor laporan gangguan jaringan secara terstruktur. Project ini mengubah proses pelaporan yang sebelumnya dilakukan melalui media komunikasi seperti Telegram menjadi sistem digital yang lebih organized dan mudah dianalisis.

### ✨ Fitur Utama

- 📊 **Dashboard Analytics** - Visualisasi real-time status tickets (Open, In Progress, Closed)
- 🎟️ **Ticket Management** - CRUD operations dengan search & filter functionality
- 👥 **Role-Based Access Control** - Admin dan Technician dengan permission yang berbeda
- 📝 **Activity Logging** - Audit trail untuk setiap perubahan ticket
- 🎨 **Modern UI/UX** - Glassmorphism navbar, smooth transitions, responsive design
- 🔍 **Advanced Search** - Real-time filtering berdasarkan ID, title, dan status

### 🎯 Use Case

Project ini cocok untuk:
- Divisi IT/Network Operations yang membutuhkan sistem ticketing internal
- Perusahaan yang ingin mendigitalisasi proses pelaporan gangguan
- Learning project untuk memahami full-stack development dengan Laravel

---

## 🛠️ Tech Stack

### Backend
- **Framework:** Laravel 11
- **Language:** PHP 8.2
- **Authentication:** Laravel Breeze
- **Database:** MySQL 8.0 / PostgreSQL

### Frontend
- **Template Engine:** Blade
- **CSS Framework:** Tailwind CSS 3
- **JavaScript:** Alpine.js
- **Build Tool:** Vite

### Tools & Libraries
- Composer
- NPM
- Git

---

## 📸 Screenshots

### Dashboard
![Dashboard](screenshots/dashboard.png)

### Ticket List
![Ticket List](screenshots/ticket.png)

### Ticket Detail
![Ticket Detail](screenshots/ticket-detail.png)

---

## 🚀 Installation

### Prerequisites

Pastikan sudah terinstall:
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL atau PostgreSQL

### Step-by-Step

1. **Clone repository**
   ```bash
   git clone https://github.com/username/sigap.git
   cd sigap
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   
   Edit file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sigap_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Run migrations & seeders**
   ```bash
   php artisan migrate --seed
   ```

6. **Build assets**
   ```bash
   npm run dev
   ```

7. **Start server**
   ```bash
   php artisan serve
   ```

8. **Akses aplikasi**
   
   Buka browser: `http://localhost:8000`

---

## 👤 Default Users

Setelah seeding, gunakan akun berikut:

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@sigap.test | password |
| Technician | tech@sigap.test | password |

---

## 📁 Project Structure

```
sigap/
├── app/
│   ├── Http/Controllers/    # Controllers
│   ├── Models/              # Eloquent Models
│   ├── Policies/            # Authorization Policies
│   └── ...
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/             # Database seeders
├── resources/
│   ├── views/               # Blade templates
│   │   ├── dashboard/       # Dashboard views
│   │   ├── tickets/         # Ticket views
│   │   └── layouts/         # Layout templates
│   └── css/                 # Styles
├── routes/
│   └── web.php              # Web routes
└── ...
```

---

## 🔐 Roles & Permissions

### Admin
- ✅ Lihat semua tickets
- ✅ Buat, edit, dan hapus tickets
- ✅ Assign tickets ke technician
- ✅ Ubah status tickets
- ✅ Akses penuh ke semua fitur

### Technician
- ✅ Lihat tickets yang di-assign ke mereka
- ✅ Update status tickets
- ✅ Tambah activity log
- ❌ Tidak bisa hapus tickets

---

## 🎨 Design System

### Color Palette
- **Primary:** `#D52122` (Telkom Red)
- **Secondary:** `#FFF7E5` (Cream)
- **Success:** `#10B981` (Green)
- **Warning:** `#F59E0B` (Orange)
- **Danger:** `#EF4444` (Red)

### Status Colors
- **Open:** Red (`#D52122`)
- **In Progress:** Blue (`#3B82F6`)
- **Closed:** Green (`#10B981`)

---

## 📝 Database Schema

### Users
- id, name, email, password, role (admin/technician)

### Tickets
- id, title, description, status (open/in_progress/closed)
- user_id (reporter), technician_id (assigned)
- timestamps

### Activity Logs
- id, ticket_id, message
- timestamps

---

## 🤝 Contributing

Contributions are welcome! Silakan:

1. Fork project ini
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

---

## 📄 License

Distributed under the MIT License. See `LICENSE` for more information.

---

## 👨‍💻 Author

**Rassya Rifqi**

- GitHub: [@Rassarch](https://github.com/Rassarch)
- Email: rrassya404@gmail.com

---

## 🙏 Acknowledgments

- Laravel Documentation
- Tailwind CSS
- Alpine.js
- Inspiration from modern ticketing systems

---

<div align="center">

**⭐ Star this repo if you find it helpful!**

Made with ❤️ for learning purposes

</div>