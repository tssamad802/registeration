<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    require_once 'dbh.inc.php';
	require_once 'config.session.inc.php';
	require_once 'model.php';
	require_once 'control.php';

	$db = new database();
	$conn = $db->connection();
	$controller = new controller($conn);

    try {
        $errors = [];

        if ($controller->is_empty_inputs($email, $password)) {
           $errors[] = "Please fill in all fields";
        }

        if ($errors) {
            $_SESSION['login_errors'] = $errors;
            header('Location: ../login.php');
            exit;
        }

        if ($controller->login($email, $password)) {
            $user = $controller->login($email, $password);
            // echo "<pre>";
            // print_r($user);
            // echo "</pre>";
            // exit;
            $_SESSION['user_id'] = $user['id']; 
            $_SESSION['user_name'] = $user['name'];
            header('Location: ../home.php');
            exit;
        } else {
            $_SESSION['wrong_login'] = "Something Went Wrong";
            header('Location: ../login.php');
            exit;
        }
    } catch (PDOException $e) {
        die("Query Failed : " . $e->getMessage());
    }
} else {
    header('Location: ../login.php');
    exit;
}
?>