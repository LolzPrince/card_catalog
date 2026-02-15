# Карточный каталог библиотеки

## Описание продукта

Web-приложение для управления каталогом книг библиотеки на PHP с использованием MVC архитектуры.

### Функциональные возможности

**Публичная часть:**
- `/` — главная страница с поиском книг
- `/search` — поиск по названию книги или автору

**Авторизация:**
- `/auth/login` — страница входа
- `/auth/logout` — выход из системы

**Административная панель:**
- `/admin/dashboard` — управление авторами и книгами
- Добавление, редактирование, удаление авторов
- Добавление, редактирование, удаление книг

### Механизмы защиты

- CSRF-токены для всех POST-запросов
- Защита от XSS через экранирование вывода
- Защита от SQL-инъекций через prepared statements
- Безопасная настройка сессий (httponly, secure cookies)
- Тайм-аут сессии (30 минут)
- Security headers (X-Frame-Options, CSP)
- Проверка HTTP referer
- Валидация HTTP методов

## Установка

### 1. База данных

Создайте базу данных и импортируйте дамп:

```sql
CREATE DATABASE card_catalog CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

```bash
mysql -u root -p card_catalog < card_catalog.sql
```

Создайте пользователя БД:

```sql
CREATE USER 'app_user'@'localhost' IDENTIFIED BY 'password';
GRANT ALL PRIVILEGES ON card_catalog.* TO 'username'@'localhost';
FLUSH PRIVILEGES;
```

### 2. Размещение проекта

Скопируйте проект в директорию веб-сервера:

```bash
# Пример для Apache
cp -r card_catalog /var/www/card_catalog

# Для OpenServer
# Разместите проект в папку domains/card_catalog
```

### 3. Настройка подключения к БД

Отредактируйте `app/config/config.php`:

```php
return [
    'host' => '127.0.0.1',
    'dbname' => 'card_catalog',
    'username' => 'username',
    'password' => 'password',
    'charset' => 'utf8mb4',
];
```

### 4. Настройка веб-сервера

**Apache:** проект уже содержит `.htaccess` файлы. Убедитесь, что `mod_rewrite` включен.

**Nginx:** настройте перенаправление на `public/index.php`.

### 5. Права доступа

```bash
chmod -R 755 /var/www/card_catalog
chown -R www-data:www-data /var/www/card_catalog
```

## Требования

- PHP 7.4+
- MySQL 5.7+ / MariaDB 10.2+
- Apache с mod_rewrite / Nginx
- PDO расширение PHP

## Тестовый доступ

После установки для входа в админ-панель используйте логин admin и пароль password.
