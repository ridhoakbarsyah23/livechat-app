### LiveChat App

Realtime chat application built using Node.js, Socket.IO, Laravel, MySQL, jQuery, AJAX, HTML, and Tailwind CSS.
This application allows users to communicate in realtime with fast message delivery using WebSocket technology.

### Features
- Realtime chat using Socket.IO
- Authentication system
- Send & receive messages instantly
- Online user status
- Responsive UI with Tailwind CSS
- REST API with Laravel
- MySQL database integration
- AJAX communication without page reload
- Modern chat interface

### Tech Stack
Backend
- PHP Laravel
- Node.js
- Socket.IO
- MySQL

Frontend
- HTML
- CSS
- Tailwind CSS
- JavaScript
- jQuery
- AJAX

### Installation
1. Clone the repository
- git clone https://github.com/ridhoakbarsyah23/livechat-app.git

2. Install dependencies
- composer install

3. Generate seeders
- php artisan db:seed

4. Setup Database
Edit file .env and configure your database connection
- DB_CONNECTION=mysql
- DB_HOST=127.0.0.1
- DB_PORT=3306
- DB_DATABASE=livechat
- DB_USERNAME=root
- DB_PASSWORD=

5. Run Migrations
- php artisan migrate

6. Start Laravel server
- php artisan serve

### Socket.IO Server
1. Masuk ke Folder Socket Server
- cd socket-server

2. Install dependencies
- npm install

3. Start Socket.IO server
- node server.js

### Copyright
© 2026 Ridho Akbarsyah. All rights reserved. This project is licensed