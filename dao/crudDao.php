<?php

class crudDao {
    public SQLite3 $dbConnection;

    public function __construct(SQLITE3 $dbConnection) {
        $this->dbConnection = $dbConnection;
    }

    public function getAllAuthors() {
        $stmt = $this->dbConnection->prepare("SELECT * FROM autor");
        $res = $stmt->execute();
        $arr = [];
        while($fila = $res->fetchArray(SQLITE3_ASSOC)) {
            $arr[] = $fila;
        }
        return $arr;
    }

    public function insertAuthor($nom, $nacionalidad) {
        $stmt = $this->dbConnection->prepare("INSERT OR IGNORE INTO autor (nombre, nacionalidad) VALUES (:name, :nac)");
        $stmt->bindValue(':name', $nom, SQLITE3_TEXT);
        $stmt->bindValue(':nac', $nacionalidad, SQLITE3_TEXT);
        $stmt->execute();
        return $this->dbConnection->changes() > 0;
    }

    public function updateAuthor($id, $nom, $nacionalidad) {
        $stmt = $this->dbConnection->prepare("UPDATE autor SET nombre = :nom, nacionalidad = :nac WHERE id = :id");
        $stmt->bindValue(':id', $id, SQLITE3_INTEGER);
        $stmt->bindValue(':nom', $nom, SQLITE3_TEXT);
        $stmt->bindValue(':nac', $nacionalidad, SQLITE3_TEXT);
        $stmt->execute();
        return $this->dbConnection->changes() > 0;
    }

    public function deleteAuthor($id) {
        $stmt = $this->dbConnection->prepare("DELETE FROM autor WHERE id = :id");
        $stmt->bindValue(':id', $id, SQLITE3_TEXT);
        $stmt->execute();
        return $this->dbConnection->changes() > 0;
    }

    public function addUsers() {
        $stmt = $this->dbConnection->prepare("CREATE TABLE IF NOT EXISTS users(id integer primary key autoincrement, user varchar(40), password varchar(40))");
        $stmt->execute();
        $stmt = $this->dbConnection->prepare("insert into users (user, password) values ('admin', 'admin')");
        $stmt->execute();
    }

    public function checkLogin($user, $pass) {
        $stmt = $this->dbConnection->prepare("SELECT * FROM users WHERE user = :user AND password = :pass");
        $stmt->bindValue(':user', $user, SQLITE3_TEXT);
        $stmt->bindValue(':pass', $pass, SQLITE3_TEXT);
        $res = $stmt->execute();
        if($res->fetchArray(SQLITE3_ASSOC) == false) {
            return false;
        } else {
            return true;
        }
    }
}