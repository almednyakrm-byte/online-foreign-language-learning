<?php
session_start();

// Check if user is authenticated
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
    <title>تطبيق تعلم لغات أجنبية عبر الإنترنت</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-emerald-600 text-white">
        <h1 class="text-3xl font-bold">تطبيق تعلم لغات أجنبية عبر الإنترنت</h1>
        <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism w-1/2 p-4">
            <h2 class="text-2xl font-bold">مرحباً بكم</h2>
            <p>تطبيق تعلم لغات أجنبية عبر الإنترنت</p>
        </div>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism w-1/2 p-4">
            <h2 class="text-2xl font-bold">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold">عدد الطلاب</h3>
                    <p id="students-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold">عدد الدروس</h3>
                    <p id="lessons-count"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold">عدد المعلمين</h3>
                    <p id="teachers-count"></p>
                </div>
            </div>
        </div>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism w-1/2 p-4">
            <h2 class="text-2xl font-bold">روابط سريعة</h2>
            <ul class="list-none p-0 m-0">
                <li class="mb-4">
                    <a href="languages.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">لغات</a>
                </li>
                <li class="mb-4">
                    <a href="lessons.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">دروس</a>
                </li>
                <li class="mb-4">
                    <a href="students.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">طلاب</a>
                </li>
                <li class="mb-4">
                    <a href="teachers.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">معلمين</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('students-count').innerText = data.students_count;
                document.getElementById('lessons-count').innerText = data.lessons_count;
                document.getElementById('teachers-count').innerText = data.teachers_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via a JavaScript API call to the backend files.

Note: You will need to replace `/api/stats` with the actual API endpoint that returns the stats data. Also, you will need to create the backend files to handle the API requests and return the stats data.