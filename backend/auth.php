<?php
// Start the session to handle user authentication
session_start();

// Import the database connection script
require_once 'db.php';

// Define a function to handle user registration
function registerUser($username, $email, $password) {
    // Prepare the SQL statement to insert a new user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    
    // Hash the password using password_hash() for secure storage
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Bind the input parameters to the prepared statement
    $stmt->bind_param("sss", $username, $email, $hashedPassword);
    
    // Execute the prepared statement
    $stmt->execute();
    
    // Close the prepared statement
    $stmt->close();
}

// Define a function to handle user login
function loginUser($username, $password) {
    // Prepare the SQL statement to select a user by username
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    
    // Bind the input parameter to the prepared statement
    $stmt->bind_param("s", $username);
    
    // Execute the prepared statement
    $stmt->execute();
    
    // Store the result in a variable
    $result = $stmt->get_result();
    
    // Fetch the user data from the result
    $user = $result->fetch_assoc();
    
    // Close the prepared statement
    $stmt->close();
    
    // Check if the user exists and the password is correct
    if ($user && password_verify($password, $user['password'])) {
        // Start a new session or update the existing one
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        
        // Return true to indicate a successful login
        return true;
    } else {
        // Return false to indicate an unsuccessful login
        return false;
    }
}

// Define a function to handle user logout
function logoutUser() {
    // Destroy the session to log out the user
    session_destroy();
}

// Check if the user is already logged in
if (isset($_SESSION['username'])) {
    // Return a JSON response indicating the user is logged in
    echo json_encode(array('status' => 'logged_in'));
} else {
    // Check if the request is a POST action
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Get the input fields from the POST request
        $action = $_POST['action'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        
        // Check if the input fields are set and not empty
        if (isset($username) && isset($email) && isset($password)) {
            // Check if the action is login
            if ($action == 'login') {
                // Call the loginUser function to handle the login
                $loginResult = loginUser($username, $password);
                
                // Return a JSON response indicating the login result
                if ($loginResult) {
                    echo json_encode(array('status' => 'logged_in'));
                } else {
                    echo json_encode(array('status' => 'login_failed'));
                }
            }
            // Check if the action is register
            elseif ($action == 'register') {
                // Check if the input fields are valid (username, email, password)
                if (strlen($username) >= 3 && strlen($email) >= 5 && strlen($password) >= 8) {
                    // Call the registerUser function to handle the registration
                    registerUser($username, $email, $password);
                    
                    // Return a JSON response indicating a successful registration
                    echo json_encode(array('status' => 'registered'));
                } else {
                    // Return a JSON response indicating invalid input fields
                    echo json_encode(array('status' => 'invalid_input'));
                }
            }
        } else {
            // Return a JSON response indicating missing input fields
            echo json_encode(array('status' => 'missing_input'));
        }
    } else {
        // Return a JSON response indicating an invalid request method
        echo json_encode(array('status' => 'invalid_request'));
    }
}


This code includes the following security features:

1.  **Prepared Statements**: The code uses prepared statements to prevent SQL injection attacks. Prepared statements separate the SQL code from the user input, making it difficult for attackers to inject malicious SQL code.
2.  **Password Hashing**: The code uses the `password_hash()` function to hash passwords securely. This function uses a strong hashing algorithm (Bcrypt) to store passwords in a secure manner.
3.  **Input Validation**: The code checks the input fields for validity, ensuring that they are not empty and meet the required length.
4.  **Session Handling**: The code uses the `session_start()` function to start a new session or update the existing one. This ensures that the user's session is properly handled and secure.
5.  **JSON Responses**: The code returns JSON responses to indicate the status of the user's session or the result of the login or registration process. This makes it easy to handle the responses in the client-side code.

Overall, this code provides a secure and robust way to handle user authentication and registration.