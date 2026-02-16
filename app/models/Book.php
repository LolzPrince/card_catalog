<?php

class Book {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Получить все книги с информацией об авторах
     * @return array
     */
    public function getAll() {
        $sql = "SELECT books.*, authors.name as author_name 
                FROM books 
                INNER JOIN authors ON books.author_id = authors.id 
                ORDER BY books.title ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    /**
     * Получить книгу по ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $sql = "SELECT books.*, authors.name as author_name 
                FROM books 
                INNER JOIN authors ON books.author_id = authors.id 
                WHERE books.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Поиск книг по названию или автору
     * @param string $query
     * @return array
     */
    public function search($query) {
        $sql = "SELECT books.*, authors.name as author_name 
                FROM books 
                INNER JOIN authors ON books.author_id = authors.id 
                WHERE books.title LIKE ? OR authors.name LIKE ? 
                ORDER BY books.readers_count DESC";
        $stmt = $this->db->prepare($sql);
        $searchTerm = '%' . $query . '%';
        $stmt->execute([$searchTerm, $searchTerm]);
        return $stmt->fetchAll();
    }

    /**
     * Создать книгу
     * @param string $title
     * @param int $author_id
     * @return bool
     */
    public function create($title, $author_id) {
        $stmt = $this->db->prepare("INSERT INTO books (title, author_id) VALUES (?, ?)");
        return $stmt->execute([$title, $author_id]);
    }

    /**
     * Обновить книгу
     * @param int $id
     * @param string $title
     * @param int $author_id
     * @return bool
     */
    public function update($id, $title, $author_id) {
        $stmt = $this->db->prepare("UPDATE books SET title = ?, author_id = ? WHERE id = ?");
        return $stmt->execute([$title, $author_id, $id]);
    }

    /**
     * Удалить книгу
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM books WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Получить количество книг
     * @return int
     */
    public function count() {
        $stmt = $this->db->query("SELECT COUNT(*) FROM books");
        return $stmt->fetchColumn();
    }

    /**
     * Увеличить счетчик читателей для книги
     * @param int $id
     * @return bool
     */
    public function incrementReadersCount($id) {
        $stmt = $this->db->prepare("UPDATE books SET readers_count = readers_count + 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
