<?php
require_once "pdo.php";
    // Prepare and execute query
    $sql = 'SELECT title, ingredients, pizza_id FROM pizzas ORDER BY created_at';
    $stmt = $pdo->query($sql);
    // Fetch all rows as associative array
    $pizzas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Close connection (optional, handled by PHP when script ends)
$pdo = null;

//explode(',', $pizzas[0]['ingredients']);

?>
<!DOCTYPE html>
<html lang="en">
<?php include ('templates/header.php'); ?>
<h4 class="center grey-text">Pizzas!</h4>
<div class="container">
    <div class="row">
        <?php foreach($pizzas as $pizza):  ?>

        <div class="col s6 md3">
            <div class="card z-depth-0">
                <img src="img/pizza.svg" class="pizza">
                <div class="card-content center">
                    <h6><?php echo htmlspecialchars($pizza['title']);?></h6>
                    <ul>
                        <?php foreach(explode(',', $pizza['ingredients']) as $ing): ?>
                        <li><?php echo htmlspecialchars($ing);?></li>
                        <?php endforeach;?>
                    </ul>
                </div>
                <div class="card-action right-align">
                    <a class="brand-text" href="details.php?pizza_id=<?php echo $pizza['pizza_id']?>">more info</a>
                </div>
            </div>
        </div>
            
        <?php endforeach;?>


    </div>

</div>
<?php include ('templates/footer.php'); ?>
</html>