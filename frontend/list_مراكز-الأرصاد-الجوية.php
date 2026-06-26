<?php
// Session validation
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مراكز الأرصاد الجوية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-900 text-white">
    <header class="bg-indigo-500 py-4">
        <nav class="container mx-auto flex justify-between">
            <a href="index.php" class="text-lg font-bold">الرئيسية</a>
            <div class="flex items-center">
                <span class="mr-4"><?= $_SESSION['username'] ?></span>
                <a href="logout.php" class="bg-indigo-700 hover:bg-indigo-800 py-2 px-4 rounded">تسجيل الخروج</a>
            </div>
        </nav>
    </header>
    <main class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <h1 class="text-3xl font-bold mb-4">مراكز الأرصاد الجوية</h1>
        <div class="flex justify-between mb-4">
            <a href="create_مراكز-الأرصاد-الجوية.php" class="bg-indigo-500 hover:bg-indigo-700 py-2 px-4 rounded">إضافة جديد</a>
            <input type="search" id="search" class="py-2 pl-10 text-sm text-gray-200 bg-slate-800 rounded" placeholder="بحث...">
        </div>
        <table id="records" class="w-full text-right">
            <thead class="bg-slate-800">
                <tr>
                    <th class="py-3">الاسم</th>
                    <th class="py-3">الوصف</th>
                    <th class="py-3">العمليات</th>
                </tr>
            </thead>
            <tbody id="table-body">
                <!-- Records will be loaded here -->
            </tbody>
        </table>
    </main>

    <script>
        // Fetch records from backend
        fetch('../backend/مراكز-الأرصاد-الجوية.php')
            .then(response => response.json())
            .then(data => {
                const tableBody = document.getElementById('table-body');
                data.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${record.name}</td>
                        <td>${record.description}</td>
                        <td>
                            <a href="edit_مراكز-الأرصاد-الجوية.php?id=${record.id}" class="text-indigo-500 hover:text-indigo-700">تعديل</a>
                            <button class="text-red-500 hover:text-red-700" onclick="deleteRecord(${record.id})">حذف</button>
                        </td>
                    `;
                    tableBody.appendChild(row);
                });
            });

        // Delete record
        function deleteRecord(id) {
            fetch('../backend/مراكز-الأرصاد-الجوية.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove the deleted record from the table
                        const tableBody = document.getElementById('table-body');
                        const rows = tableBody.children;
                        for (let i = 0; i < rows.length; i++) {
                            const row = rows[i];
                            const editLink = row.querySelector('a');
                            if (editLink && editLink.href.includes(`id=${id}`)) {
                                row.remove();
                                break;
                            }
                        }
                    }
                });
        }

        // Search functionality
        const searchInput = document.getElementById('search');
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const rows = document.getElementById('table-body').children;
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const nameCell = row.cells[0];
                const descriptionCell = row.cells[1];
                if (nameCell.textContent.toLowerCase().includes(searchValue) || descriptionCell.textContent.toLowerCase().includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>