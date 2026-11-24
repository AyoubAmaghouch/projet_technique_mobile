<?php
require_once __DIR__ . '/../classes/Genre.php';
class GenreDAO
{
    private $path;
        public function __construct()
        {
            $this -> path = __DIR__ .'/../data/genres.json';
        }
        public function getall()
        {
            $data = file_get_contents($this->path);
            return json_decode($data , true);
        }
        public function add (Genre $genre)
        {
            $data = $this ->getall();
            $id=1;
            if (!empty($data)){
                $ids= array_column($data,'id');
                $id = max($ids) +1;

            }
            $data[]=[
                'id'=>$id,
                'genre'=>$genre->getNom(),
                'description'=>$genre->getDescription(),


            ];
            $json = json_encode($data , JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            if($json ===false){
                return false;
            }
            return file_put_contents($this->path,$json)!== false;


        }





















}
