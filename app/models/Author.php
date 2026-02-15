<?php

class Author {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Получить всех авторов
     * @return array
     */
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM authors ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    /**
     * Получить автора по ID
     * @param int $id
     * @return array|false
     */
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM authors WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Создать автора
     * @param string $name
     * @return bool
     */
    public function create($name) {
        $stmt = $this->db->prepare("INSERT INTO authors (name) VALUES (?)");
        return $stmt->execute([$name]);
    }

    /**
     * Обновить автора
     * @param int $id
     * @param string $name
     * @return bool
     */
    public function update($id, $name) {
        $stmt = $this->db->prepare("UPDATE authors SET name = ? WHERE id = ?");
        return $stmt->execute([$name, $id]);
    }

    /**
     * Удалить автора
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM authors WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Проверить существование автора
     * @param int $id
     * @return bool
     */
    public function exists($id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM authors WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetchColumn() > 0;
    }
}
