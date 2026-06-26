**create_أجهزة-الأرصاد-الجوية.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $location = trim($_POST['location']);
    $type = trim($_POST['type']);

    // Check if all fields are filled
    if (!empty($name) && !empty($description) && !empty($location) && !empty($type)) {
        // Insert data into database
        $sql = "INSERT INTO أجهزة_الأرصاد_الجوية (name, description, location, type) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $description, $location, $type]);

        // Redirect back to list page
        header('Location: list_أجهزة-الأرصاد-الجوية.php');
        exit;
    } else {
        $error = 'Please fill all fields';
    }
}

// Include header and navigation
require_once '../includes/header.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-8">
        <h2 class="text-slate-900 font-bold text-lg mb-4">أضف جهاز للأرصاد الجوية</h2>
        <form id="create-device-form" method="post" class="space-y-4">
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label for="name" class="block uppercase tracking-wide text-slate-900 text-xs font-bold mb-2">اسم الجهاز</label>
                    <input type="text" id="name" name="name" class="appearance-none block w-full bg-white text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" placeholder="اسم الجهاز">
                </div>
                <div class="w-full md:w-1/2 px-3">
                    <label for="description" class="block uppercase tracking-wide text-slate-900 text-xs font-bold mb-2">وصف الجهاز</label>
                    <input type="text" id="description" name="description" class="appearance-none block w-full bg-white text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" placeholder="وصف الجهاز">
                </div>
            </div>
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label for="location" class="block uppercase tracking-wide text-slate-900 text-xs font-bold mb-2">موقع الجهاز</label>
                    <input type="text" id="location" name="location" class="appearance-none block w-full bg-white text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" placeholder="موقع الجهاز">
                </div>
                <div class="w-full md:w-1/2 px-3">
                    <label for="type" class="block uppercase tracking-wide text-slate-900 text-xs font-bold mb-2">نوع الجهاز</label>
                    <input type="text" id="type" name="type" class="appearance-none block w-full bg-white text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" placeholder="نوع الجهاز">
                </div>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">حفظ</button>
            <?php if (isset($error)) : ?>
                <p class="text-red-500 text-xs italic mt-2"><?= $error ?></p>
            <?php endif; ?>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-device-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/أجهزة-الأرصاد-الجوية.php',
                data: $(this).serialize(),
                success: function(response) {
                    window.location.href = 'list_أجهزة-الأرصاد-الجوية.php';
                }
            });
        });
    });
</script>

<?php
require_once '../includes/footer.php';
?>


**backend/أجهزة-الأرصاد-الجوية.php**

<?php
require_once '../config/db.php';

// Check if form data has been sent
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $location = trim($_POST['location']);
    $type = trim($_POST['type']);

    // Insert data into database
    $sql = "INSERT INTO أجهزة_الأرصاد_الجوية (name, description, location, type) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $description, $location, $type]);

    // Return success message
    echo 'success';
}
?>