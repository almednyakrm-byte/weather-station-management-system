**edit_بيانات-الأرصاد-الجوية.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details
$url = '../backend/بيانات-الأرصاد-الجوية.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل بيانات الأرصاد الجوية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h2 class="text-lg font-bold text-indigo-500">تعديل بيانات الأرصاد الجوية</h2>
        <form id="edit-form" class="mt-4">
            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-slate-700">العنوان</label>
                <input type="text" id="title" name="title" class="block w-full p-2 mt-1 text-sm text-slate-700 border border-slate-300 rounded-md" value="<?= $data['title'] ?>">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-slate-700">الوصف</label>
                <textarea id="description" name="description" class="block w-full p-2 mt-1 text-sm text-slate-700 border border-slate-300 rounded-md" rows="5"><?= $data['description'] ?></textarea>
            </div>
            <div class="mb-4">
                <label for="image" class="block text-sm font-medium text-slate-700">الصورة</label>
                <input type="file" id="image" name="image" class="block w-full p-2 mt-1 text-sm text-slate-700 border border-slate-300 rounded-md">
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">حفظ التعديلات</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-form').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                $.ajax({
                    type: 'PUT',
                    url: '../backend/بيانات-الأرصاد-الجوية.php',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = 'list_<?= $_SESSION['mod_slug'] ?>.php';
                        } else {
                            alert('Error: ' + response);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>

**backend/بيانات-الأرصاد-الجوية.php**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    exit;
}

// Get ID
$id = $_GET['id'];

// Fetch existing record details
$query = "SELECT * FROM بيانات_الأرصاد_الجوية WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Return data as JSON
echo json_encode($data);
?>

Note: This code assumes that you have a MySQL database connection established in the `backend/بيانات-الأرصاد-الجوية.php` file. You should replace the `mysqli_query` and `mysqli_fetch_assoc` functions with your actual database connection and query methods.