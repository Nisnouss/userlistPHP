<!-- Programme permettant l'ajout d'une nouvelle tâche -->
<?php
require 'connect.php';
$warning = "";
if($_SERVER["REQUEST_METHOD"] === "POST"){
    if(empty($_POST['tache'])||empty($_POST['statut'])){
        $warning = "Tous les champs doivent être remplis";
    }else{
        $task = trim($_POST['tache']);
        $statut = $_POST['statut'];
        try{
            $sql = "INSERT INTO tachesquotidiennes(type_de_tache, statut) VALUES (:tache, :statut)";
            $list = $db->prepare($sql);
            $list->execute([
            'tache'=> $task,
            'statut' => $statut,
            ]);

            $warning = "Tâche enregistré avec succès.";
        }catch(PDOException $e){
            $warning = "Erreur lors de l'enregistrement.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'ajout de tâches</title>
</head>
<body>
    <form action="#" method="post">
        <label for="Ajout_tache">Veuillez saisir la tâche à ajouter : </label>
        <input type="text" name="tache" id="newtask" placeholder="Nouvelle tâche">
        <select name="statut" id="statut">
            <option value="Todo">Todo</option>
            <option value="Doing">Doing</option>
            <option value="Done">Done</option>
        </select>
        <input type="submit" value="Ajouter">
        <?= $warning ?>

    </form>
</body>
</html>

<!-- Programme permettant d'afficher la liste de tâches -->
<?php
$list = $db->prepare("SELECT * FROM tachesquotidiennes");

$list->execute();

$tasks = $list->fetchAll();

foreach($tasks as $task):
?>
<article>
    <ul><li><?= $task["type_de_tache"]?><a href="update.php?id=<?=$task['id']?>">Modifier</a><a href="delete.php?id=<?=$task['id']?>">Supprimer</a></li></ul>
    <p><?= $task["statut"]?></p>
</article>
<?php
endforeach;

$display = $db->prepare("SELECT type_de_tache, statut FROM tachesquotidiennes WHERE id = :idtache");
$display->execute(array(
    'idtache' => 2,
));

$do = $display->fetch();
?>