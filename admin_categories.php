<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit();
}

// INSERT CATEGORY
if (isset($_POST['add'])) {
    $name = trim($_POST['category_name']);
    $description = trim($_POST['description']);

    $stmt = mysqli_prepare($conn,
        "INSERT INTO waste_categories (category_name, description)
         VALUES (?, ?)");

    mysqli_stmt_bind_param($stmt, "ss", $name, $description);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: admin_categories.php");
        exit();
    } else {
        die("Insert Error: " . mysqli_error($conn));
    }
}

// UPDATE CATEGORY
if (isset($_POST['update'])) {
    $id = (int)$_POST['category_id'];
    $name = trim($_POST['category_name']);
    $description = trim($_POST['description']);

    $stmt = mysqli_prepare($conn,
        "UPDATE waste_categories
         SET category_name=?, description=?
         WHERE category_id=?");

    mysqli_stmt_bind_param($stmt, "ssi", $name, $description, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: admin_categories.php");
        exit();
    } else {
        die("Update Error: " . mysqli_error($conn));
    }
}

// DELETE CATEGORY
if (isset($_POST['delete'])) {
    $id = (int)$_POST['category_id'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM waste_categories WHERE category_id=?");

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: admin_categories.php");
        exit();
    } else {
        die("Delete Error: " . mysqli_error($conn));
    }
}

// EDIT CATEGORY
$edit_data = null;

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM waste_categories WHERE category_id=?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $edit_result = mysqli_stmt_get_result($stmt);
    $edit_data = mysqli_fetch_assoc($edit_result);
}

// DISPLAY CATEGORIES
$result = mysqli_query($conn,
    "SELECT * FROM waste_categories ORDER BY category_id ASC");

if (!$result) {
    die("Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Waste Categories</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #eef7f0;
    margin: 0;
    padding: 20px;
}

header {
    background: #08783e;
    color: white;
    text-align: center;
    padding: 25px;
    border-radius: 12px;
}

.container {
    width: 95%;
    margin: 25px auto;
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 3px 12px #ccc;
    overflow-x: auto;
}

h2 {
    color: #08783e;
    text-align: center;
}

form.add-form {
    max-width: 500px;
    margin: 20px auto;
}

input, textarea {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
}

button {
    background: #08783e;
    color: white;
    padding: 10px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

.delete-btn {
    background: #d62828;
}

.edit-btn {
    background: #e69b13;
    color: white;
    padding: 8px 12px;
    text-decoration: none;
    border-radius: 5px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: center;
}

th {
    background: #08783e;
    color: white;
}

.back-btn {
    display: inline-block;
    background: #08783e;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 7px;
    margin-top: 20px;
}
</style>
</head>

<body>

<header>
    <h1>♻ Smart Waste Management</h1>
    <h2>Manage Waste Categories</h2>
</header>

<div class="container">

<h2>
<?php echo $edit_data ? "Update Waste Category" : "Add New Waste Category"; ?>
</h2>

<form method="POST" class="add-form">

<?php if ($edit_data) { ?>
<input type="hidden" name="category_id"
value="<?php echo (int)$edit_data['category_id']; ?>">
<?php } ?>

<input type="text" name="category_name"
placeholder="Category Name" required
value="<?php echo htmlspecialchars($edit_data['category_name'] ?? ''); ?>">

<textarea name="description"
placeholder="Category Description" required><?php
echo htmlspecialchars($edit_data['description'] ?? '');
?></textarea>

<?php if ($edit_data) { ?>
<button type="submit" name="update">Update Category</button>
<a href="admin_categories.php">Cancel</a>
<?php } else { ?>
<button type="submit" name="add">Add Category</button>
<?php } ?>

</form>

<h2>Waste Categories List</h2>

<table>
<tr>
<th>Category ID</th>
<th>Category Name</th>
<th>Description</th>
<th>Action</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo (int)$row['category_id']; ?></td>

<td><?php echo htmlspecialchars($row['category_name']); ?></td>

<td><?php echo htmlspecialchars($row['description']); ?></td>

<td>
<a class="edit-btn"
href="admin_categories.php?edit=<?php echo (int)$row['category_id']; ?>">
Edit</a>

<form method="POST" style="display:inline;"
onsubmit="return confirm('Are you sure you want to delete this category?');">

<input type="hidden" name="category_id"
value="<?php echo (int)$row['category_id']; ?>">

<button type="submit" name="delete"
class="delete-btn">Delete</button>

</form>
</td>
</tr>
<?php } ?>

</table>

<a href="admin_dashboard.php" class="back-btn">
← Back to Admin Dashboard
</a>

</div>

</body>
</html>