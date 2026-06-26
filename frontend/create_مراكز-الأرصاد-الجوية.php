**create_مراكز-الأرصاد-الجوية.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Sanitize input data
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $address = filter_var($_POST['address'], FILTER_SANITIZE_STRING);
    $city = filter_var($_POST['city'], FILTER_SANITIZE_STRING);
    $country = filter_var($_POST['country'], FILTER_SANITIZE_STRING);
    $phone = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    // Insert data into database
    $query = "INSERT INTO مراكز_الأرصاد_الجوية (name, address, city, country, phone, email) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("ssssss", $name, $address, $city, $country, $phone, $email);
    $stmt->execute();

    // Redirect back to list page
    header('Location: list_مراكز-الأرصاد-الجوية.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة مركز للأرصاد الجوية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h2 class="text-slate-900 text-2xl font-bold mb-4">إضافة مركز للأرصاد الجوية</h2>
        <form id="create-form" class="space-y-4" method="POST">
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label for="name" class="block uppercase tracking-wide text-slate-900 text-xs font-bold mb-2">اسم المركز</label>
                    <input type="text" id="name" name="name" class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                </div>
                <div class="w-full md:w-1/2 px-3">
                    <label for="address" class="block uppercase tracking-wide text-slate-900 text-xs font-bold mb-2">العنوان</label>
                    <input type="text" id="address" name="address" class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                </div>
            </div>
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label for="city" class="block uppercase tracking-wide text-slate-900 text-xs font-bold mb-2">المدينة</label>
                    <input type="text" id="city" name="city" class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                </div>
                <div class="w-full md:w-1/2 px-3">
                    <label for="country" class="block uppercase tracking-wide text-slate-900 text-xs font-bold mb-2">الدولة</label>
                    <input type="text" id="country" name="country" class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                </div>
            </div>
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label for="phone" class="block uppercase tracking-wide text-slate-900 text-xs font-bold mb-2">رقم الهاتف</label>
                    <input type="tel" id="phone" name="phone" class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                </div>
                <div class="w-full md:w-1/2 px-3">
                    <label for="email" class="block uppercase tracking-wide text-slate-900 text-xs font-bold mb-2">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
                </div>
            </div>
            <button type="submit" id="submit-btn" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">حفظ</button>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            $('#create-form').submit(function(event) {
                event.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'POST',
                    url: '../backend/مراكز-الأرصاد-الجوية.php',
                    data: formData,
                    success: function(response) {
                        window.location.href = 'list_مراكز-الأرصاد-الجوية.php';
                    }
                });
            });
        });
    </script>
</body>
</html>

Note: This code assumes that you have jQuery and the `mysqli` extension installed. Also, you should replace `../backend/مراكز-الأرصاد-الجوية.php` with the actual URL of your backend script.