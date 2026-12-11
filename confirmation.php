<?php
// Récupère toutes les infos envoyées par le formulaire
$code = $_POST['code'] ?? '';
$nom = $_POST['nom'] ?? '';
$telephone = $_POST['telephone'] ?? '';
$email = $_POST['email'] ?? '';
$cni = $_POST['cni'] ?? '';
$depart = $_POST['depart'] ?? '';
$destination = $_POST['destination'] ?? '';
$date_voyage = $_POST['date'] ?? $_POST['date_voyage'] ?? '';
$classe = $_POST['classe'] ?? '';
$passagers = $_POST['passagers'] ?? 1;
$prix_unitaire = $_POST['prix_unitaire'] ?? 0;
$total = $_POST['total'] ?? 0;
// VARIABLES POUR L'AFFICHAGE
$date = $date_voyage;
$classe_nom = $classe;
$date_heure = $date_voyage . ' ' . date("H:i");

// VARIABLES POUR LA BASE DE DONNEES
$mode = $_POST['mode_paiement'] ?? 'Non défini';
$total_affiche = number_format($total, 0, ',', ' ');
$numero_momo = $_POST['numero_momo'] ?? $_POST['numero'] ?? '';
$numero_mtn = $_POST['numero_mtn'] ?? '';
$numero_orange = $_POST['numero_orange'] ?? '';

$code_resa = "BV" . date('Ymd') . "-" . rand(100,999);

$conn = mysqli_connect("sql202.infinityfree.com",
    "if0_43476442",
    "Brinda237",
    "if0_43476442_bestvoyage_db");
if(!$conn){
    die("Erreur connexion: " . mysqli_connect_error());
}

$sql = "INSERT INTO reservations (code, nom, telephone, email, cni, depart, destination, date_voyage, classe, passagers, prix_unitaire, total, mode_paiement, numero_momo, date_reservation) 
VALUES ('$code_resa', '$nom', '$telephone', '$email', '$cni', '$depart', '$destination', '$date_voyage', '$classe', $passagers, $prix_unitaire, $total, '$mode', '$numero_momo', NOW())";

mysqli_query($conn, $sql);
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Confirmation - Best Voyage</title>
<style>
body{font-family:Arial;background:#e8f5e9;padding:20px}
.card{max-width:500px;margin:50px auto;background:white;padding:30px;border-radius:12px;box-shadow:0 4px 15px rgba(0,0,0,0.1)}
h1{color:#28a745;text-align:center;font-size:26px}
.code{font-size:22px;font-weight:bold;color:#007bff;background:#f0f8ff;padding:15px;border-radius:8px;margin:20px 0;text-align:center;letter-spacing:2px}
.info{background:#f8f9fa;padding:15px;border-radius:8px;margin:20px 0;line-height:2}
.client{background:#e3f2fd;border-left:4px solid #2196f3;padding:12px;margin:15px 0}
.paiement-box{background:#fff3cd;border-left:4px solid #ff9800;padding:12px;margin:15px 0}
.btn{padding:12px 25px;background:#007bff;color:white;text-decoration:none;border-radius:5px;display:inline-block;margin-top:15px}
</style>
</head>
<body>
<div class="card">
<h1>✅ Réservation confirmée !</h1>

<div class="code"><?= $code?></div>

<div class="info">
<p><b>Trajet:</b> <?= htmlspecialchars($depart)?> → <?= htmlspecialchars($destination)?></p>
<p><b>Date:</b> <?= htmlspecialchars($date)?></p>
<p><b>Classe:</b> <?= $classe_nom?></p>
<p><b>Passagers:</b> <?= $passagers?></p>
<p><b>Prix unitaire:</b> <?= number_format($prix_unitaire,0,',',' ')?> FCFA</p>
<p><b>Montant total:</b> <?= $total_affiche?> FCFA</p>
<p><b>Date/Heure :</b> <?= $date_heure?></p>
</div>

<div class="client">
<h3>👤 Vos informations</h3>
<p><b>Nom:</b> <?= htmlspecialchars($nom)?></p>
<p><b>Téléphone:</b> <?= htmlspecialchars($telephone)?></p>
<p><b>Email:</b> <?= htmlspecialchars($email)?></p>
<p><b>CNI:</b> <?= htmlspecialchars($cni)?></p>
</div>

<?php if($mode == 'agence'): ?>
<div class="paiement-box">
<b>💵 Paiement à l’agence</b><br>
Présente-toi 30min avant le départ avec ce code + ta CNI
</div>

<?php else: ?>
<div class="paiement-box">
<b>📱 Paiement Mobile Money</b><br>
1. Envoie <b><?= $total_affiche?> FCFA</b> sur :<br>
   📱 MTN MoMo : <b><?= $numero_mtn?></b><br>
   🧡 Orange Money : <b><?= $numero_orange?></b><br>
2. Motif : <?= $code?><br>
3. Numéro : <?= htmlspecialchars($telephone)?><br>
Après envoi, garde le message de confirmation
</div>
<?php endif; ?>

<p style="text-align:center;margin-top:20px">
<a href="index.html" class="btn">Nouvelle réservation</a>
</p>
</div>
</body>
</html>