<?php
 
class Comment {
 
    private $conn;
 
    public function __construct($db) {
 
        $this->conn = $db;
    }
   
 
    public function getAllComments() {
 
        $query = "SELECT comments.*,
                  users.name,
                  posts.title
                  FROM comments
                  JOIN users
                  ON comments.user_id = users.id
                  JOIN posts
                  ON comments.post_id = posts.id";
 
        $stmt = $this->conn->prepare($query);
 
        $stmt->execute();
 
        return $stmt;
    }
 
    public function deleteComment($id) {
 
        $stmt = $this->conn->prepare(
            "DELETE FROM comments
             WHERE id = :id"
        );
 
        return $stmt->execute([
            ':id' => $id
        ]);
    }
 
    public function countComments() {
 
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) as total
             FROM comments"
        );
 
        $stmt->execute();
 
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function addComment(
    $userId,
    $postId,
    $content
) {
 
    $query = "INSERT INTO comments
    (
        user_id,
        post_id,
        content
    )
    VALUES
    (
        :user_id,
        :post_id,
        :content
    )";
 
    $stmt = $this->conn->prepare($query);
 
    return $stmt->execute([
        ':user_id' => $userId,
        ':post_id' => $postId,
        ':content' => $content
    ]);
}
 
public function getCommentsByPost($postId) {
 
    $query = "SELECT comments.*,
              users.name
              FROM comments
              JOIN users
              ON comments.user_id = users.id
              WHERE post_id = :post_id
              ORDER BY comments.id DESC";
 
    $stmt = $this->conn->prepare($query);
 
    $stmt->execute([
        ':post_id' => $postId
    ]);
 
    return $stmt;
}
 
public function deleteOwnComment(
    $commentId,
    $userId
) {
 
    $query = "DELETE FROM comments
              WHERE id = :id
              AND user_id = :user_id";
 
    $stmt = $this->conn->prepare($query);
 
    return $stmt->execute([
        ':id' => $commentId,
        ':user_id' => $userId
    ]);
}
}