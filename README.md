# BBIZ Project

A professional full-stack web application featuring a Laravel backend API and a Vue.js frontend, orchestrated with Docker.

## 🏗 Project Structure

- **`backend/`**: Laravel 11.x API.
- **`frontend/`**: Vue 3 + Vite + TypeScript + Tailwind CSS v4.
- **`docker/`**: Docker configuration files (PHP 8.4-fpm, Supervisor, Entrypoint).

## 🚀 Quick Start

### Prerequisites
- Docker & Docker Compose

### Installation

1.  **Clone the repository**:
    ```bash
    git clone <repository-url>
    cd bbiz
    ```

2.  **Start the environment**:
    ```bash
    docker-compose up --build -d
    ```

3.  **Access the application**:
    - **Frontend**: [http://localhost:5173](http://localhost:5173)
    - **Backend API**: [http://localhost:8000](http://localhost:8000)
    - **phpMyAdmin**: [http://localhost:8080](http://localhost:8080)

## 🔐 Authentication

Default user created during seeding:
- **Email**: `bbizowner@example.com`
- **Password**: `bbiz@2026`
- **Role**: `System User`

## 🛠 Tech Stack

### Backend
- **Framework**: Laravel 11
- **PHP Version**: 8.4
- **Database**: MySQL 8.0
- **Auth**: Laravel Sanctum

### Frontend
- **Framework**: Vue 3 (Composition API)
- **State Management**: Pinia
- **Routing**: Vue Router
- **Styling**: Tailwind CSS v4
- **Icons**: Iconify (@iconify/vue)
- **HTTP Client**: Axios

## 🐳 Docker Services

- **`app`**: Runs PHP-FPM, Laravel server, and Vue dev server managed by Supervisor.
- **`mysql`**: Database server.
- **`phpmyadmin`**: Database management interface.

## 📝 Commands

- **Stop project**: `docker-compose down`
- **Restart project**: `docker-compose restart`
- **View logs**: `docker logs -f bbiz-app`
- **Run Artisan commands**: `docker exec bbiz-app php backend/artisan <command>`
- **Run NPM commands**: `docker exec bbiz-app npm --prefix /var/www/frontend <command>`

## ✅ Git Hooks (Lefthook)

This repo uses Lefthook to run frontend and backend checks on `pre-commit` (inside the `app` container).

1. Install Lefthook (recommended):
   ```bash
   npm install
   ```

2. Install hooks:
   ```bash
   npx lefthook install
   ```

Config lives in `lefthook.yaml`.
