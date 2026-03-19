# 📦 StockFlow API

> REST API for StockFlow — an inventory manager for local businesses. Built with Laravel 11 + Sanctum.

![Laravel](https://img.shields.io/badge/Laravel_11-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)
![CI](https://github.com/yourusername/stockflow-api/actions/workflows/ci.yml/badge.svg)

🔗 **Frontend:** [stockflow-ui](https://github.com/yourusername/stockflow-ui)  
🚀 **Live API:** `https://stockflow-api.up.railway.app`

---

## Features

- JWT-less auth via Laravel Sanctum
- Product CRUD with SKU, categories, pricing
- Stock movements (in / out / adjust) with full history
- Low-stock alerts per product
- Dashboard stats endpoint
- 7 feature tests + GitHub Actions CI

## Quick Start

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Demo credentials after seeding:
- Email: `demo@stockflow.com`
- Password: `password`

## API Reference

```
POST   /api/auth/register
POST   /api/auth/login
POST   /api/auth/logout
GET    /api/auth/me

GET    /api/dashboard
GET    /api/products/low-stock
GET    /api/products
POST   /api/products
GET    /api/products/{id}
PUT    /api/products/{id}
DELETE /api/products/{id}

GET    /api/products/{id}/movements
POST   /api/products/{id}/movements

GET    /api/categories
POST   /api/categories
PUT    /api/categories/{id}
DELETE /api/categories/{id}
```

## Deploy (Railway)

1. Create project on [railway.app](https://railway.app)
2. Add MySQL plugin
3. Set env vars: `APP_KEY`, `DB_*`, `FRONTEND_URL`
4. Deploy from GitHub

## Tech Stack

| | |
|---|---|
| Framework | Laravel 11 |
| Auth | Laravel Sanctum |
| Database | MySQL 8 |
| Testing | PHPUnit (Feature tests) |
| CI | GitHub Actions |
| Deploy | Railway |
