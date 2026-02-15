<?php
require_once '../app/core/Controller.php';
require_once '../app/core/Database.php';
require_once '../app/core/Security.php';

class HomeController extends Controller {

    public function index() {
        $this->view('public/index');
    }

    public function search() {
        Security::validateHttpMethod(['POST']);

        if (!isset($_POST['query']) || strlen($_POST['query']) < 2) {
            $this->json(['success' => false, 'message' => 'Запрос должен содержать минимум 2 символа']);
        }

        $query = trim($_POST['query']);
        
        $bookModel = $this->model('Book');
        $books = $bookModel->search($query);

        foreach ($books as $book) {
            $bookModel->incrementReadersCount($book['id']);
        }

        $books = $bookModel->search($query);

        $this->json([
            'success' => true,
            'books' => $books,
            'count' => count($books)
        ]);
    }
}
