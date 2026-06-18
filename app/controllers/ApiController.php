<?php
 
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../../config/database.php';
 
class ApiController {
 
    private $postModel;
 
    public function __construct() {
 
        $database = new Database();
 
        $db = $database->connect();
 
        $this->postModel = new Post($db);
    }
 
    public function search() {
 
        header('Content-Type: application/json');
 
        $query = trim($_GET['q'] ?? '');
 
        $posts = $this->postModel->searchPosts($query);
 
        echo json_encode($posts);
    }
 
    public function filter() {
 
        header('Content-Type: application/json');
 
        $country = trim($_GET['country'] ?? '');
 
        $genre = trim($_GET['genre'] ?? '');
 
        $cost = trim($_GET['cost'] ?? '');
 
        $posts = $this->postModel->filterPosts(
            $country,
            $genre,
            $cost
        );
 
        echo json_encode($posts);
    }
}