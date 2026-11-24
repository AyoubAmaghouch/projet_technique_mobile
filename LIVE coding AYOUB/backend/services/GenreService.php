<?php
require_once __DIR__ .'/BaseService.php';
require_once __DIR__ .'/../dao/GenreDAO.php';

class GenreService extends BaseService
{
    private $genreDAO;
    public function __construct()
    {
        $this->genreDAO = new GenreDAO();
    }
public function getall()
{
return $this ->genreDAO->getall();
}
public function add (Genre $genre)
{
    return $this->genreDAO->add($genre);
}
}