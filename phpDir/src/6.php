<?php include "functions.php"; ?>
<?php include "includes/header.php"; ?>

<section class="content">

  <aside class="col-xs-4">

    <?php Navigation(); ?>

  </aside>
  <!--SIDEBAR-->


  <article class="main-content col-xs-8">


    <?php
		// Step1: Make a form that submits one value to POST super global
?>
    <form method="post">
      <input type="text" name="name" placeholder="Type your name here">
      <input type="submit">
    </form>

    <?php
    if(isset($_POST['name'])){
      echo "<p>Hello, " . htmlspecialchars($_POST['name']) . "!</p>";
    }
    ?>




  </article>
  <!--MAIN CONTENT-->
  <?php include "includes/footer.php"; ?>