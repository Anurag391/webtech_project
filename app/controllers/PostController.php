<?php
 
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../../config/database.php';
 
class PostController {
 
    private $postModel;
 
    public function __construct() {
 
        $database = new Database();
 
        $db = $database->connect();
 
        $this->postModel = new Post($db);
    }
 
    public function index() {
 
        $posts =
        $this->postModel
        ->getApprovedPosts();
 
        require_once __DIR__ .
        '/../views/posts/index.php';
    }
 
    public function details() {
 
        if(!isset($_GET['id'])) {
 
            die("Post Not Found");
        }
 
        $postId = $_GET['id'];
 
        require_once __DIR__ .
        '/../models/Comment.php';
 
        $database = new Database();
 
        $db = $database->connect();
 
        $commentModel = new Comment($db);
 
        $post =
        $this->postModel
        ->getPostById($postId);
 
        $comments =
        $commentModel
        ->getCommentsByPost($postId);
 
        require_once __DIR__ .
        '/../views/posts/details.php';
    }
}