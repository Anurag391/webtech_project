<?php
 
require_once __DIR__ . '/../models/Comment.php';
require_once __DIR__ . '/../../config/database.php';
 
class CommentController {
 
    private $commentModel;
 
    public function __construct() {
 
        $database = new Database();
 
        $db = $database->connect();
 
        $this->commentModel = new Comment($db);
    }
 
    public function add() {
 
        header('Content-Type: application/json');
 
        if(!isset($_SESSION['user_id'])) {
 
            echo json_encode([
                'success' => false,
                'message' => 'Login Required'
            ]);
 
            exit;
        }
 
        if(
            $_SESSION['role'] != 'user' ||
            $_SESSION['is_verified'] != 1
        ) {
 
            echo json_encode([
                'success' => false,
                'message' => 'Only Verified Users Can Comment'
            ]);
 
            exit;
        }
 
        $postId = trim($_POST['post_id']);
 
        $content = trim($_POST['content']);
 
        if(empty($content)) {
 
            echo json_encode([
                'success' => false,
                'message' => 'Comment Required'
            ]);
 
            exit;
        }
 
        if(strlen($content) > 500) {
 
            echo json_encode([
                'success' => false,
                'message' => 'Comment Too Long'
            ]);
 
            exit;
        }
 
        $content = htmlspecialchars($content);
 
        $this->commentModel->addComment(
            $_SESSION['user_id'],
            $postId,
            $content
        );
 
        echo json_encode([
            'success' => true,
            'message' => 'Comment Added'
        ]);
    }
 
    public function delete() {
 
        header('Content-Type: application/json');
 
        if(!isset($_SESSION['user_id'])) {
 
            echo json_encode([
                'success' => false
            ]);
 
            exit;
        }
 
        $commentId = $_POST['comment_id'];
 
        $this->commentModel->deleteOwnComment(
            $commentId,
            $_SESSION['user_id']
        );
 
        echo json_encode([
            'success' => true
        ]);
    }
}