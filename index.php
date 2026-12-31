<?php
require 'connect.php';

$stmt = $pdo-> prepare('SELECT * FROM exam_festivals;');
$stmt2 = $pdo -> prepare('SELECT * FROM exam_cities;');
$stmt -> execute();
$stmt2 -> execute();
$festivals = $stmt -> fetchAll(PDO::FETCH_ASSOC);
$cities = $stmt -> fetchAll(PDO::FETCH_ASSOC);

$stmt3 = $pdo->prepare("
    SELECT exam_festivals.*, exam_cities.city_name AS city
    FROM exam_festivals
    LEFT JOIN exam_cities ON exam_festivals.city_id  = exam_cities.city_id ");

$stmt3 -> execute()
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Main Page</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<h1>Festivals</h1>
<form method="POST" action="add.php">
	Festival Name: <input type="text" name="festname" required>
	Days: <input type="number" name="days" required>
	City_ID: <input type="number" name="cid" required>
	<button type="submit">Submit</button>
</form>

<div class="cent">
<table>
	<tr>
		<th>Festival</th>
		<th>Days</th>
		<th>City</th>
	</tr>
	<tr>
		<?php foreach ($festivals as $festival) { ?>
	<tr>
		<td><?= htmlspecialchars($festival['festival_name']) ?></td>
		<td><?= htmlspecialchars($festival['days']) ?></td>
		<td><?php foreach ($cities as $city) {
			if ($city['city_id'] == $festival['city_id']) {
				echo htmlspecialchars($city['city_name']);
			}
		} ?>
		</td>
	<?php } ?>
	</tr>
		
</table>

</div>
</body>
</html>