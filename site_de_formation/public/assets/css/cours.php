<?php
include "../includes/auth.php";
include "../config/database.php";

$user = $pdo->query("SELECT premium FROM users WHERE id=".$_SESSION['user_id'])->fetch();
$cours = $pdo->query("SELECT * FROM cours")->fetchAll();

foreach ($cours as $c) {
    if ($c['type'] == 'premium' && !$user['premium']) {
        echo "<p>{$c['titre']} 🔒</p>";
    } else {
        echo "<a href='view.php?id={$c['id']}'>{$c['titre']}</a><br>";
    }
}




<button class="btn btn-success"
        data-toggle="modal"
        data-target="#paymentModal">
    Commander
</button>


<!-- PAYMENT POPUP -->
<div class="modal fade" id="paymentModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Paiement formation Premium</h4>
      </div>

      <div class="modal-body">

        <form id="paymentForm">

          <div class="form-group">
            <label>Nom complet</label>
            <input type="text" name="nom" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Téléphone</label>
            <input type="text" name="telephone" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Mode de paiement</label>
            <select name="mode" class="form-control" required>
              <option value="">-- Choisir --</option>
              <option value="MVola">MVola</option>
              <option value="AirtelMoney">Airtel Money</option>
              <option value="OrangeMoney">Orange Money</option>
            </select>
          </div>

          <input type="hidden" name="montant" value="50000">

          <button type="submit" class="btn btn-primary">
            Valider le paiement
          </button>

        </form>

        <div id="paymentMessage" style="margin-top:15px;"></div>

      </div>

    </div>
  </div>
</div>
