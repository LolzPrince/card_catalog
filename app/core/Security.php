<?php

class Security {
    
    /**
     * Генерация CSRF токена
     * @return string
     */
    public static function generateCsrfToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Проверка CSRF токена
     * @param string $token
     * @return bool
     */
    public static function validateCsrfToken($token) {
        if (!isset($_SESSION['csrf_token'])) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Регенерация CSRF токена после использования
     */
    public static function regenerateCsrfToken() {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    
    /**
     * Инициализация безопасной сессии
     */
    public static function initSession() {
        if (session_status() === PHP_SESSION_NONE) {
            // Защита от session fixation
            ini_set('session.use_strict_mode', 1);
            ini_set('session.cookie_httponly', 1);
            ini_set('session.cookie_secure', isset($_SERVER['HTTPS']) ? 1 : 0);
            ini_set('session.cookie_samesite', 'Strict');
            ini_set('session.use_only_cookies', 1);
            
            session_start();
            
            // Регенерация ID сессии
            if (!isset($_SESSION['initiated'])) {
                session_regenerate_id(true);
                $_SESSION['initiated'] = true;
            }
        }
    }
    
    /**
     * Проверка авторизации администратора
     */
    public static function checkAuth() {
        if (!isset($_SESSION['admin']) || !isset($_SESSION['admin_id'])) {
            header('Location: /auth/login');
            exit;
        }
        
        // Проверка времени последней активности (тайм-аут 30 минут)
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
            self::logout();
            header('Location: /auth/login?error=timeout');
            exit;
        }
        
        $_SESSION['last_activity'] = time();
    }
    
    /**
     * Проверка авторизован ли пользователь
     * @return bool
     */
    public static function isAuthenticated() {
        return isset($_SESSION['admin']) && isset($_SESSION['admin_id']);
    }
    
    /**
     * Безопасный выход
     */
    public static function logout() {
        $_SESSION = array();
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
    }
    
    /**
     * Защита от XSS
     * @param mixed $data
     * @return mixed
     */
    public static function sanitizeOutput($data) {
        if (is_array($data)) {
            return array_map([self::class, 'sanitizeOutput'], $data);
        }
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Проверка прав доступа к HTTP методам
     * @param array $allowedMethods
     */
    public static function validateHttpMethod($allowedMethods) {
        $method = $_SERVER['REQUEST_METHOD'];
        if (!in_array($method, $allowedMethods)) {
            http_response_code(405);
            die('Method Not Allowed');
        }
    }
    
    /**
     * Проверка referer для дополнительной защиты
     * @return bool
     */
    public static function validateReferer() {
        if (!isset($_SERVER['HTTP_REFERER'])) {
            return false;
        }
        
        $referer = parse_url($_SERVER['HTTP_REFERER']);
        $host = $_SERVER['HTTP_HOST'];
        
        return isset($referer['host']) && $referer['host'] === $host;
    }
    
    /**
     * Проверка CSRF токена и referer для POST запросов
     * @return bool
     */
    public static function validateRequest() {
        // Проверяем только для POST запросов
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return true;
        }
        
        // Проверка CSRF токена
        if (!isset($_POST['csrf_token']) || !self::validateCsrfToken($_POST['csrf_token'])) {
            return false;
        }
        
        // Проверка referer
        if (!self::validateReferer()) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Установка заголовков безопасности
     */
    public static function setSecurityHeaders() {
        header('X-Frame-Options: DENY');
        header('X-Content-Type-Options: nosniff');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net; img-src 'self' data:;");
    }
    
    /**
     * Установка сообщения в сессию
     * @param string $message
     * @param string $type (success, danger, warning, info)
     */
    public static function setMessage($message, $type = 'info') {
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $type;
    }
    
    /**
     * Получение и удаление сообщения из сессии
     * @return array|null
     */
    public static function getMessage() {
        if (isset($_SESSION['message'])) {
            $message = [
                'text' => $_SESSION['message'],
                'type' => $_SESSION['message_type'] ?? 'info'
            ];
            unset($_SESSION['message'], $_SESSION['message_type']);
            return $message;
        }
        return null;
    }
}
