<?php
require_once "pdo.php";

// Handle DELETE request
if (isset($_POST['delete'])) {
    $id_to_delete = $_POST['id_to_delete'];

    if (!is_numeric($id_to_delete)) {
        die('Invalid pizza ID.');
    }

    $sql = "DELETE FROM pizzas WHERE pizza_id = :pizza_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':pizza_id' => $id_to_delete]);

    header('Location: index.php');
    exit;
}

// Handle UPDATE request
if (isset($_POST['update'])) {
    $id_to_update = $_POST['pizza_id'];
    $title = $_POST['title'];
    $email = $_POST['email'];
    $ingredients = $_POST['ingredients'];

    if (!is_numeric($id_to_update)) {
        die('Invalid pizza ID.');
    }

    $sql = "UPDATE pizzas SET title = :title, email = :email, ingredients = :ingredients WHERE pizza_id = :pizza_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':title' => $title,
        ':email' => $email,
        ':ingredients' => $ingredients,
        ':pizza_id' => $id_to_update
    ]);

    header("Location: details.php?pizza_id=" . $id_to_update);
    exit;
}

// Fetch pizza by ID
$pizza = false;
if (isset($_GET['pizza_id'])) {
    $pizza_id = $_GET['pizza_id'];

    if (!is_numeric($pizza_id)) {
        die('Invalid pizza ID');
    }

    $sql = "SELECT * FROM pizzas WHERE pizza_id = :pizza_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':pizza_id' => $pizza_id]);
    $pizza = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<?php include ('templates/header.php'); ?>

<div class="container center grey-text">
    <?php if($pizza): ?>

        <h4><?php echo htmlspecialchars($pizza['title']); ?></h4>
        <p>Created by: <?php echo htmlspecialchars($pizza['email']); ?></p>
        <p><?php echo htmlspecialchars($pizza['created_at']); ?></p>
        <h5>Ingredients:</h5>
        <p><?php echo htmlspecialchars($pizza['ingredients']); ?></p>

        <!-- Delete Form -->
        <form action="details.php" method="POST" style="margin-top:20px;">
            <input type="hidden" name="id_to_delete" value="<?php echo $pizza['pizza_id']; ?>">
            <input type="submit" name="delete" value="Delete" class="btn red z-depth-0">
        </form>

        <!-- Edit Toggle -->
        <h5 style="margin-top:40px;">Edit Pizza</h5>
        <form action="details.php?pizza_id=<?php echo $pizza['pizza_id']; ?>" method="POST">
            <input type="hidden" name="pizza_id" value="<?php echo $pizza['pizza_id']; ?>">

            <label>Title:</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($pizza['title']); ?>" required>

            <label>Email:</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($pizza['email']); ?>" required>

            <label>Ingredients (comma separated):</label>
            <input type="text" name="ingredients" value="<?php echo htmlspecialchars($pizza['ingredients']); ?>" required>

            <input type="submit" name="update" value="Update" class="btn green z-depth-0" style="margin-top:10px;">
        </form>

    <?php else: ?>
        <h5>No such pizza exists!</h5>
    <?php endif; ?>
</div>

<?php include ('templates/footer.php'); ?>
</html>