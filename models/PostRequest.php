<?php
 
require_once __DIR__ . "/../../config/database.php";
 
class PostRequest {
 
    private $conn;
 
    public function __construct() {
 
        $database = new Database();
 
        $this->conn = $database->connect();
    }
 
    public function createRequest(
        $scoutId,
        $postData,
        $originalPostId = null
    ) {
 
        $query = "INSERT INTO post_requests
                  (
                    scout_id,
                    post_data,
                    original_post_id,
                    status
                  )
                  VALUES
                  (
                    :scout_id,
                    :post_data,
                    :original_post_id,
                    'pending'
                  )";
 
        $stmt = $this->conn->prepare($query);
 
        $stmt->bindValue(':scout_id', $scoutId);
 
        $stmt->bindValue(':post_data', $postData);
 
        $stmt->bindValue(':original_post_id', $originalPostId);
 
        return $stmt->execute();
    }
 
    public function getScoutRequests($scoutId) {
 
        $query = "SELECT * FROM post_requests
                  WHERE scout_id = :scout_id
                  ORDER BY requested_at DESC";
 
        $stmt = $this->conn->prepare($query);
 
        $stmt->bindValue(':scout_id', $scoutId);
 
        $stmt->execute();
 
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
 
    public function getRequestById($id) {
 
        $query = "SELECT * FROM post_requests
                  WHERE id = :id";
 
        $stmt = $this->conn->prepare($query);
 
        $stmt->bindValue(':id', $id);
 
        $stmt->execute();
 
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
 
    public function updateRequest(
        $id,
        $postData
    ) {
 
        $query = "UPDATE post_requests
                  SET post_data = :post_data
                  WHERE id = :id";
 
        $stmt = $this->conn->prepare($query);
 
        $stmt->bindValue(':post_data', $postData);
 
        $stmt->bindValue(':id', $id);
 
        return $stmt->execute();
    }
 
    public function deleteRequest($id) {
 
        $query = "DELETE FROM post_requests
                  WHERE id = :id";
 
        $stmt = $this->conn->prepare($query);
 
        $stmt->bindValue(':id', $id);
 
        return $stmt->execute();
    }
}