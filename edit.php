<?php
include 'db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM posts WHERE id=$id";

$result = mysqli_query($conn, $sql);

$post = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $title = $_POST['title'];
    $content = $_POST['content'];

    $update = "UPDATE posts
               SET title='$title',
                   content='$content'
               WHERE id=$id";

    if (mysqli_query($conn, $update)) {

        header("Location: index.php");

    } else {

        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Post</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <h2 class="text-center mb-4">
        Edit Post
    </h2>

    <form method="POST">

        <div class="mb-3">

            <input type="text"
                   name="title"
                   class="form-control"
                   value="<?php echo $post['title']; ?>"
                   required>

        </div>

        <div class="mb-3">

            <textarea name="content"
                      class="form-control"
                      rows="5"><?php echo $post['content']; ?></textarea>

        </div>

        <button type="submit"
                name="update"
                class="btn btn-warning">

            Update Post

        </button>

    </form>

</div>

</body>
</html>