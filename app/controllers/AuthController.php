<?php
 
require_once __DIR__ . '/../models/User.php';
 
class AuthController {
 
    public function register() {
 
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
 
            $name = trim($_POST['name']);
 
            $email = trim($_POST['email']);
 
            $password = trim($_POST['password']);
 
            $role = trim($_POST['role']);
 
            $userModel = new User();
 
            $userModel->createUser(
                $name,
                $email,
                $password,
                $role
            );
 
            header("Location: ?url=login");
 
            exit;
        }
 
        require_once __DIR__ .
        '/../views/auth/register.php';
    }
 
    public function login() {
 
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
 
            $email = trim($_POST['email']);
 
            $password = trim($_POST['password']);
 
            $userModel = new User();
 
            $user = $userModel->loginUser($email);
 
            if(
                $user &&
                password_verify(
                    $password,
                    $user['password_hash']
                )
            ) {
 
                $_SESSION['user_id'] = $user['id'];
 
                $_SESSION['name'] = $user['name'];
 
                $_SESSION['role'] = $user['role'];
 
                $_SESSION['is_verified'] =
                $user['is_verified'];
 
                header("Location: index.php");
 
                exit;
            }
 
            echo "Invalid Credentials";
        }
 
        require_once __DIR__ .
        '/../views/auth/login.php';
    }
 
    public function logout() {
 
        session_destroy();
 
        header("Location: index.php");
 
        exit;
    }
 
    public function profile() {
 
        if(!isset($_SESSION['user_id'])) {
 
            header("Location: ?url=login");
 
            exit;
        }
 
        $userModel = new User();
 
        $user = $userModel->getUserById(
            $_SESSION['user_id']
        );
 
        if($_SERVER['REQUEST_METHOD'] === 'POST') {
 
            $name = trim($_POST['name']);
 
            $email = trim($_POST['email']);
 
            $profilePicture =
            $user['profile_picture'];
 
            if(
                !empty(
                    $_FILES['profile_picture']['name']
                )
            ) {
 
                $allowedTypes = [
                    'image/jpeg',
                    'image/png'
                ];
 
                if(
                    !in_array(
                        $_FILES['profile_picture']['type'],
                        $allowedTypes
                    )
                ) {
 
                    die("Invalid File Type");
                }
 
                if(
                    $_FILES['profile_picture']['size']
> 2000000
                ) {
 
                    die("File Too Large");
                }
 
                $filename =
                time() .
                "_" .
                $_FILES['profile_picture']['name'];
 
                move_uploaded_file(
                    $_FILES['profile_picture']['tmp_name'],
                    "public/uploads/" . $filename
                );
 
                $profilePicture = $filename;
            }
 
            $userModel->updateProfile(
                $_SESSION['user_id'],
                $name,
                $email,
                $profilePicture
            );
 
            if(
                !empty($_POST['current_password']) &&
                !empty($_POST['new_password'])
            ) {
 
                if(
                    password_verify(
                        $_POST['current_password'],
                        $user['password_hash']
                    )
                ) {
 
                    $userModel->updatePassword(
                        $_SESSION['user_id'],
                        $_POST['new_password']
                    );
                }
            }
 
            $_SESSION['name'] = $name;
 
            header("Location: ?url=profile");
 
            exit;
        }
 
        require_once __DIR__ .
        '/../views/auth/profile.php';
    }
}