**edit_دروس.php**

<?php
// Session validation
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get the ID from URL
$id = $_GET['id'];

// Fetch the existing record details via GET
$data = json_decode(file_get_contents('../backend/دروس.php?id=' . $id), true);

// Check if the record exists
if (empty($data)) {
    echo 'Error: Record not found.';
    exit;
}

// Set the title of the page
$page_title = 'تعديل دروس';

// Include the header
include 'header.php';

?>

<!-- Main content -->
<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <h1 class="text-3xl font-bold text-emerald-600 mb-4"><?= $page_title ?></h1>
    <form id="edit-drus-form" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <div class="mb-4">
            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">اسم الدرس</label>
            <input type="text" id="name" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?= $data['name'] ?>">
        </div>
        <div class="mb-4">
            <label for="description" class="block text-gray-700 text-sm font-bold mb-2">وصف الدرس</label>
            <textarea id="description" name="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"><?= $data['description'] ?></textarea>
        </div>
        <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">تعديل</button>
    </form>
</div>

<!-- Include the footer -->
<?php include 'footer.php'; ?>

<script>
    // Fetch the existing record details via GET
    fetch('../backend/دروس.php?id=' + <?= $id ?>)
        .then(response => response.json())
        .then(data => {
            // Populate the form fields
            document.getElementById('name').value = data.name;
            document.getElementById('description').value = data.description;
        })
        .catch(error => console.error(error));

    // Handle form submission
    document.getElementById('edit-drus-form').addEventListener('submit', function(event) {
        event.preventDefault();

        // Get the form data
        const formData = new FormData(this);

        // Send the PUT request
        fetch('../backend/دروس.php', {
            method: 'PUT',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Redirect to the list page
                    window.location.href = 'list_<?= $mod_slug ?>.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
    });
</script>


**header.php**

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body>
    <header class="bg-white shadow-md p-4">
        <!-- Header content -->
    </header>
    <main>
        <?= $content ?>
    </main>
</body>
</html>


**footer.php**

<footer class="bg-white shadow-md p-4">
    <!-- Footer content -->
</footer>


**backend/دروس.php**

<?php
// Check if the ID is set
if (isset($_GET['id'])) {
    // Get the ID
    $id = $_GET['id'];

    // Fetch the existing record details
    $data = array();
    // Your database query to fetch the record details
    // ...

    // Output the data in JSON format
    echo json_encode($data);
} elseif (isset($_POST['id'])) {
    // Get the ID
    $id = $_POST['id'];

    // Update the record details
    // Your database query to update the record
    // ...

    // Output the success message
    echo json_encode(array('success' => true));
} else {
    // Output the error message
    echo json_encode(array('error' => 'Invalid request'));
}