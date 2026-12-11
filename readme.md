# Normalux.ch

The best way to see what this project is to try it by yourself. It only takes 45 seconds.

https://www.normalux.ch/

## Getting Started

### Prerequisites

- PHP (⩾8.2)
- MySQL

### Installing

- Clone the repository and copy config files:

```bash
git clone https://github.com/BurkhalterY/normalux.ch.git
cd normalux.ch/application/config/
cp config.php.sample config.php
cp database.php.sample database.php
```

- Edit `database.php` with your MySQL credentials. In production, use a dedicated MySQL user with access to this database only (not `root`).
- Make sure `application/cache/` and `medias/` are writable by the web server (the login rate limiter stores its counters in `application/cache/`).
- Manually create the database and import `database/normalux.sql` into it.

You can use an all-in-one solution such as XAMPP or UwAmp to run this project. Alternatively, for local development only, you can use the following command in the repository root: `php -S 127.0.0.1:8000`.

> **Warning:** PHP's built-in server ignores `.htaccess`, so every file in the repository (SQL dump, logs, config...) can be downloaded through it. Never expose it to a network or use it in production; use Apache (with `AllowOverride All`) or an equivalent nginx configuration instead.

## Built With

- [CodeIgniter 3](https://codeigniter.com/userguide3/) - The PHP framework

## Contributing

This project is not actively maintained, but feel free to contribute. I'll read all issues and PR.

## Acknowledgments

- Pokédraw - A similar website belonging to the past. The original idea come from there.
