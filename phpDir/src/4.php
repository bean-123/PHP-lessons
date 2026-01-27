<?php include "functions.php"; ?>
<?php include "includes/header.php";?>

	<section class="content">

	<aside class="col-xs-4">

		<?php Navigation();?>
			
		
	</aside><!--SIDEBAR-->


<article class="main-content col-xs-8">

	
	<?php  

	// Define a function and make it return a calculation of 2 numbers
	function calculate($num1,$num2){
		$sum = $num1 + $num2;
		return $sum;
	}
	$result = calculate(87,92);
	echo "<p>$result</p>";


	// Make a function that passes parameters and call it using parameter values
	function parameters($x,$y,$z){
		$count = $x+$y-$z;
		return $count;
	}
	$total = parameters(33,45,12);
	echo "<p> Result is $total </p>";

	
?>





</article><!--MAIN CONTENT-->


<?php include "includes/footer.php"; ?>