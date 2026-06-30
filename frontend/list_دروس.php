**list_دروس.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دروس</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1a1d23;
            color: #fff;
            padding: 1rem;
            text-align: center;
        }
        .header a {
            color: #fff;
            text-decoration: none;
        }
        .header a:hover {
            color: #ccc;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: left;
        }
        .table th {
            background-color: #f0f0f0;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            font-size: 1.5rem;
            border: 1px solid #ccc;
            border-radius: 0.5rem;
        }
        .search-bar:focus {
            outline: none;
            border-color: #aaa;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php">الصفحة الرئيسية</a>
        <span class="text-teal-500">مرحباً, <?php echo $_SESSION['username']; ?></span>
        <a href="logout.php">تسجيل الخروج</a>
    </div>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl text-emerald-600 mb-4">دروس</h1>
        <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_دروس.php'">إضافة جديد</button>
        <div class="flex justify-between mb-4">
            <input type="search" class="search-bar" id="search-input" placeholder="بحث...">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>عنوان الدرس</th>
                    <th>وصف الدرس</th>
                    <th>تاريخ الإضافة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="records-table">
                <?php
                // Fetch records from backend
                $records = fetchRecords();
                foreach ($records as $record) {
                    ?>
                    <tr>
                        <td><?php echo $record['title']; ?></td>
                        <td><?php echo $record['description']; ?></td>
                        <td><?php echo $record['added_at']; ?></td>
                        <td>
                            <a href="edit_دروس.php?id=<?php echo $record['id']; ?>" class="text-teal-500 hover:text-teal-700">تعديل</a>
                            <button class="text-red-500 hover:text-red-700" onclick="deleteRecord(<?php echo $record['id']; ?>)">حذف</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        function searchRecords() {
            const searchInput = document.getElementById('search-input');
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetchRecords(searchQuery);
            } else {
                fetchRecords();
            }
        }

        function fetchRecords(query = '') {
            const url = '../backend/دروس.php';
            const params = new URLSearchParams({
                query,
                action: 'fetch'
            });
            const fetchUrl = url + '?' + params.toString();
            fetch(fetchUrl)
                .then(response => response.json())
                .then(data => {
                    const recordsTable = document.getElementById('records-table');
                    recordsTable.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${record.title}</td>
                            <td>${record.description}</td>
                            <td>${record.added_at}</td>
                            <td>
                                <a href="edit_دروس.php?id=${record.id}" class="text-teal-500 hover:text-teal-700">تعديل</a>
                                <button class="text-red-500 hover:text-red-700" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        recordsTable.appendChild(row);
                    });
                })
                .catch(error => console.error(error));
        }

        function deleteRecord(id) {
            if (confirm('هل تريد حذف هذا السجل؟')) {
                const url = '../backend/دروس.php';
                const params = new URLSearchParams({
                    id,
                    action: 'delete'
                });
                const fetchUrl = url + '?' + params.toString();
                fetch(fetchUrl, { method: 'DELETE' })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            fetchRecords();
                        } else {
                            alert('حدث خطأ أثناء الحذف');
                        }
                    })
                    .catch(error => console.error(error));
            }
        }
    </script>
</body>
</html>

<?php
function fetchRecords() {
    // Fetch records from backend
    $url = '../backend/دروس.php';
    $params = array(
        'action' => 'fetch'
    );
    $response = json_decode(file_get_contents($url . '?' . http_build_query($params)), true);
    return $response['records'];
}
?>


**backend/دروس.php**

<?php
// Fetch records from database
$records = array(
    array(
        'id' => 1,
        'title' => 'درس الأول',
        'description' => 'وصف الدرس الأول',
        'added_at' => '2022-01-01'
    ),
    array(
        'id' => 2,
        'title' => 'درس الثاني',
        'description' => 'وصف الدرس الثاني',
        'added_at' => '2022-01-15'
    )
);

// Handle actions
$action = $_GET['action'];
if ($action == 'fetch') {
    echo json_encode(array('records' => $records));
} elseif ($action == 'delete') {
    $id = $_GET['id'];
    // Delete record from database
    echo json_encode(array('success' => true));
}
?>