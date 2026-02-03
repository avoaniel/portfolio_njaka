<form method="POST" enctype="multipart/form-data" action="upload.php">
  <input type="text" name="titre">
  <select name="type">
    <option value="free">Free</option>
    <option value="premium">Premium</option>
  </select>

  <select name="contenu_type">
    <option value="video">Vidéo</option>
    <option value="pdf">PDF</option>
  </select>

  <input type="file" name="fichier">
  <button>Ajouter</button>
</form>
