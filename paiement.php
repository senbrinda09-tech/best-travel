<?php
// Récupère TOUT depuis reservation.php
$depart = $_POST['depart']?? '';
$destination = $_POST['destination']?? '';
$date = $_POST['date']?? '';
$passagers = $_POST['passagers']?? 1;
$classe = $_POST['classe']?? 'standard';
$prix_unitaire = $_POST['prix_unitaire']?? 0;
$total = $_POST['total']?? 0;

// INFOS CLIENT
$nom = $_POST['nom']?? '';
$telephone = $_POST['telephone']?? '';
$email = $_POST['email']?? '';
$cni = $_POST['cni']?? '';
$mode = $_POST['mode_paiement']?? 'agence';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Paiement - Best Voyage</title>
<style>
body{font-family:Arial;background:#f5f5f5;padding:20px}
.card{max-width:500px;margin:auto;background:white;padding:30px;border-radius:10px}
h2{color:#2563eb;text-align:center}
label{display:block;margin-top:15px;font-weight:bold}
input,select{width:100%;padding:10px;margin-top:5px;border:1px solid #ddd;border-radius:6px;box-sizing:border-box}
button{width:100%;padding:14px;margin-top:20px;background:#28a745;color:white;border:none;border-radius:8px;font-size:16px;font-weight:bold;cursor:pointer}
</style>
</head>
<body>
<div class="card">
<h2>💳 Mode de paiement</h2>
<p><b>Montant à payer :</b> <?= number_format($total,0,',',' ')?> FCFA</p>

<form action="confirmation.php" method="POST">
  <!-- Renvoie toutes les infos voyage -->
  <input type="hidden" name="depart" value="<?= htmlspecialchars($depart)?>">
  <input type="hidden" name="destination" value="<?= htmlspecialchars($destination)?>">
  <input type="hidden" name="date" value="<?= $date?>">
  <input type="hidden" name="passagers" value="<?= $passagers?>">
  <input type="hidden" name="classe" value="<?= $classe?>">
  <input type="hidden" name="prix_unitaire" value="<?= $prix_unitaire?>">
  <input type="hidden" name="total" value="<?= $total?>">
  
  <!-- Renvoie toutes les infos client -->
  <input type="hidden" name="nom" value="<?= htmlspecialchars($nom)?>">
  <input type="hidden" name="telephone" value="<?= htmlspecialchars($telephone)?>">
  <input type="hidden" name="email" value="<?= htmlspecialchars($email)?>">
  <input type="hidden" name="cni" value="<?= htmlspecialchars($cni)?>">
  <input type="hidden" name="mode_paiement" value="<?= $mode?>">

  <label>Mode de paiement *</label>
  <select name="mode_paiement" required>
    <option value="agence">💵 Payer à l'agence</option>
    <option value="momo">📱 Mobile Money</option>
    <option value="OM">🧾 Orange Money</option>
  </select> 
  <label id="label_numero" style="display:none">Votre numéro MoMo *</label>
  <input type="tel" name="numero" id="input_numero" style="display:none" placeholder="Ex: 6XX XX">

  <button type="submit">Confirmer la réservation →</button>
</form>
</div>

<script>
document.querySelector('select[name="mode_paiement"]').onchange = function() {
  let show = this.value == 'momo' || this.value == 'OM';
  document.getElementById('label_numero').style.display = show ? 'block' : 'none';
  document.getElementById('input_numero').style.display = show ? 'block' : 'none';
  document.getElementById('input_numero').required = show;
}
</script>
</body>
</html>