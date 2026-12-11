<?php
//$conn = mysqli_connect("localhost", "root", "", "bestvoyage_db");
$conn = mysqli_connect(
    "sql202.infinityfree.com",
    "if0_43476442",
    "Brinda237",
    "if0_43476442_bestvoyage_db"
);
if(!$conn){
    die("❌ Erreur connexion : " . mysqli_connect_error());
}
echo "✅ PHP connecté à bestvoyage_db !";

// Test si la table existe
$result = mysqli_query($conn, "SELECT * FROM reservations");
if($result){
    echo " + Table 'reservations' trouvée !";
} else {
    echo " + Erreur table : " . mysqli_error($conn);
}
?>