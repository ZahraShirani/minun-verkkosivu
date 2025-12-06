<?php
// contact.php – yhteydenottolomake, tallennus tiedostoon
$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["Nimi"] ?? "");
    $address = trim($_POST["Osoite"] ?? "");
    $phone = trim($_POST["Puhelin_numero"] ?? "");
    $email = trim($_POST["Sahkoposti"] ?? "");
    $msg = trim($_POST["Viesti"] ?? "");

    if ($name && $address && $phone && $email && $msg) {
        $line = "-----\n" . date("Y-m-d H:i") . "\n" .
                "Nimi: $name\n" .
                "Osoite: $address\n" .
                "Puhelin: $phone\n" .
                "Sähköposti: $email\n" .
                "Viesti: $msg\n";
        file_put_contents("contact_messages.txt", $line . "\n", FILE_APPEND | LOCK_EX);
        $message = "Kiitos viestistäsi! Tiedot tallennettiin.";
    } else {
        $message = "Täytä kaikki kentät.";
    }
}
include 'header_z.php';
?>

<h1>Yhteystiedot</h1>
<p>Voit lähettää minulle viestin alla olevalla lomakkeella.</p>

<?php if ($message): ?>
<div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<form method="post" action="contact.php">
    <div class="form-group">
        Nimi: <input type="text" class="form-control" name="Nimi" required>
    </div>
    <div class="form-group">
        Osoite: <input type="text" class="form-control" name="Osoite" required>
    </div>
    <div class="form-group">
        Puhelin numero: <input type="text" class="form-control" name="Puhelin_numero" required>
    </div>
    <div class="form-group">
        Sähköposti: <input type="email" class="form-control" name="Sahkoposti" required>
    </div>
    <div class="form-group">
        Viesti: <textarea class="form-control" name="Viesti" rows="4" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Lähetä</button>
</form>

<?php include 'footer_z.php'; ?>
