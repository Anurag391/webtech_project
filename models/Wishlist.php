<?php
 
class Wishlist {
 
    private $conn;
 
    public function __construct($db) {
 
        $this->conn = $db;
    }
 
    public function add($userId, $postId) {
 
        $check = $this->conn->prepare(
            "SELECT * FROM wishlist
             WHERE user_id = ?
             AND post_id = ?"
        );
 
        $check->execute([
            $userId,
            $postId
        ]);
 
        if($check->rowCount() > 0) {
 
            return false;
        }
 
        $stmt = $this->conn->prepare(
            "INSERT INTO wishlist
            (user_id, post_id)
            VALUES (?, ?)"
        );
 
        return $stmt->execute([
            $userId,
            $postId
        ]);
    }
 
    public function getWishlist($userId) {
 
        $stmt = $this->conn->prepare(
            "SELECT posts.*
             FROM wishlist
             JOIN posts
             ON wishlist.post_id = posts.id
             WHERE wishlist.user_id = ?"
        );
 
        $stmt->execute([$userId]);
 
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
 
    public function remove($userId, $postId) {
 
        $stmt = $this->conn->prepare(
            "DELETE FROM wishlist
             WHERE user_id = ?
             AND post_id = ?"
        );
 
        return $stmt->execute([
            $userId,
            $postId
        ]);
    }
}
?>