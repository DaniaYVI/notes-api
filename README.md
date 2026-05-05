# Notes API - Laravel 12

## Description
REST API that allows CRUD operations for personal notes.

## Features
- Create notes
- Read notes
- Update notes
- Delete notes

## Technologies
- Laravel 12
- PHP
- MySQL
- XAMPP
- Postman

## Endpoints

| Method | Endpoint | Description |
|--------|--------|------------|
| GET | /api/notes | Get all notes |
| GET | /api/notes/{id} | Get note |
| POST | /api/notes | Create note |
| PATCH | /api/notes/{id} | Update note |
| DELETE | /api/notes/{id} | Delete note |

## ER Diagram
(Add image here)

## How to run
1. Clone project
2. Run `composer install`
3. Configure `.env`
4. Run `php artisan migrate`
5. Run `php artisan serve`