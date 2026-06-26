**create_بيانات-الأرصاد-الجوية.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/database.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $temperature = trim($_POST['temperature']);
    $humidity = trim($_POST['humidity']);
    $wind_speed = trim($_POST['wind_speed']);
    $description = trim($_POST['description']);

    // Check for empty fields
    if (empty($name) || empty($temperature) || empty($humidity) || empty($wind_speed) || empty($description)) {
        $error = 'Please fill in all fields';
    } else {
        // Insert data into database
        $sql = "INSERT INTO بيانات_الأرصاد_الجوية (name, temperature, humidity, wind_speed, description) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $temperature, $humidity, $wind_speed, $description);
        $stmt->execute();

        // Redirect back to list page
        header('Location: list_بيانات-الأرصاد-الجوية.php');
        exit;
    }
}

// Include header
require_once '../includes/header.php';

// Include premium Tailwind UI form
?>

<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-slate-900 text-lg font-bold mb-4">Create بيانات الأرصاد الجوية</h2>
    <form action="" method="post" class="space-y-4">
        <div>
            <label for="name" class="text-slate-900 block text-sm font-bold mb-2">Name:</label>
            <input type="text" id="name" name="name" class="w-full px-4 py-2 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <div>
            <label for="temperature" class="text-slate-900 block text-sm font-bold mb-2">Temperature:</label>
            <input type="number" id="temperature" name="temperature" class="w-full px-4 py-2 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <div>
            <label for="humidity" class="text-slate-900 block text-sm font-bold mb-2">Humidity:</label>
            <input type="number" id="humidity" name="humidity" class="w-full px-4 py-2 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <div>
            <label for="wind_speed" class="text-slate-900 block text-sm font-bold mb-2">Wind Speed:</label>
            <input type="number" id="wind_speed" name="wind_speed" class="w-full px-4 py-2 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <div>
            <label for="description" class="text-slate-900 block text-sm font-bold mb-2">Description:</label>
            <textarea id="description" name="description" class="w-full px-4 py-2 text-sm text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required></textarea>
        </div>
        <button type="submit" name="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Create</button>
    </form>
</div>

<?php
// Include footer
require_once '../includes/footer.php';
?>


**create_بيانات-الأرصاد-الجوية.js**
javascript
$(document).ready(function() {
    $('#create-form').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: '../backend/بيانات-الأرصاد-الجوية.php',
            data: formData,
            success: function(response) {
                if (response === 'success') {
                    window.location.href = 'list_بيانات-الأرصاد-الجوية.php';
                } else {
                    alert('Error creating بيانات الأرصاد الجوية');
                }
            },
            error: function(xhr, status, error) {
                alert('Error creating بيانات الأرصاد الجوية');
            }
        });
    });
});


**Note:** Make sure to replace `../backend/بيانات-الأرصاد-الجوية.php` with the actual URL of your backend script that handles the form submission. Also, update the `list_بيانات-الأرصاد-الجوية.php` URL to point to the correct list page.