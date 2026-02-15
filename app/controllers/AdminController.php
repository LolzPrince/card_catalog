<?php
require_once '../app/core/Controller.php';
require_once '../app/core/Database.php';
require_once '../app/core/Security.php';


class AdminController extends Controller {

    public function __construct() {
        Security::checkAuth();
    }

    public function dashboard() {
        $authorModel = $this->model('Author');
        $bookModel = $this->model('Book');

        $data = [
            'authors' => $authorModel->getAll(),
            'books' => $bookModel->getAll(),
        ];

        $this->view('admin/dashboard', $data);
    }

    public function addAuthor() {
        Security::validateHttpMethod(['POST']);

        if (!Security::validateRequest()) {
            Security::setMessage('Ошибка безопасности', 'danger');
            $this->redirect('/admin/dashboard');
        }

        $name = trim($_POST['name'] ?? '');

        if (empty($name)) {
            Security::setMessage('Имя автора обязательно', 'danger');
            $this->redirect('/admin/dashboard');
        }

        $authorModel = $this->model('Author');
        
        if ($authorModel->create($name)) {
            Security::setMessage('Автор успешно добавлен', 'success');
        } else {
            Security::setMessage('Ошибка при добавлении автора', 'danger');
        }

        $this->redirect('/admin/dashboard');
    }

    public function updateAuthor() {
        Security::validateHttpMethod(['POST']);

        if (!Security::validateRequest()) {
            Security::setMessage('Ошибка безопасности', 'danger');
            $this->redirect('/admin/dashboard');
        }

        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');

        if ($id <= 0 || empty($name)) {
            Security::setMessage('Некорректные данные', 'danger');
            $this->redirect('/admin/dashboard');
        }

        $authorModel = $this->model('Author');
        
        if ($authorModel->update($id, $name)) {
            Security::setMessage('Автор успешно обновлен', 'success');
        } else {
            Security::setMessage('Ошибка при обновлении автора', 'danger');
        }

        $this->redirect('/admin/dashboard');
    }

    public function deleteAuthor() {
        Security::validateHttpMethod(['POST']);

        if (!Security::validateRequest()) {
            Security::setMessage('Ошибка безопасности', 'danger');
            $this->redirect('/admin/dashboard');
        }

        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0) {
            Security::setMessage('Некорректный ID', 'danger');
            $this->redirect('/admin/dashboard');
        }

        $authorModel = $this->model('Author');
        
        if ($authorModel->delete($id)) {
            Security::setMessage('Автор успешно удален', 'success');
        } else {
            Security::setMessage('Ошибка при удалении автора', 'danger');
        }

        $this->redirect('/admin/dashboard');
    }

    public function addBook() {
        Security::validateHttpMethod(['POST']);

        if (!Security::validateRequest()) {
            Security::setMessage('Ошибка безопасности', 'danger');
            $this->redirect('/admin/dashboard');
        }

        $title = trim($_POST['title'] ?? '');
        $author_id = (int)($_POST['author_id'] ?? 0);

        if (empty($title) || $author_id <= 0) {
            Security::setMessage('Все поля обязательны', 'danger');
            $this->redirect('/admin/dashboard');
        }

        $bookModel = $this->model('Book');
        
        if ($bookModel->create($title, $author_id)) {
            Security::setMessage('Книга успешно добавлена', 'success');
        } else {
            Security::setMessage('Ошибка при добавлении книги', 'danger');
        }

        $this->redirect('/admin/dashboard');
    }

    public function updateBook() {
        Security::validateHttpMethod(['POST']);

        if (!Security::validateRequest()) {
            Security::setMessage('Ошибка безопасности', 'danger');
            $this->redirect('/admin/dashboard');
        }

        $id = (int)($_POST['id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $author_id = (int)($_POST['author_id'] ?? 0);

        if ($id <= 0 || empty($title) || $author_id <= 0) {
            Security::setMessage('Некорректные данные', 'danger');
            $this->redirect('/admin/dashboard');
        }

        $bookModel = $this->model('Book');
        
        if ($bookModel->update($id, $title, $author_id)) {
            Security::setMessage('Книга успешно обновлена', 'success');
        } else {
            Security::setMessage('Ошибка при обновлении книги', 'danger');
        }

        $this->redirect('/admin/dashboard');
    }

    public function deleteBook() {
        Security::validateHttpMethod(['POST']);

        if (!Security::validateRequest()) {
            Security::setMessage('Ошибка безопасности', 'danger');
            $this->redirect('/admin/dashboard');
        }

        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0) {
            Security::setMessage('Некорректный ID', 'danger');
            $this->redirect('/admin/dashboard');
        }

        $bookModel = $this->model('Book');
        
        if ($bookModel->delete($id)) {
            Security::setMessage('Книга успешно удалена', 'success');
        } else {
            Security::setMessage('Ошибка при удалении книги', 'danger');
        }

        $this->redirect('/admin/dashboard');
    }
}
