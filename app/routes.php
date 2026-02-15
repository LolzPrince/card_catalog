<?php
$routes = [
    // Публичные маршруты
    '' => [
        'controller' => 'HomeController',
        'method' => 'index'
    ],
    'search' => [
        'controller' => 'HomeController',
        'method' => 'search'
    ],

    // Авторизация
    'auth/login' => [
        'controller' => 'AuthController',
        'method' => 'login'
    ],
    'auth/authenticate' => [
        'controller' => 'AuthController',
        'method' => 'authenticate'
    ],
    'auth/logout' => [
        'controller' => 'AuthController',
        'method' => 'logout'
    ],

    // Админ панель
    'admin/dashboard' => [
        'controller' => 'AdminController',
        'method' => 'dashboard'
    ],
    
    // Управление авторами
    'admin/author/add' => [
        'controller' => 'AdminController',
        'method' => 'addAuthor'
    ],
    'admin/author/update' => [
        'controller' => 'AdminController',
        'method' => 'updateAuthor'
    ],
    'admin/author/delete' => [
        'controller' => 'AdminController',
        'method' => 'deleteAuthor'
    ],

    // Управление книгами
    'admin/book/add' => [
        'controller' => 'AdminController',
        'method' => 'addBook'
    ],
    'admin/book/update' => [
        'controller' => 'AdminController',
        'method' => 'updateBook'
    ],
    'admin/book/delete' => [
        'controller' => 'AdminController',
        'method' => 'deleteBook'
    ],
];
