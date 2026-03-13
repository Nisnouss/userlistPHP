<!-- Programme permettant la modification de la liste de tâches -->
<?php
require "connect.php";
$id = $_GET["id"];
$list = $db->prepare("SELECT * FROM tachesquotidiennes WHERE id = :id");
$list->execute(["id" => $id]);
$result = $list->fetch();
if($_SERVER["REQUEST_METHOD"] === "POST"){
    if(empty($_POST['tache'])||empty($_POST['statut'])){
        $warning = "Tous les champs doivent être remplis";
    }else{
        $request = "UPDATE tachesquotidiennes SET type_de_tache = :type_de_tache, statut = :statut WHERE id = :id";
        
        $list = $db->prepare($request);
        
        $list->execute([
             'id' => $id,
             'type_de_tache' => $_POST["tache"],
             'statut' => $_POST["statut"],
        ]);
        header('Location: index.php');
    }      
}

?>
<form action="#" method="post">
    <label for="Ajout_tache">Veuillez saisir la tâche à ajouter : </label>
    <input type="text" name="tache" id="newtask" placeholder="Nouvelle tâche" value="<?= $result["type_de_tache"];?>">
    <select name="statut" id="statut">
        <option value="<?= $result["statut"];?>"><?= $result["statut"];?></option>
        <option value="Todo">Todo</option>
        <option value="Doing">Doing</option>
        <option value="Done">Done</option>
    </select>
    <input type="submit" value="Ajouter">
</form>