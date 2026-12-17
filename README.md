# Secure PHP REST API & Task Management Service

A lightweight, framework-agnostic **RESTful API** built with **Core PHP 8+, OOPs architecture, and MySQL (PDO)** demonstrating defensive coding practices, token-based authentication, and SQL injection prevention.

## Key Features
- **RESTful Endpoints:** Clean `GET`, `POST`, `PUT`, and `DELETE` JSON API responses.
- **Security First:** Uses PDO prepared statements against SQL injection, input sanitization against XSS, and Bearer token validation.
- **Modular OOP Design:** Separation of database connection, authentication middleware, and business logic.

## API Endpoints

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `GET` | `/api.php?action=list` | Fetch all tasks (requires Bearer Token) |
| `POST` | `/api.php?action=create` | Create a new task with validation |
| `DELETE` | `/api.php?action=delete&id=1` | Delete a task securely by ID |

## Tech Stack
- **Backend:** PHP 8.1+ (OOP, PDO)
- **Database:** MySQL 8.0
- **Format:** JSON REST API
