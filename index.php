<?php
require 'connect.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $bus_name = trim($_POST['bus_name']);
    $seats = trim($_POST['seats']);
    $city_id = $_POST['city_id'];

    if ($bus_name == '' || $seats== '' || $city_id == '') {

        $error = "All fields are required.";

    } elseif (!filter_var($seats, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email.";

    } else {

        $sql = "
            INSERT INTO exam_buses (bus_name, seats, city_id)
            VALUES (:bus_name, :seats, :city_id)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':bus_name' => $bus_name,
            ':seats' => $seats,
            ':city_id' => $city_id
        ]);

        header("Location: index.php");
        exit;
}
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Buses</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<h1>Buses</h1>
	<form method="POST">
		<label>Bus Name:</label>
		<input type="text" name="bus_name" required>

		<label>Seats:</label>
		<input type="number" name="seats" required>

		<label>City ID:</label>
		<input type="number" name="city_id" required>
	</form>

	<table>
			<tr>
				<th>bus_name</th>
				<th>seats</th>
				<th>city_id</th>
			</tr>
			<?php foreach ($exam_buses as $buses): ?>
				<tr>
      <td><?php echo htmlspecialchars($buses['id']); ?></td>
            <td><?php echo htmlspecialchars($buses['bus_name']); ?></td>
            <td><?php echo htmlspecialchars($buses['seats']); ?></td>
            <td><?php echo htmlspecialchars($buses['city_id']); ?></td>
		</tr>
        </table>
         <?php endforeach; ?>

</body>
</html>