<?php
$depart = $_POST['depart']?? '';
$destination = $_POST['destination']?? '';
$date = $_POST['date']?? '';
$passagers = (int)($_POST['passagers']?? 1);
$passagers = $passagers < 1? 1 : $passagers;

$prix_trajet = [
  'Douala-Bafang' => [5000, 8000],
  'Douala-Yaoundé' => [3000, 5000],
  'Douala-Bamenda' => [7000, 10000],
  'Douala-Bertoua' => [9000, 13000],
  'Yaoundé-Douala' => [3000, 5000],
  'Yaoundé-Bafang' => [4000, 7000],
  'Yaoundé-Bamenda' => [5000, 8000],
  'Yaoundé-Bertoua' => [4000, 7000],
  'Bafang-Douala' => [5000, 8000],
  'Bafang-Yaoundé' => [4000, 7000],
  'Bafang-Bamenda' => [6000, 9000],
  'Bafang-Bertoua' => [8000, 12000],
  'Bamenda-Douala' => [7000, 10000],
  'Bamenda-Yaoundé' => [5000, 8000],
  'Bamenda-Bafang' => [6000, 9000],
  'Bamenda-Bertoua' => [10000, 14000],
  'Bertoua-Douala' => [9000, 13000],
  'Bertoua-Yaoundé' => [4000, 7000],
  'Bertoua-Bafang' => [8000, 12000],
  'Bertoua-Bamenda' => [10000, 14000]
];

$trajet_key = $depart. '-'. $destination;
$prix_base = $prix_trajet[$trajet_key]?? [3000, 5000];
$prix_standard = $prix_base[0];
$prix_vip = $prix_base[1];
$prix_unitaire = $prix_standard;
$total = $prix_unitaire * $passagers;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Résultats - BEST VOYAGE</title>
<style>
body{font-family:Arial;background:#f5f5f5;padding:20px}
.card{max-width:500px;margin:auto;background:white;padding:30px;border-radius:10px}
h2{color:#007bff;text-align:center}
.info{margin:10px 0}
.prix{background:#e7f3ff;padding:20px;border-radius:8px;text-align:center;margin:20px 0}
#prix_affiche,#total_affiche{font-size:24px;font-weight:bold;color:#28a745}
select{width:100%;padding:10px;margin:10px 0}
button{width:100%;padding:12px;background:#28a745;color:white;border:none;border-radius:5px;font-size:16px;cursor:pointer}
button:hover{background:#218838}
</style>
</head>
<body>
<div class="card">
<h2>Trajet trouvé</h2>
<div class="info"><b>Départ:</b> <?= htmlspecialchars($depart)?></div>
<div class="info"><b>Destination:</b> <?= htmlspecialchars($destination)?></div>
<div class="info"><b>Date:</b> <?= htmlspecialchars($date)?></div>
<div class="info"><b>Passagers:</b> <?= $passagers?></div>

<div class="prix">
<p>Prix unitaire: <span id="prix_affiche"><?= $prix_unitaire?></span> FCFA</p>
<p>Total: <span id="total_affiche"><?= $total?></span> FCFA</p>
</div>

<form action="reservation.php" method="POST">
<input type="hidden" name="depart" value="<?= htmlspecialchars($depart)?>">
<input type="hidden" name="destination" value="<?= htmlspecialchars($destination)?>">
<input type="hidden" name="date" value="<?= htmlspecialchars($date)?>">
<input type="hidden" name="passagers" value="<?= $passagers?>">
<input type="hidden" name="prix_unitaire" id="prix_unitaire" value="<?= $prix_unitaire?>">
<input type="hidden" name="classe" id="classe_hidden" value="standard">

<label><b>Classe:</b></label>
<select name="classe" id="classe" onchange="updatePrix()">
<option value="standard">Standard - <?= $prix_standard?> FCFA</option>
<option value="vip">VIP - <?= $prix_vip?> FCFA</option>
</select>

<p><small>Horaires: 07h00 - 22h00</small></p>
<button type="submit">Réserver →</button>
</form>
</div>

<script>
let passagers = <?= $passagers?>;
let prixStandard = <?= $prix_standard?>;
let prixVip = <?= $prix_vip?>;
function updatePrix(){
  let prix = document.getElementById('classe').value === 'vip'? prixVip : prixStandard;
  document.getElementById('prix_unitaire').value = prix;
  document.getElementById('prix_affiche').innerText = prix;
  document.getElementById('total_affiche').innerText = prix * passagers;
  document.getElementById('classe_hidden').value = document.getElementById('classe').value;
}
</script>
</body>
</html>