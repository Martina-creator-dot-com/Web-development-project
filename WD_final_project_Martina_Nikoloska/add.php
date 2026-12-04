<?php

require_once "pdo.php";
$title = $email = $ingredients = '';
$errors = array('email'=>'', 'title'=>'', 'ingredients'=>'');
if(isset($_POST['submit'])){

    //check email
    if(empty ($_POST['email'])){
     $errors ['email'] = 'An email is required <br/>';
    } else{
        $email = $_POST['email'];
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors ['email'] = 'Email must be a valid email address';
        }
    }
    //check title
    if(empty ($_POST['title'])){
        $errors ['title'] = 'A title is required <br/>';
    } else{
        $title = $_POST['title'];
        if(!preg_match('/^[a-zA-Z\s]+$/', $title)){
         $errors ['title'] = 'Title must be letters and spaces only';

        }
    }
    //check ingredients
    if(empty ($_POST['ingredients'])){
        $errors ['ingredients'] = 'At least one ingredient is required <br/>';
    } else{
        $ingredients = $_POST['ingredients'];
        if(!preg_match('/^([a-zA-Z\s]+)(,\s*[a-zA-Z\s]*)*$/', $ingredients)){
         $errors ['ingredients'] = 'Ingredients must be a comma separated list';
        }
        
    }
    if (array_filter($errors)){
        // echo 'Errors in the form';
    } else{

        // Check if form was submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get and sanitize POST data
        $email = $_POST['email'] ?? '';
        $title = $_POST['title'] ?? '';
        $ingredients = $_POST['ingredients'] ?? ''; // fixed spelling below

        // Correct the column name (likely intended to be 'ingredients')
        $sql = "INSERT INTO pizzas (title, email, ingredients) VALUES (:title, :email, :ingredients)";

        // Prepare and execute
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':title' => $title,
            ':email' => $email,
            ':ingredients' => $ingredients
        ]);

        // Redirect on success
        header('Location: index.php');
        exit;
    }
}
} // end of POST check

?>
<!DOCTYPE html>
<html lang="en">
<?php include ('templates/header.php'); ?>

<section class="container grey-text">
    <h4 class="center">Add a Pizza</h4>
    <form action="add.php" method="POST" class="white">
        <label for="">Your Email:</label>
        <input type="text" name="email" value="<?php echo htmlspecialchars($email) ?>">
        <div class="red-text"><?php echo $errors['email'];?></div>
        <label for="">Pizza Title:</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($title) ?>">
        <div class="red-text"><?php echo $errors['title'];?></div>
        <label for="">Ingredients (comma-separated):</label>
        <input type="text" name="ingredients" value="<?php echo htmlspecialchars($ingredients) ?>">
        <div class="red-text"><?php echo $errors['ingredients'];?></div>
        <div class="center">
            <input type="submit" name="submit" value="submit" class="btn brand z-depth-0">
        </div>
    </form>
</section>
<?php include ('templates/footer.php'); ?>
    

</html>