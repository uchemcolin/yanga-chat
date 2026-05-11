# 🚀 Yanga Chat

A modern real-time messaging platform built with Laravel, Pusher Channels, Breeze authentication, and MySQL.

Yanga Chat enables seamless communication through private messaging, group conversations, and real-time event broadcasting powered by WebSockets.

Built with scalability, responsiveness, and clean backend architecture in mind.

---

## ✨ Features

- 🔐 Secure authentication with Laravel Breeze
- 💬 Real-time private messaging
- 👥 Group chat functionality
- ⚡ Instant message delivery
- 📡 WebSocket-powered communication
- 🟢 Online/offline user presence
- 🔔 Real-time notifications
- 🗄 MySQL database integration
- 🎨 Responsive UI with Tailwind CSS
- 📱 Mobile-friendly interface
- 🚀 Scalable cloud-powered architecture

---

## 🛠 Tech Stack

### Backend
- Laravel
- PHP
- Laravel Breeze

### Frontend
- Blade Templates
- Tailwind CSS
- JavaScript
- Laravel Echo

### Database
- MySQL

### Real-Time Infrastructure
- Pusher Channels
- WebSockets
- Event Broadcasting

---

## 📸 Screenshots

### Authentication

![Login](public/screenshots/login.png)

### Private Chat

![Private Chat](public/screenshots/private-chat.png)

### Group Chat

![Group Chat](public/screenshots/group-chat.png)

---

## ⚙️ Installation

Clone the repository:

```bash
git clone https://github.com/yourusername/yanga-chat.git
```

Move into the project directory:

```bash
cd yanga-chat
```

Install dependencies:

```bash
composer install
npm install
```

Create environment file:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Configure your database and Pusher credentials inside `.env`

Run migrations:

```bash
php artisan migrate
```

Start the Laravel server:

```bash
php artisan serve
```

Start Vite:

```bash
npm run dev
```

---

## 🔥 Real-Time Messaging

Yanga Chat uses Pusher Channels and Laravel Broadcasting to provide low-latency real-time communication between connected users.

Implemented real-time features include:

- Instant private messaging
- Live group conversations
- Real-time notifications
- Presence channels
- Event broadcasting

Pusher Channels provides hosted WebSocket infrastructure for scalable real-time applications. ([pusher.com](https://pusher.com/channels/?utm_source=chatgpt.com))

---

## 🔒 Authentication

Authentication is implemented using Laravel Breeze and includes:

- User registration
- Secure login/logout
- Password reset
- Session authentication
- CSRF protection

Laravel Breeze provides lightweight authentication scaffolding for Laravel applications. ([github.com](https://github.com/laravel/breeze?utm_source=chatgpt.com))

---

## 📡 Broadcasting System

This project leverages:

- Laravel Broadcasting
- Laravel Echo
- Pusher Channels
- Private Channels
- Presence Channels

to deliver seamless real-time communication.

---

## 🧠 Architecture Highlights

- MVC architecture
- Event-driven communication
- Scalable WebSocket infrastructure
- Queue-ready backend design
- RESTful application structure
- Real-time event broadcasting

---

## 🚀 Future Improvements

- Typing indicators
- Read receipts
- File & image uploads
- Voice messages
- Video calling
- Redis queue integration
- Docker support
- API versioning
- CI/CD deployment pipeline

---

## 📈 Scalability

Yanga Chat is designed with scalable event broadcasting architecture using Laravel Broadcasting and Pusher Channels for handling concurrent real-time connections efficiently.

---

## 🏗 System Design

The application follows Laravel’s MVC architecture while leveraging WebSocket event broadcasting to synchronize communication between connected users in real time.

Core architectural components include:

- Laravel backend services
- Pusher WebSocket infrastructure
- Event broadcasting layer
- MySQL persistence layer
- Real-time frontend updates via Laravel Echo

---

## 📄 License

This project is licensed under the MIT License.