<!-- <?php

//Report all the errors instead of blank page
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// //Initializing the variables
// $name = $email = $password = $confirm_password = "";
// $errors=[];
// $successMessage="";

// //JSON File to store users
// $jsonFile = "users.json";

// //Check if the form is sumbmitted
// if ($_SERVER['REQUEST_METHOD']=='POST'){

// 	//1. Collect and check user input
// 	$name = trim($_POST['name']);
// 	$email = trim($_POST['email']);
// 	$password = $_POST['password'];
// 	$confirm_password = $_POST['confirm_password'];


// 	//2. Validate name
// 	if (empty($name)) {
// 		$errors['name'] = "Name is required.";
// 	}

// 	//3. Validate email
// 	if (empty($email)){
// 		$errors['email'] = "Email is required";
// 	} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
// 		$errors['email'] = "Invalid email format.";
// 	}

// 	//4. Validate password
// 	if (empty($password)){
// 		$errors['password'] = "Password is required.";
// 	} elseif (strlen($password)<6){
// 		$errors['password'] = "Password must conatian atleast 6 characters.";
// 	} elseif (!preg_match('/[@#$*]/', $password)) {
// 		$errors['password'] = "Password must include at least one special character.";
// 	}

// 	//5. Check confirm password
// 	if ($password !== $confirm_password){
// 		$errors['confirm_password'] = "Passwords do not match.";
// 	}

// 	//6. If no error, save users 
// 	if (empty($errors)){
// 		//Creat file if not exists
// 		if(!file_exists($jsonFile)){
// 			file_put_contents($jsonFile, json_encode([]));
// 		}

// 		//Read existing users
// 		$users = json_decode(file_get_contents($jsonFile), true);
// 		if(!is_array($users)) {
// 			$users = [];
// 		}

// 		//Check for duplicate email
// 		foreach ($users as $user) {
// 			if ($user['email']===$email) {
// 				$errors['email']="This email is already registered."
// 				break;
// 			}
// 		}


// 		//Using password_hash() function to enhance security
// 		$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// 		//New User
// 		$users[] = [
// 			"name" => $name,
// 			"email" => $email,
// 			"password" => $hashedPassword
// 		];

// 		//Save to JSON
// 		if(file_put_contents($jsonFile, json_encode($users, JSON_PRETTY_PRINT))) {
// 			$successMessage = "Registration Successful!";
// 			//Clear form fields
// 			$name=$email=$password=$confirm_password="";
// 		} else{
// 			$errors['file']="Error writing to users file.";
// 		}

// 	}
// }

?> -->

<?php
// Enable error reporting to see errors instead of blank page
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Initialize variables
$name = $email = $password = $confirm_password = "";
$errors = [];
$successMessage = "";

// JSON file to store users
$jsonFile = "users.json";

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect and sanitize input
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate name
    if (empty($name)) {
        $errors['name'] = "Name is required.";
    }

    // Validate email
    if (empty($email)) {
        $errors['email'] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    // Validate password
    if (empty($password)) {
        $errors['password'] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must contain at least 6 characters.";
    } elseif (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
        $errors['password'] = "Password must include at least one special character.";
    }

    // Confirm password
    if ($password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    // If no errors, save user
    if (empty($errors)) {
        // Create JSON file if not exists
        if (!file_exists($jsonFile)) {
            file_put_contents($jsonFile, json_encode([]));
        }

        // Read existing users
        $users = json_decode(file_get_contents($jsonFile), true);
        if (!is_array($users)) {
            $users = [];
        }

        // Check for duplicate email
        foreach ($users as $user) {
            if ($user['email'] === $email) {
                $errors['email'] = "This email is already registered.";
                break;
            }
        }

        // Add new user if no duplicate
        if (empty($errors)) {
            $users[] = [
                "name" => $name,
                "email" => $email,
                "password" => password_hash($password, PASSWORD_DEFAULT)
            ];

            if (file_put_contents($jsonFile, json_encode($users, JSON_PRETTY_PRINT))) {
                $successMessage = "Registration successful!";
            } else {
                $errors['file'] = "Error saving user data.";
            }
        }
    }
}

// Output JSON response (optional, useful if using JS)
if (!empty($errors)) {
    echo json_encode(['status' => 'error', 'errors' => $errors]);
} elseif ($successMessage) {
    echo json_encode(['status' => 'success', 'message' => $successMessage]);
}
?>
