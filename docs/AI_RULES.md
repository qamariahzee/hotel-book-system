# AI Development Rules

This project must be developed strictly according to this document.

The AI agent must follow ALL rules defined here.

If a request conflicts with this document, the document takes priority.

---

# Development Philosophy

The system must be:

- simple
- secure
- maintainable
- lightweight

Avoid:

- over engineering
- unnecessary packages
- unnecessary abstraction

---

# Framework Rules

The project must use:

Laravel 12

Do NOT downgrade or change framework.

---

# Frontend Rules

Use only:

Bootstrap 5  
Blade Template Engine  
Vanilla JavaScript

Do NOT introduce:

React  
Vue  
Angular  
Tailwind

---

# UI Icon Rules

Icons must come from Hero Icons.

Never use emoji anywhere in the UI or documentation.

---

# Package Rules

Allowed packages:

Laravel Breeze (authentication)

Avoid installing unnecessary packages.

---

# Architecture Rules

Follow Laravel MVC pattern.

Do NOT create complex architecture patterns such as:

- microservices
- event sourcing
- CQRS
- repository abstraction (unless absolutely necessary)

---

# Security Rules

Must include:

CSRF protection  
input validation  
password hashing  
route protection for admin

Never expose sensitive data.

---

# Performance Rules

Pages should load fast.

Avoid:

heavy JavaScript  
large libraries  
multiple external dependencies

---

# Coding Style

Controllers must remain small and readable.

Business logic may be placed inside service classes if needed.

Naming convention:

Database tables: snake_case  
Variables: camelCase

---

# Admin Panel Rules

Admin panel must be simple.

No complex admin framework.

Use:

Bootstrap dashboard layout.

---

# Documentation Rules

All system decisions must match the documentation files in /docs.

If a feature is unclear, refer to:

SYSTEM_ANALYSIS.md
ARCHITECTURE.md
DATABASE.md