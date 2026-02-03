<?php
require 'database.php';
$nameError =  $descriptionError = $categoryError = $imageError = $priceError = $nameError = $name = $description= $price = $category = $image = "";
if(!empty($_POST))
{
    $name = checkInput($_POST['name']); 
    $description = checkInput($_POST['description']);
    $category = checkInput($_POST['catecory']);
    $price = checkInput($_POST['price']);
    $image = checkInput($_FILES['image']['name']);
    $imagePath = '../images/' . basename($image);
    $imageExtension = pathinfo($imagePath, PATHINFO_EXTENSION);
    $isSucces = true;
    $isUploadSucces = false;
    
    if(empty($name))
    {
        $nameError = 'Ce champ na peut pas être vide!';
        $isSucces = false;
    }
    
    if(empty($description))
    {
        $descriptionError = 'Ce champ na peut pas être vide!';
        $isSucces = false;
    }
    
    if(empty($price))
    {
        $priceError = 'Ce champ na peut pas être vide!';
        $isSucces = false;
    }
    
    if(empty($category))
    {
        $categoryError = 'Ce champ na peut pas être vide!';
        $isSucces = false;
    }
    
    if(empty($image))
    {
        $imageError = 'Ce champ na peut pas être vide!';
        $isSucces = false;
    }
    else 
    {
        $isUploadSucces = true;
        if( $imageExtension != "jpg" &&  $imageExtension != "png" &&  $imageExtension != "jpeg" &&  $imageExtension != "gif")
        {
            $imageError = "Les fichiers autorisés sont: .jpg, .jpeg, .png, .gif ";
            $isUploadSucces = false;
            
        }
        if(file_exists($imagePath))
        {
             $imageError = "Le fichier existe déjà";
             $isUploadSucces = false;
        }
        if($_FILES["image"]["size"] > 20000)
        {
            $imageError = "Le fichier ne doit pas depasser les 200KB";
            $isUploadSucces = false;
        }
        if($isUploadSucces)
        {
            if(!move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath))
            {
                $imageError = "Il y a eu une erreur lors de l'upload";
                 $isUploadSucces = false;
            }
        }
    }
    
    if( $isSucces &&  $isUploadSucces )
    {
        $db = Database::connect();
        $statement = $db->prepare("INSERT INTO items (name, description, price, category, image) VALUES(?,?,?,?,?)");
        $statement->execute(array($name, $description, $price, $category, $image));
        Database::disconnect();
        header("location: index.php");
    }
}


function checkInput($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>PEJIN'I NJAKA</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" >
   <link rel="stylesheet" href="style.css">
    <link href="http://fonts.googleapis.com/css?family=Holtwood+One+SC" rel ="stylesheet" type="text/css">
</head>
    
<body>
 <h1 class = "text-logo"><span class = "glyphicon glyphicon-cutlery"></span> Burger Code <span class = "glyphicon glyphicon-cutlery"></span> </h1>
<div class="container admin">
    <div class="row">


    <h1><strong>Ajouter un item</strong></h1>
    <br>
    <form class="form" role = "form" action="insert.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label for="name">Nom:</label>
          <input type="text" class="form-control" id="name" name="name" placeholder="Nom" value="<?php echo $name;?>">
          <span class="help-inline"><?php echo $nameError;?></span>
        </div>
        
        <div class="form-group">
          <label for="description">Description:</label>
          <input type="text" class="form-control" id="description" name="description" placeholder="Description" value="<?php echo $description;?>">
          <span class="help-inline"><?php echo $descriptionError;?></span>
        </div>
        
        <div class="form-group">
          <label for="price">Prix (en €):</label>
          <input type="number" step="0.01" class="form-control" id="price" name="price" placeholder="Prix" value="<?php echo $price;?>">
          <span class="help-inline"><?php echo $priceError;?></span>
        </div>
        
        <div class="form-group">
          <label for="category">Catégories:</label>
          <select class="form-control" id="category" name="category">
              <?php
               $db = Database::connect();
               foreach($db->query('SELECT*FROM categories') as $row)
               {
                  echo '<option value="' . $row['id'] . '">' . $row['name'] . '</option>';
               }
              Database::disconnect();
              ?>
          </select>
          <span class="help-inline"><?php echo $categoryError;?></span>
        </div>
        
        <div class="form-group">
          <label for="image">Selectionner une image:</label>
          <input type="file" id="image" name="image">
          <span class="help-inline"><?php echo $imageError;?></span>
        </div>
   
    
    <div class="form-actions">
        <button type="submit" class="btn btn-succes"><span class="glyphicon glyphicon-pencil"></span>Ajouter</button>
        <a class="btn btn-primary" href="index.php"><span class="glyphicon glyphicon-arrow-left"></span>Retour</a>
    </div>
       
  </form>
</div>
 
   
    
  </div>
 </body>    
</html>