<?php
 
require_once __DIR__ . "/../../config/database.php";
 
class User {
 
    private $conn;
 
    public function __construct($db = null) {
 
        if($db) {
 
            $this->conn = $db;
 
        } else {
 
            $database = new Database();
 
            $this->conn = $database->connect();

        }

    }
 
    public function createUser(

        $name,

        $email,

        $password,

        $role

    ) {
 
        $hashedPassword = password_hash(

            $password,

            PASSWORD_DEFAULT

        );
 
        $query = "INSERT INTO users

        (

            name,

            email,

            password_hash,

            role,

            is_verified

        )

        VALUES

        (

            :name,

            :email,

            :password,

            :role,

            0

        )";
 
        $stmt = $this->conn->prepare($query);
 
        $stmt->bindValue(':name', $name);
 
        $stmt->bindValue(':email', $email);
 
        $stmt->bindValue(':password', $hashedPassword);
 
        $stmt->bindValue(':role', $role);
 
        return $stmt->execute();

    }
 
    public function loginUser($email) {
 
        $query = "SELECT * FROM users

                  WHERE email = :email

                  LIMIT 1";
 
        $stmt = $this->conn->prepare($query);
 
        $stmt->bindValue(':email', $email);
 
        $stmt->execute();
 
        return $stmt->fetch(PDO::FETCH_ASSOC);

    }
 
    public function getUserById($id) {
 
        $query = "SELECT * FROM users

                  WHERE id = :id";
 
        $stmt = $this->conn->prepare($query);
 
        $stmt->bindValue(':id', $id);
 
        $stmt->execute();
 
        return $stmt->fetch(PDO::FETCH_ASSOC);

    }
 
    public function updateProfile(

        $id,

        $name,

        $email,

        $profilePicture

    ) {
 
        $query = "UPDATE users

                  SET

                  name = :name,

                  email = :email,

                  profile_picture = :profile_picture

                  WHERE id = :id";
 
        $stmt = $this->conn->prepare($query);
 
        $stmt->bindValue(':name', $name);
 
        $stmt->bindValue(':email', $email);
 
        $stmt->bindValue(':profile_picture', $profilePicture);
 
        $stmt->bindValue(':id', $id);
 
        return $stmt->execute();

    }
 
    public function updatePassword(

        $id,

        $newPassword

    ) {
 
        $hashedPassword = password_hash(

            $newPassword,

            PASSWORD_DEFAULT

        );
 
        $query = "UPDATE users

                  SET password_hash = :password

                  WHERE id = :id";
 
        $stmt = $this->conn->prepare($query);
 
        $stmt->bindValue(':password', $hashedPassword);
 
        $stmt->bindValue(':id', $id);
 
        return $stmt->execute();

    }
 
    public function getAllUsers() {
 
        $query = "SELECT * FROM users

                  WHERE role != 'admin'

                  ORDER BY id DESC";
 
        $stmt = $this->conn->prepare($query);
 
        $stmt->execute();
 
        return $stmt;

    }
 
    public function addAdminUser(

        $name,

        $email,

        $password,

        $role,

        $verified

    ) {
 
        $check = $this->conn->prepare(

            "SELECT id FROM users

             WHERE email = :email"

        );
 
        $check->execute([

            ':email' => $email

        ]);
 
        if($check->rowCount() > 0) {
 
            return "exists";

        }
 
        $hash = password_hash(

            $password,

            PASSWORD_DEFAULT

        );
 
        $query = "INSERT INTO users

        (

            name,

            email,

            password_hash,

            role,

            is_verified

        )

        VALUES

        (

            :name,

            :email,

            :password,

            :role,

            :verified

        )";
 
        $stmt = $this->conn->prepare($query);
 
        $stmt->execute([

            ':name' => $name,

            ':email' => $email,

            ':password' => $hash,

            ':role' => $role,

            ':verified' => $verified

        ]);
 
        return true;

    }
 
    public function toggleVerification(

        $id,

        $status

    ) {
 
        $query = "UPDATE users

                  SET is_verified = :status

                  WHERE id = :id";
 
        $stmt = $this->conn->prepare($query);
 
        return $stmt->execute([

            ':status' => $status,

            ':id' => $id

        ]);

    }
 
    public function deleteUserCascade($id) {
 
        $this->conn->prepare(

            "DELETE FROM comments

             WHERE user_id = :id"

        )->execute([

            ':id' => $id

        ]);
 
        $this->conn->prepare(

            "DELETE FROM wishlist

             WHERE user_id = :id"

        )->execute([

            ':id' => $id

        ]);
 
        $this->conn->prepare(

            "DELETE FROM post_requests

             WHERE scout_id = :id"

        )->execute([

            ':id' => $id

        ]);
 
        $this->conn->prepare(

            "DELETE FROM posts

             WHERE scout_id = :id"

        )->execute([

            ':id' => $id

        ]);
 
        $stmt = $this->conn->prepare(

            "DELETE FROM users

             WHERE id = :id"

        );
 
        return $stmt->execute([

            ':id' => $id

        ]);

    }
    public function countUsers()
{
    $stmt = $this->conn->prepare(
        "SELECT role,
        COUNT(*) as total
        FROM users
        GROUP BY role"
    );
 
    $stmt->execute();
 
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
public function getUserCountsByRole()
{
    $stmt = $this->conn->prepare(
        "SELECT role,
         COUNT(*) as total
         FROM users
         GROUP BY role"
    );
 
    $stmt->execute();
 
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}
 