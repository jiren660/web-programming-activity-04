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


    public function viewBook($keyword = "", $genre = "") {
    $sql = "SELECT * FROM book WHERE 1";

    // if the user typed something in the search bar, filter by title
    if (!empty($keyword)) {
        $sql .= " AND title LIKE CONCAT('%', :search, '%')";
    }

    // if the user picked a genre from the dropdown, filter by that too
    if (!empty($genre)) {
        $sql .= " AND genre = :genre";
    }

    // always show results ordered alphabetically by title
    $sql .= " ORDER BY title ASC";

    $query = $this->db->connect()->prepare($sql);

    // put the search word into the query (only if used)
    if (!empty($keyword)) {
        $query->bindParam(":search", $keyword);
    }

    // put the genre into the query (only if used)
    if (!empty($genre)) {
        $query->bindParam(":genre", $genre);
    }

    // run the query, then give back the resultd
    if ($query->execute()) {
        return $query->fetchAll();
    } else {
        return null; // if something goes wrong, return nothing
    }
}


    // check if a book already exists (to prevent duplicates)

public function isBookExist($title) {
    $sql = "SELECT count(*) as total FROM book WHERE title = :title";
    $query = $this->db->connect()->prepare($sql); // 

    $query->bindParam(":title", $title);

    $record = null;
    if ($query->execute()) {
        $record = $query->fetch();
    }

    if ($record && $record["total"] > 0) {
        return true;
    } else {
        return false;
    }
}

}
