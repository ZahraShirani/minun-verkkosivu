<?php
// health.php – terveyssivu, BMI + liikuntapäiväkirja
$diaryMessage = "";
// I made yje diary message to Create a variable to store feedback messages

// For checking if the user submitted the form and if the field diary exists:
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["diary_submit"])) {
    $text = trim($_POST["diary"]); // In here we get the text the user wrote into the diary and the trim we use to remove the extra spaces.
    if ($text !== "") {
        $line = date("Y-m-d H:i") . " - " . $text . PHP_EOL; // creates a formatted line for saving the current date, time, diary text, line break
        file_put_contents("diary.txt", $line, FILE_APPEND | LOCK_EX); // These Opens diary.txt, appends the line at the end, LOCK_EX prevents file conflicts, saves the diary entry permanantly
        $diaryMessage = "Päiväkirjamerkintä tallennettu!";
    } else {
        $diaryMessage = "Kirjoita jokin liikuntasuoritus ennen tallentamista.";
    }
}

$bmiResult = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["bmi_submit"])) {

    $height = $_POST["height"] / 100; // convert cm → m
    $weight = $_POST["weight"];

    if ($height > 0 && $weight > 0) {
        $bmi = round($weight / ($height * $height), 1);
        $bmiResult = "BMI: " . $bmi;
    }
}

include 'header_z.php';
?>

<h1>Terveys</h1>

<h2>Verenpaine</h2>
<p><strong>Normaali verenpaine</strong> on noin alle 120/80 mmHg.</p>
<p>Kohonnut verenpaine lisää sydän- ja verisuonisairauksien riskiä. Verenpainetta voi laskea esimerkiksi:</p>
<ul>
  <li>Liikkumalla säännöllisesti</li>
  <li>Vähentämällä suolan ja alkoholin käyttöä</li>
  <li>Syömällä monipuolista ja terveellistä ruokaa</li>
  <li>Huolehtimalla unesta ja stressinhallinnasta</li>
</ul>

<h2>Ruokavalio</h2>
<ul>
  <li>Syö runsaasti vihanneksia, marjoja ja hedelmiä</li>
  <li>Suosi täysjyväviljaa valkoisen viljan sijaan</li>
  <li>Valitse pehmeitä rasvoja (kasviöljyt, pähkinät, kala)</li>
  <li>Vältä runsasta sokerin ja kovien rasvojen käyttöä</li>
</ul>

<h2>Liikunta eri tasoille</h2>
<h4>Aloittelija</h4>
<p>Lyhyet kävelylenkit 2–3 kertaa viikossa, kevyet venyttelyt ja arkiaskareiden lisääminen.</p>

<h4>Kuntoliikkuja</h4>
<p>Reipas kävely, juoksu, pyöräily tai uinti 3–5 kertaa viikossa, lisäksi lihaskuntoharjoittelua 1–2 kertaa viikossa.</p>

<h4>Urheilija</h4>
<p>Suunnitelmallinen harjoitusohjelma, jossa on sekä peruskuntoharjoittelua, intervalliharjoittelua että lihaskuntoa.</p>

<h2>Liikuntalajit (linkit uusiin välilehtiin)</h2>
<ul>
  <li><a href="https://www.swimming.org/" target="_blank">Uinti</a></li>
  <li><a href="https://worldathletics.org/" target="_blank">Juoksu ja yleisurheilu</a></li>
  <li><a href="https://www.uci.org/" target="_blank">Pyöräily</a></li>
</ul>

<h2>BMI-laskuri (PHP)</h2>

<form method="post" action="health.php"><!--action="health.php" means the same page will process the calculation.-->
    <div class="form-group"><!--I used div class="form-group" because it is a a Bootstrap class used to group form elements nicely.-->
        <label>Pituus (cm)</label>
        <input type="number" name="height" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Paino (kg)</label>
        <input type="number" name="weight" class="form-control" required>
    </div>

    <button type="submit" name="bmi_submit" class="btn btn-success">Laske BMI</button><!-- btn btn-succrss is a green Bootstrap button.-->
</form>

<?php if ($bmiResult): ?> <!-- so for calculation i used this PHP embedded in HTML.
  which means if the BMI is calculated show the result. It has bold style and spacing above it.
  This makes the result appear only after the user submits the form.-->

    <p style="margin-top:10px; font-weight:bold;"><?php echo $bmiResult; ?></p>
<?php endif; ?>

<h3>Kevyt kotitreeni (YouTube)</h3>

<div style="position:relative; width:100%; height:0; padding-bottom:56.25%; margin-bottom:20px;"><!-- I used embed-responsive because it 
  is a Bootstrap class that makes videos resize correctly and 16by9 means the video has widescreen proportions. and iframe because it loads the video
  Bootstrap didnt work and I replaced old Bootstrap embed code with modern responsive iframe-->
    <iframe 
            src="https://www.youtube.com/embed/KhfkYzUwYFk"
            style="position:absolute; top:0; left:0; width:100%; height:100%;"
            frameborder="0"
            allowfullscreen>
          </iframe>
</div>


<h2>Liikuntapäiväkirja</h2>

<?php if ($diaryMessage): ?>
<div class="alert alert-info"><?php echo htmlspecialchars($diaryMessage); ?></div>
<?php endif; ?>

<form method="post" action="health.php"><!--Sends diary entry to health.php.-->
  <div class="form-group">
    <label>Päivän liikunta</label>
    <textarea name="diary" class="form-control" rows="3" placeholder="Esim. 30 min kävely, 15 min venyttelyä"></textarea>
  </div> <!-- I used <textarea> because it allows multiple lines.-->
  <button type="submit" name="diary_submit" class="btn btn-primary">Tallenna merkintä</button>
</form>

<p style="margin-top:10px;"> <!--I used this because it Opens diary.txt in a new browser tab.
target="_blank" fulfills requirement:-->
<a href="diary.txt" target="_blank">Avaa koko liikuntapäiväkirja</a>
</p>

<?php include 'footer.php'; ?>
