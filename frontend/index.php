<?php
// Session check
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة مراكز الأرصاد الجوية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-900 text-white">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="flex justify-between">
            <h1 class="text-3xl font-bold">مرحباً <?php echo $_SESSION['username']; ?></h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="logout()">تسجيل الخروج</button>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
            <div class="bg-white bg-opacity-10 rounded-lg p-4 shadow-md">
                <h2 class="text-lg font-bold">إجمالي مراكز الأرصاد الجوية</h2>
                <p id="total-centers" class="text-3xl font-bold">0</p>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg p-4 shadow-md">
                <h2 class="text-lg font-bold">إجمالي أجهزة الأرصاد الجوية</h2>
                <p id="total-devices" class="text-3xl font-bold">0</p>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg p-4 shadow-md">
                <h2 class="text-lg font-bold">إجمالي بيانات الأرصاد الجوية</h2>
                <p id="total-data" class="text-3xl font-bold">0</p>
            </div>
            <div class="bg-white bg-opacity-10 rounded-lg p-4 shadow-md">
                <h2 class="text-lg font-bold">المراكز النشطة</h2>
                <p id="active-centers" class="text-3xl font-bold">0</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
            <a href="manage-centers.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                <div class="flex justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                </div>
                <p class="text-lg font-bold mt-2">مراكز الأرصاد الجوية</p>
            </a>
            <a href="manage-devices.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                <div class="flex justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                </div>
                <p class="text-lg font-bold mt-2">أجهزة الأرصاد الجوية</p>
            </a>
            <a href="manage-data.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                <div class="flex justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                </div>
                <p class="text-lg font-bold mt-2">بيانات الأرصاد الجوية</p>
            </a>
        </div>
    </div>

    <script>
        function logout() {
            window.location.href = 'logout.php';
        }

        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/total-centers.php')
            .then(response => response.json())
            .then(data => document.getElementById('total-centers').innerHTML = data);

        fetch('api/total-devices.php')
            .then(response => response.json())
            .then(data => document.getElementById('total-devices').innerHTML = data);

        fetch('api/total-data.php')
            .then(response => response.json())
            .then(data => document.getElementById('total-data').innerHTML = data);

        fetch('api/active-centers.php')
            .then(response => response.json())
            .then(data => document.getElementById('active-centers').innerHTML = data);
    </script>
</body>
</html>