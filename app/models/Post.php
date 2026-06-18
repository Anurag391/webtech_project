<?php
 
require_once __DIR__ . "/../../config/database.php";
 
class Post {
 
    private $conn;
 
    public function __construct($db = null) {
 
        if($db) {
 
            $this->conn = $db;
 
        } else {
 
            $database = new Database();
 
            $this->conn = $database->connect();

        }

    }
 
    public function getApprovedPosts() {
 
        $query = "SELECT *

                  FROM posts

                  WHERE status = 'approved'

                  ORDER BY id DESC";
 
        $stmt = $this->conn->prepare($query);
 
        $stmt->execute();
 
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }
 
    public function getPendingRequests() {
 
        $query = "SELECT * FROM post_requests

                  WHERE status = 'pending'";
 
        $stmt = $this->conn->prepare($query);
 
        $stmt->execute();
 
        return $stmt;

    }
 
    public function getAllPosts() {
 
        $stmt = $this->conn->prepare(

            "SELECT * FROM posts"

        );
 
        $stmt->execute();
 
        return $stmt;

    }
 
    public function approveRequest($id) {
 
        $stmt = $this->conn->prepare(

            "SELECT * FROM post_requests

             WHERE id = :id"

        );
 
        $stmt->execute([

            ':id' => $id

        ]);
 
        $request = $stmt->fetch(PDO::FETCH_ASSOC);
 
        if(!$request) {
 
            return false;

        }
 
        $data = json_decode(

            $request['post_data'],

            true

        );
 
        $insert = $this->conn->prepare(

            "INSERT INTO posts

            (

                scout_id,

                title,

                short_history,

                country,

                genre,

                cost_level,

                travel_medium_info,

                status

            )

            VALUES

            (

                :scout,

                :title,

                :history,

                :country,

                :genre,

                :cost,

                :travel,

                'approved'

            )"

        );
 
        $insert->execute([

            ':scout' => $request['scout_id'],

            ':title' => $data['title'],

            ':history' => $data['short_history'],

            ':country' => $data['country'],

            ':genre' => $data['genre'],

            ':cost' => $data['cost_level'],

            ':travel' => $data['travel_medium_info']

        ]);
 
        $delete = $this->conn->prepare(

            "DELETE FROM post_requests

             WHERE id = :id"

        );
 
        return $delete->execute([

            ':id' => $id

        ]);

    }
 
    public function rejectRequest($id)
{
    $stmt = $this->conn->prepare(
        "UPDATE post_requests
         SET status='rejected'
         WHERE id=?"
    );
 
    return $stmt->execute([$id]);
}
public function getRejectedRequests()

{

    $stmt = $this->conn->prepare(

        "SELECT *

         FROM post_requests

         WHERE status='rejected'

         ORDER BY id DESC"

    );
 
    $stmt->execute();
 
    return $stmt;

}
 
    public function deletePostCascade($id) {
 
        $this->conn->prepare(

            "DELETE FROM comments

             WHERE post_id = :id"

        )->execute([

            ':id' => $id

        ]);
 
        $this->conn->prepare(

            "DELETE FROM wishlist

             WHERE post_id = :id"

        )->execute([

            ':id' => $id

        ]);
 
        $stmt = $this->conn->prepare(

            "DELETE FROM posts

             WHERE id = :id"

        );
 
        return $stmt->execute([

            ':id' => $id

        ]);

    }
 
    public function countPending() {
 
        $stmt = $this->conn->prepare(

            "SELECT COUNT(*) as total

             FROM post_requests

             WHERE status = 'pending'"

        );
 
        $stmt->execute();
 
        return $stmt->fetch(PDO::FETCH_ASSOC);

    }
    public function searchPosts($query) {
 
    $sql = "SELECT * FROM posts
            WHERE status='approved'
            AND
            (
                title LIKE :query
                OR country LIKE :query
            )";
 
    $stmt = $this->conn->prepare($sql);
 
    $stmt->execute([
        ':query' => "%$query%"
    ]);
 
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
 
public function filterPosts(
    $country,
    $genre,
    $cost
) {
 
    $sql = "SELECT * FROM posts
            WHERE status='approved'";
 
    $params = [];
 
    if(!empty($country)) {
 
        $sql .= " AND country = :country";
 
        $params[':country'] = $country;
    }
 
    if(!empty($genre)) {
 
        $sql .= " AND genre = :genre";
 
        $params[':genre'] = $genre;
    }
 
    if(!empty($cost)) {
 
        $sql .= " AND cost_level = :cost";
 
        $params[':cost'] = $cost;
    }
 
    $stmt = $this->conn->prepare($sql);
 
    $stmt->execute($params);
 
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
 
public function getPostById($id) {
 
    $query = "SELECT * FROM posts
              WHERE id = :id";
 
    $stmt = $this->conn->prepare($query);
 
    $stmt->execute([
        ':id' => $id
    ]);
 
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
public function getScoutRequests($scoutId)

{

    $stmt = $this->conn->prepare(

        "SELECT *

         FROM post_requests

         WHERE scout_id = ?

         ORDER BY id DESC"

    );
 
    $stmt->execute([$scoutId]);
 
    return $stmt->fetchAll(PDO::FETCH_ASSOC);

}
 
public function deleteRequest(

    $id,

    $scoutId

) {
 
    $stmt = $this->conn->prepare(

        "DELETE FROM post_requests

         WHERE id = ?

         AND scout_id = ?"

    );
 
    return $stmt->execute([

        $id,

        $scoutId

    ]);

}
 public function createRequest(
    $scoutId,
    $postData
) {
 
    $stmt = $this->conn->prepare(
        "INSERT INTO post_requests
        (
            scout_id,
            post_data,
            status
        )
        VALUES
        (
            ?,
            ?,
            'pending'
        )"
    );
 
    return $stmt->execute([
        $scoutId,
        $postData
    ]);
}
public function countPosts()
{
    $stmt = $this->conn->prepare(
        "SELECT COUNT(*) as total
         FROM posts"
    );
 
    $stmt->execute();
 
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
public function getPostCount()

{

    $stmt = $this->conn->prepare(

        "SELECT COUNT(*) as total

         FROM posts"

    );
 
    $stmt->execute();
 
    return $stmt->fetch(PDO::FETCH_ASSOC);

}
 

}
 