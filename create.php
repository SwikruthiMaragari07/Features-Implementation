<?php
session_start();

include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
}

if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "INSERT INTO posts(title, content)
            VALUES('$title', '$content')";

    if (mysqli_query($conn, $sql)) {

        header("Location: index.php");

    } else {

        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Create Post</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <h2 class="text-center mb-4">
        Create New Post
    </h2>

    <form method="POST">

        <div class="mb-3">

            <input type="text"
                   name="title"
                   class="form-control"
                   placeholder="Enter Title"
                   required>

        </div>

        <div class="mb-3">

            <textarea name="content"
                      class="form-control"
                      rows="5"
                      placeholder="Enter Content"></textarea>

        </div>

        <button type="submit"
                name="submit"
                class="btn btn-primary">

            Add Post

        </button>

    </form>

</div>

</body>
</html>