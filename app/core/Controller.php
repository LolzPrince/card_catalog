<?php

class Controller {
    
    /**
     * Загрузка модели
     * @param string $model
     * @return object
     */
    protected function model($model) {
        require_once '../app/models/' . $model . '.php';
        return new $model();
    }

    /**
     * Загрузка представления
     * @param string $view
     * @param array $data
     */
    protected function view($view, $data = []) {
        extract($data);
        
        // Генерируем CSRF токен для всех представлений
        $csrf_token = Security::generateCsrfToken();
        
        require_once '../app/views/' . $view . '.php';
    }

    /**
     * Редирект
     * @param string $url
     */
    protected function redirect($url) {
        header('Location: ' . $url);
        exit;
    }

    /**
     * JSON ответ
     * @param mixed $data
     * @param int $statusCode
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
