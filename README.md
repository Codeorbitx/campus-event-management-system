# Campus Event & Workshop Management System

A Laravel-based web application for managing campus events and workshops, featuring student registration, an admin dashboard, and a secured REST API.

## Tech Stack
Laravel, MySQL, Bootstrap, REST API, Sanctum

## Features
- Authentication (Login/Register) with Laravel Breeze
- Admin Dashboard with live stats
- Event CRUD (Create, Read, Update, Delete)
- Student registration for events
- Event status badges (Upcoming/Ongoing/Closed)
- Search functionality
- Pagination
- REST API with Sanctum token authentication

## API Documentation

### Authentication
- **POST** `/api/login` — Login and receive an auth token
  - Body: `{ "email": "", "password": "" }`
  - Response: `{ "token": "..." }`

### Events API
- **GET** `/api/events` — Get all events
- **POST** `/api/events` — Create new event
  - Body: `{ "title": "", "event_date": "", "venue": "", "capacity": "" }`
- **GET** `/api/events/{id}` — Get single event
- **PUT** `/api/events/{id}` — Update event
- **DELETE** `/api/events/{id}` — Delete event