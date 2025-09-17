<?php

require_once "database.php";

class Book {
    public $id = "";
    public $title = "";
    public $author = "";
    public $genre = "";
    public $pubyear = "";

    protected $db;

    public function __construct() {
        $this->db = new Database();
    }

    // addd new book
    public function addBook() {
        $sql = "INSERT INTO book (title, author, genre, pubyear) 
                VALUES (:title, :author, :genre, :pubyear)";
        $query = $this->db->connect()->prepare($sql);
        $query->bindParam(":title", $this->title);
        $query->bindParam(":author", $this->author);
        $query->bindParam(":genre", $this->genre);
        $query->bindParam(":pubyear", $this->pubyear);

        return $query->execute();
    }

    // view all books
    public function viewBook() {
        $sql = "SELECT * FROM book ORDER BY title ASC";
        $query = $this->db->connect()->prepare($sql);

        if ($query->execute()) {
            return $query->fetchAll();
        } else {
            return null;
        }
    }

    // check if a book already exists (to prevent duplicates)
    public function bookExists($title, $author, $genre, $pubyear) {
        $sql = "SELECT COUNT(*) FROM book 
                WHERE LOWER(title) = LOWER(:title) 
                  AND LOWER(author) = LOWER(:author) 
                  AND LOWER(genre) = LOWER(:genre) 
                  AND pubyear = :pubyear";
        $query = $this->db->connect()->prepare($sql);
        $query->bindParam(":title", $title);
        $query->bindParam(":author", $author);
        $query->bindParam(":genre", $genre);
        $query->bindParam(":pubyear", $pubyear);

        $query->execute();
        return $query->fetchColumn() > 0; // true if duplicate found
    }
}
