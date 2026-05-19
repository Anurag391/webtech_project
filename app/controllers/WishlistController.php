<?php
 
require_once "config/database.php";
require_once "app/models/Wishlist.php";
 
class WishlistController {
 
    private $wishlistModel;
 
    public function __construct() {
 
        $database = new Database();
 
        $db = $database->connect();
 
        $this->wishlistModel =
        new Wishlist($db);
    }
 
    public function add() {
 
        if(!isset($_SESSION['user_id'])) {
 
            die("Login Required");
        }
 
        $userId = $_SESSION['user_id'];
 
        $postId = $_GET['id'];
 
        $this->wishlistModel->add(
            $userId,
            $postId
        );
 
        header(
        "Location: ?url=wishlist"
        );
    }
 
    public function view() {
 
        if(!isset($_SESSION['user_id'])) {
 
            die("Login Required");
        }
 
        $wishlist =
        $this->wishlistModel->getWishlist(
            $_SESSION['user_id']
        );
 
        require
        "app/views/wishlist/index.php";
    }
 
    public function remove() {
 
        $this->wishlistModel->remove(
            $_SESSION['user_id'],
            $_GET['id']
        );
 
        header(
        "Location: ?url=wishlist"
        );
    }
}
?>