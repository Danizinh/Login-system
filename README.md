# Authentication & User Management System (Vanilla PHP)

A full-stack authentication and user management web application refactored from the ground up with clean architecture, security best practices, and modular front-end styling.

## Overview

Originally built three years ago as an early prototype, this project underwent a complete architectural overhaul to eliminate technical debt and apply modern engineering standards without relying on external frameworks.

### Key Highlights
- **Layered Back-End Architecture:** Separated into **Models**, **DAOs (Data Access Objects)**, **Services**, and **Controllers** for clear separation of concerns and maintainability.
- **Complete Auth Flow:** User registration, login, password recovery (*Forgot Password*), and Google OAuth integration.
- **Input Validation & Security:** Server-side input filtering (`filter_input`), strict type checks, prepared statements, and client-side HTML5 custom validation (`setCustomValidity`).
- **Modular Front-End:** Refactored CSS using centralized design tokens (`variables.css`), Flexbox/Grid layouts, and responsive styling.

## Tech Stack

- **Back-End:** PHP (Vanilla / OOP)
- **Database:** MySQL / MariaDB
- **Front-End:** HTML5, CSS3 (Custom Properties, Flexbox, CSS Grid), Vanilla JavaScript
- **Authentication:** Standard Session Auth + Google OAuth 2.0

## Project Structure

```text
├── config/          # Database connection & environment configuration
├── controllers/     # Request handling & routing logic
├── dao/             # Database queries & persistence layer
├── models/          # Data entities & domain structures
├── services/        # Business logic & external integrations (e.g., Google Auth)
├── public/
│   ├── css/
│   │   ├── variables.css   # Global CSS custom properties (colors, spacing, layout)
│   │   └── style.css       # Component & page styles
│   ├── js/                 # Form validation & UI interactivity
│   └── image/              # Static assets
└── views/           # Login, registration, and password recovery templates
```

## Getting Started

### Prerequisites
- PHP 8.0+
- MySQL or MariaDB
- Local server environment (e.g., XAMPP, Laragon, or PHP built-in server)

### Installation

1. **Clone the repository:**
   ```bash
   git clone [https://github.com/your-username/your-repo-name.git](https://github.com/your-username/your-repo-name.git)
   cd your-repo-name
   ```

2. **Set up the database:**
   - Create a new database in MySQL.
   - Import the provided SQL schema file (e.g., `database/schema.sql`).

3. **Configure credentials:**
   - Copy or update the database and Google OAuth credentials in your configuration file.

4. **Run the application:**
   - Start your local server and open the project in your browser.

## What I Learned & Improved

- Replaced legacy layout workarounds (`float`, arbitrary margins) with predictable **CSS Grid** and **Flexbox** structures.
- Centralized UI tokens in `variables.css` to maintain visual consistency across multiple views.
- Enforced strict input sanitization and validation on both client and server sides.

## Status

Currently **paused** after completing the core refactoring of the registration, login, and DAO layer. Future work may include wiring up auxiliary tables (`users_sessions`, `audit_logs`), externalizing environment credentials, and expanding authenticated features.
