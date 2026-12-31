<?php
require __DIR__.'/connect.php';

//show hotels
$stmt = $pdo->query('SELECT exam_hotels.hotel_name, exam_hotels.price, exam_cities.city_name
	FROM exam_hotels
	JOIN exam_cities ON exam_hotels.city_id = exam_cities.city_id');
$rows = $stmt->fetchAll();


//insert
$hotel_name = '';
$price = '';
$city_id = '';
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$hotel_name = trim($_POST['hotel_name'] ?? '');
	$price = trim($_POST['price'] ?? '');
	$city_id = trim($_POST['city_id'] ?? '');

	if($hotel_name === ''){
		$errors[] = 'Please enter hotel name.';
	}
	if($price === '' || !is_numeric($price) || $price <= 0){
		$errors[] = 'Please enter price in number.';
	}
	if($city_id === '' || !is_numeric($city_id) || $city_id <= 0){
		$errors[] = 'Please enter city id correctly.';
	}

	if(empty($errors)){
		$stmt = $pdo->prepare('INSERT INTO exam_hotels(hotel_name, price, city_id)
			VALUES(:hotel_name, :price, :city_id)');
		$stmt->execute([
			':hotel_name' => $hotel_name,
			':price' => $price,
			':city_id' => $city_id
		]);

		header('Location: index.php');
		exit();
	} else {
		$errors[] = 'Please try again.';
	}
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Index</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<main>
		<h1>Hotels</h1>
		<div class='errors'>
			<ul>
				<?php foreach($errors as $error): ?>
					<li><?= htmlspecialchars($error) ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
		<form method='post'>
			<label for="hotel_name">Hotel Name:</label><br>
			<input type="text" id="hotel_name" name="hotel_name"><br>
			<label for="price">Price:</label><br>
			<input type="number" id="price" name="price"><br>
			<label for="city_id">City id:</label><br>
			<input type="number" id="city_id" name="city_id"><br>
			<input type="submit">
		</form><br>
		
		<table>
			<tr>
				<th>Hotel Name</th>
				<th>Price</th>
				<th>City</th>
			</tr>
			<?php foreach($rows as $row): ?>
			<tr>
				<td><?= htmlspecialchars($row['hotel_name']) ?></td>
				<td><?= htmlspecialchars($row['price']) ?></td>
				<td><?= htmlspecialchars($row['city_name']) ?></td>
			</tr>
			<?php endforeach; ?>
		</table>

	</main>
</body>
</html>