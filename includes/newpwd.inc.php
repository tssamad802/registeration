<?php
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    require_once 'dbh.inc.php';
	require_once 'config.session.inc.php';
	require_once 'model.php';
	require_once 'control.php';

	$db = new database();
	$conn = $db->connection();
	$controller = new controller($conn);

    try {
        $errors = [];
        if ($controller->is_empty_inputs_new_pwd($new_password, $confirm_password)) {
            $errors[] = 'Please fill in all fields';
        }

        if ($controller->is_invalid_password($new_password)) {
            $errors[] = 'Password must be at least 10 characters';
        }

        if ($controller->confirm_pwd($new_password, $confirm_password)) {
            $errors[] = 'Confirm Password does not match';
        }

        if ($errors) {
            $_SESSION['new_pwd_errors'] = $errors;
            header('Location: ../newPwd.php?errors');
            exit;
        }
        $forget_id = $_SESSION['forget_id'];
        
        $result = $controller->update_password($forget_id, $confirm_password);

        if ($result) {
            header('Location: ../login.php');
            exit;
        }
    } catch (PDOException $e) {
        die("Query Failed : " . $e->getMessage());
    }
} else {
    header('Location: ../newPwd.php');
    exit;
}
?>