# 🚗 Bimmer Firmware Management System (Symfony 8)

## 📌 Overview

This application replaces the legacy firmware download system with a modern Symfony 8 application.

It ensures:

* Correct firmware delivery
* Zero risk of incorrect installation
* Easy management for non-technical users

---

## ⚙️ Requirements

* PHP 8.2+
* Composer
* MySQL
* Node.js (v18+)
* Symfony CLI (optional)

---

## 🚀 Installation

```bash
git clone <repository>
cd bimmer-firmware

composer install
npm install
npm run dev
```

---

## 🗄️ Database Setup

Edit `.env`:

```
DATABASE_URL="mysql://root:password@127.0.0.1:3306/bimmer"
```

Run:

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```

---

## ▶️ Run Application

```bash
symfony server:start
```

OR

```bash
php -S 127.0.0.1:8000 -t public
```

---

## 🌐 Access URLs

### User Page

```
http://localhost:8000/software-download
```

### Admin Panel

```
http://localhost:8000/admin
```

---

## 🧑‍💼 Admin Features

* Add firmware versions
* Edit firmware versions
* Delete firmware versions
* Preview firmware before saving
* Automatic validation
* Audit logs (track all changes)

---

## 🔒 Safety System

The system prevents incorrect firmware installation using:

* Hardware pattern detection
* Version normalization
* Compatibility matching
* Final safety validation

If mismatch occurs:
→ Download is BLOCKED

---

## 🔍 API Endpoint

```
POST /api/software/version
```

### Example Request:

```json
{
  "version": "3.3.5",
  "hwVersion": "CPAA_2022.10.10"
}
```

---

## 🧪 Testing

### Test Cases

| Scenario         | Expected Result |
| ---------------- | --------------- |
| Correct firmware | Download link   |
| Latest version   | "Up to date"    |
| Invalid hardware | Error message   |
| Mismatch         | Blocked         |

---

## 🧾 Audit Logs

Tracks:

* Created firmware
* Updated firmware
* Deleted firmware
* User responsible

---

## 🧠 Architecture

* Symfony 8 (Backend)
* Vue 3 (Frontend)
* EasyAdmin v5 (Admin Panel)
* MySQL (Database)

---

## 📁 Legacy Files

Located in:

```
/legacy/
```

Used for:

* Logic reference
* Initial data import

---

## 🏁 Summary

✔ Safe firmware matching
✔ Easy admin management
✔ Modern architecture
✔ Fully testable locally
✔ Production-ready solution

---
