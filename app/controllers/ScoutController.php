<?php
 
require_once "config/database.php";
 
require_once "app/models/Post.php";
 
class ScoutController

{

    private $postModel;
 
    public function __construct()

    {

        $database = new Database();
 
        $db = $database->connect();
 
        $this->postModel =

        new Post($db);

    }
 
    public function create()

    {

        if(

            !isset($_SESSION['user_id']) ||

            $_SESSION['role'] != 'scout'

        ) {
 
            header("Location: index.php");
 
            exit();

        }
 
        if($_SERVER['REQUEST_METHOD']=='POST') {
 
            $title =

            trim($_POST['title']);
 
            $history =

            trim($_POST['short_history']);
 
            $country =

            trim($_POST['country']);
 
            $genre =

            trim($_POST['genre']);
 
            $cost =

            trim($_POST['cost_level']);
 
            $travel =

            trim($_POST['travel_medium_info']);
 
            if(

                empty($title) ||

                empty($history)

            ) {
 
                die("All fields required");

            }
 
            $postData = [
 
                'title'=>$title,
 
                'short_history'=>$history,
 
                'country'=>$country,
 
                'genre'=>$genre,
 
                'cost_level'=>$cost,
 
                'travel_medium_info'=>$travel

            ];
 
            $this->postModel->createRequest(

                $_SESSION['user_id'],

                json_encode($postData)

            );
 
            header(

            "Location: ?url=my-requests"

            );
 
            exit();

        }
 
        require

        "app/views/scout/create.php";

    }
 
    public function myRequests()

    {

        if(

            !isset($_SESSION['user_id']) ||

            $_SESSION['role'] != 'scout'

        ) {
 
            header("Location: index.php");
 
            exit();

        }
 
        $requests =

        $this->postModel->getScoutRequests(

            $_SESSION['user_id']

        );
 
        require

        "app/views/scout/my_requests.php";

    }
 
    public function delete()

    {

        if(

            !isset($_SESSION['user_id']) ||

            $_SESSION['role'] != 'scout'

        ) {
 
            header("Location: index.php");
 
            exit();

        }
 
        if(!isset($_GET['id'])) {
 
            die("Invalid Request");

        }
 
        $this->postModel->deleteRequest(

            $_GET['id'],

            $_SESSION['user_id']

        );
 
        header(

        "Location: ?url=my-requests"

        );

    }
 
    public function approvedPosts()

    {

        if(

            !isset($_SESSION['user_id']) ||

            $_SESSION['role'] != 'scout'

        ) {
 
            header("Location: index.php");
 
            exit();

        }
 
        $posts =

        $this->postModel->getApprovedPosts();
 
        require

        "app/views/scout/approved_posts.php";

    }
 
    public function requestChanges()

    {

        echo "Request Changes Feature";

    }
 
    public function edit()

    {

        echo "Edit Feature";

    }

}

?>
 