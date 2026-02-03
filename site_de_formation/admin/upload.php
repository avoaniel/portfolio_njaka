<?php
include "../config/database.php";

$filename = time()."_".$_FILES['fichier']['name'];
move_uploaded_file($_FILES['fichier']['tmp_name'], "../uploads/".$filename);

$stmt = $db->prepare(
 "INSERT INTO cours (titre,type,contenu_type,fichier)
  VALUES (?,?,?,?)"
);
$stmt->execute([
 $_POST['titre'],
 $_POST['type'],
 $_POST['contenu_type'],
 $filename
]);

header("Location: cours.php");
