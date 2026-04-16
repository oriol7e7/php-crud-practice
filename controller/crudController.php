<?php
require_once __DIR__ . '/../dao/crudDao.php';
require_once __DIR__ . '/../model/Autor.php';
class crudController {
    public crudDao $dao;

    public function __construct(crudDao $dao) {
        $this->dao = $dao;
    }

    public function getAuthors() {
        $data = $this->dao->getAllAuthors();
        $authorsArr = [];
        foreach($data as $a) {
            $authorsArr[] = new Autor($a['id'], $a['nombre'], $a['nacionalidad']);
        }
        return $authorsArr;
    }

    public function addAuthor(Autor $author) {
        $nom = $author->nom;
        $nac = $author->nacionalidad;
        $res = $this->dao->insertAuthor($nom, $nac);
        return $res;
    }

    public function modifyAuthor(Autor $author) {
        $id = $author->id;
        $nom = $author->nom;
        $nac = $author->nacionalidad;
        $res = $this->dao->updateAuthor($id, $nom, $nac);
        return $res;
    }
    public function removeAuthor($id) {
        $res = $this->dao->deleteAuthor($id);
        return $res;
    }
    public function execAddUsers() {
        $this->dao->addUsers();
    }

    public function authUser($user, $pass) {
        $res = $this->dao->checkLogin($user, $pass);
        return $res;
    }
}