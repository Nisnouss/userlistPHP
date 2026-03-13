<!-- Programme permettant la suppresion d'une tâche -->
<?php
require 'connect.php';
$request = "DELETE FROM tachesquotidiennes WHERE id = :id";

$list = $db->prepare($request);

$id = $_GET["id"];

$list->execute([
    'id' => $id,
]);

header('Location: index.php');
?>