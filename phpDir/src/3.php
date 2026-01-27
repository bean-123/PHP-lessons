<?php include "functions.php"; ?>
<?php include "includes/header.php";?>

	<section class="content">

	<aside class="col-xs-4">

	<?php Navigation();?>
			
	</aside><!--SIDEBAR-->


<article class="main-content col-xs-8">

<?php  
//Make an if Statement with elseif and else to finally display string saying, I love PHP
$love = "PHP";

if ($love === "JavaScript"){
	echo "<p> I Love JavaScript </p>";
} elseif ($love === "Python"){
	echo "<p> I Love Python</p>";
} else {
	echo "<p> I Love PHP </p>";
}

// Make a forloop  that displays 10 numbers
for ($x=1; $x<=10; $x++){
	echo "<p>$x</p>";
}

// Make a switch Statement that test againts one condition with 5 cases
$food = 5;

switch ($food){
	case 1:
		echo "<p>I love pizza</p>";
	break;
	case 2:
		echo "<p>I love stake</p>";
		break;
	case 3:
		echo "<p>I Love chips</p>";
		break;
	case 4:
		echo "<p>I love watermelon</p>";
		break;
	case 5:
		echo "<p>I love sushi!</p>";
		break;
}

	
?>






</article><!--MAIN CONTENT-->
	
<?php include "includes/footer.php"; ?>