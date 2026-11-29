<?php
// Lesson 21 (4Ti 23), slide 8: DELETE with the id from the address.
// Expected output: fresh setup.sql, then ?id=3.
header("Content-Type: text/html; charset=UTF-8");

if (!isset($_GET["id"])) {
    die("Dopisz do adresu na przykład ?id=3");
}
// The exam writes on GET for brevity; a real page uses a POST form, as in php/projects/mysql-crud.

mysqli_report(MYSQLI_REPORT_OFF);
$db = mysqli_connect(
    "localhost", "root", "", "shop");
if (!$db) {
    die("Błąd połączenia.");
}
mysqli_set_charset($db, "utf8mb4");

$id = $_GET["id"];
$query = "DELETE FROM products
    WHERE id = $id";
mysqli_query($db, $query);
// Second run: 0 (not an error).
$deleted = mysqli_affected_rows($db);   // 1
mysqli_close($db);
// Risky: ?id=0 OR 1=1 empties the table (Usuniętych: 3). Safe version: delete-product-prepared.php.
?>
<p>Usuniętych: <?= $deleted ?></p>
