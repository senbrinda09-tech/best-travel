<?php
// Récupère tout depuis resultat.php
$depart = $_POST['depart'];
$destination = $_POST['destination'];
$date = $_POST['date'];
$passagers = $_POST['passagers'];
$classe = $_POST['classe'];
$prix_unitaire = $_POST['prix_unitaire'];
$total = $prix_unitaire * $passagers;

// Nom joli pour affichage
$classe_nom = ($classe == 'vip') ? 'VIP ⭐' : 'Standard';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Réservation - Best Voyage</title>
  <style>
    body { font-family: Arial; padding: 30px; background: #f5f5f5; }
    .box { background: white; padding: 30px; border-radius: 12px; max-width: 500px; margin: auto; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    h1 { color: #2563eb; }
    .vip { color: #f59e0b; font-weight: bold; }
    .standard { color: #16a34a; font-weight: bold; }
    label { display: block; margin-top: 15px; font-weight: bold; color: #333; }
    input { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
    button { width: 100%; padding: 14px; margin-top: 20px; background: #2563eb; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; }
    button:hover { background: #1d4ed8; }
    hr { margin: 25px 0; border: none; border-top: 1px solid #eee; }
  </style>
</head>
<body>
  <div class="box">
    <h1>📋 Récapitulatif</h1>
    
    <p><b>Trajet :</b> <?= $depart ?> → <?= $destination ?></p>
    <p><b>Date :</b> <?= $date ?></p>
    <p><b>Passagers :</b> <?= $passagers ?></p>
    <p><b>Classe :</b> <span class="<?= $classe ?>"><?= $classe_nom ?></span></p>
    <p><b>Prix unitaire :</b> <?= number_format($prix_unitaire, 0, ',', ' ') ?> FCFA</p>
    <h2 style="color:#16a34a;">Total à payer : <?= number_format($total, 0, ',', ' ') ?> FCFA</h2>

    <hr>
    <h3>👤 Vos informations</h3>

    <!-- FORM QUI ENVOIE TOUT VERS PAIEMENT.PHP -->
    <form action="paiement.php" method="POST">
      <!-- Infos voyage en hidden -->
      <input type="hidden" name="depart" value="<?= htmlspecialchars($depart) ?>">
      <input type="hidden" name="destination" value="<?= htmlspecialchars($destination) ?>">
      <input type="hidden" name="date" value="<?= $date ?>">
      <input type="hidden" name="passagers" value="<?= $passagers ?>">
      <input type="hidden" name="classe" value="<?= $classe ?>">
      <input type="hidden" name="prix_unitaire" value="<?= $prix_unitaire ?>">
      <input type="hidden" name="total" value="<?= $total ?>">

      <!-- Infos client à remplir -->
      <label>Nom complet *</label>
      <input type="text" name="nom" placeholder="Ex: Brinda Nguema" required>

      <label>Numéro de téléphone *</label>
      <input type="tel" name="telephone" placeholder="Ex: 6XX XX" required>

      <label>Email *</label>
      <input type="email" name="email" placeholder="Ex: client@gmail.com" required>

      <label>Numéro CNI *</label>
      <input type="text" name="cni" placeholder="Ex: 123456789" required>

      <button type="submit">Continuer vers le paiement →</button>
    </form>
  </div>
</body>
</html>