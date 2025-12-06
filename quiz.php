<?php

$saveMessage = ""; // Iused this to store messages like “Score saved!” (just a small message thing)
$score = null; // This means that the score is unknown. I put null so php knows later if quiz already submitted.



    // Questions + correct answers
    // I put them here because easier for me to see everything together
$questions = [
 1 => "Mikä on ihmiskehon suurin elin?",
2 => "Kuinka monta minuuttia sinun tulisi liikkua päivässä?",
  3 => "Mikä ravintoryhmä antaa eniten energiaa?",
4 => "Mikä seuraavista on sydän- ja verisuonitaudin riskitekijä?",
 5 => "Kuinka paljon vettä tulisi juoda päivässä?",
6 => "Mikä auttaa alentamaan verenpainetta?",
 7 => "Mitä vitamiinia saa auringosta?",
  8 => "Mikä on terveellinen välipala?",
9 => "Kuinka paljon aikuisen tulisi nukkua?",
10 => "Mikä näistä on lihaskuntoharjoitus?"
];

$correctAnswers = [
1 => "Iho",
2 => "30 minuuttia",
3 => "Hiilihydraatit",
4 => "Kohonnut verenpaine",
5 => "1,5–2 litraa",
6 => "Liikunta",
7 => "D-vitamiini",
8 => "Hedelmä",
9 => "7–9 tuntia",
10 => "Kyykyt"
];

// questions + options (so these are what show on the page)
$answers = [
1 => ["Iho", "Maksa", "Aivot"],
 2 => ["10 minuuttia", "30 minuuttia", "2 tuntia"],
  3 => ["Hiilihydraatit", "Proteiinit", "Rasvat"],
4 => ["Kohonnut verenpaine", "Hyvä uni", "Säännöllinen liikunta"],
5 => ["1,5–2 litraa", "5 litraa", "0,5 litraa"],
6 => ["Liikunta", "Sokeri", "Stressi"],
7 => ["D-vitamiini", "K-vitamiini", "B12"],
8 => ["Hedelmä", "Suklaapatukka", "Sipsit"],
9 => ["7–9 tuntia", "3 tuntia", "12 tuntia"],
10 => ["Kyykyt", "Television katselu", "Istuminen"]
];

    // Check answers Only grade when answers are submitted, not when saving nickname!

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit_quiz"]) && empty($_POST["nickname"])) {

    $score = 0; // start score with zero
foreach ($correctAnswers as $num => $correct) { 
    // num is question number, correct is the right answer, the letter q with a counter variable ($num) to process all questions dynamically not to write q1, q2,..
    if (isset($_POST["q$num"]) && $_POST["q$num"] === $correct) {
        $score++;   // add 1 point if correct
    }
} 
    }
//therefore, if user picks correct answer, score++, nothing fancy.

    // Save score IF nickname is given
    // Save score
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save_score"])) {

        if (isset($_POST["score"])){
            $score=(int)$_POST["score"];
        }
        
        if(!empty($_POST["nickname"]) && $score !== null){
 $nickname = trim($_POST["nickname"]);
 $line = date("Y-m-d H:i") . " - " . $nickname . ": " . $score . "/10" . PHP_EOL;
 if (file_put_contents("quiz_results.txt", $line, FILE_APPEND | LOCK_EX)==false){
 $saveMessage = "Virhe: tulosta ei voitu tallentaa tiedostoon!";
 }
else {
     $saveMessage = "Tulos tallennettu!";
}
    } else {
        $saveMessage = "Kirjoita nimimerkki tallentaaksesi tuloksen.";
    }
}



include 'header_z.php'; // I include header so page looks same as rest
?>

<h1>Tietovisa</h1>

<?php
// If quiz graded already, show results instead of form
if ($score !== null):
?>

<h2>Tuloksesi: <?php echo $score; ?>/10</h2>

<?php
// Some texts depending on how well you did :)
if ($score >= 9) {
    echo "<p>Olet tietäjä!</p>";
} elseif ($score >= 6) {
    echo "<p>Voit vielä vähän kertailla tietoja.</p>";
} else {
    echo "<p>Kannattaa jatkaa lukemista.</p>";
}
?>

<hr> <!-- line separator -->

<h3>Vastaukset värikoodeilla</h3>
<!-- I used colors, green correct and red wrong. -->

<hr>

<?php foreach ($questions as $num => $text): ?> 
    <!-- loop through all questions (1–10) -->
    <h4><?php echo $num . ". " . $text; ?></h4>

    <?php foreach ($answers[$num] as $opt): ?>
        <?php
        // base style box
        $style = "padding:5px; display:block;";

        // correct answer = green
        if ($opt === $correctAnswers[$num]) {
            $style .= "background-color:#d4edda;";
        }

        // wrong but selected = red
        if (!empty($_POST["q$num"]) && $_POST["q$num"] === $opt && $opt !== $correctAnswers[$num]) {
            $style .= "background-color:#f8d7da;";
        }
        ?>

        <div style="<?php echo $style; ?>">
            <?php echo htmlspecialchars($opt); ?>
        </div>

    <?php endforeach; ?>

    <br> <!-- space between questions -->
<?php endforeach; ?>

<hr>

<!-- SAVE SCORE FORM -->
<form method="post" action="quiz.php">
    <label>Nimimerkki:</label>
    <input type="text" name="nickname" class="form-control" required>

    <!-- send score to saving logic -->
    <input type="hidden" name="score" value="<?php echo $score; ?>">

    <!-- tell PHP this is SAVE action -->
    <input type="hidden" name="save_score" value="1">

    <button type="submit" class="btn btn-primary" style="margin-top:10px;">
        Tallenna tulos
    </button>
</form>

<?php if ($saveMessage): ?> 
    <!-- show save message -->
    <p style="margin-top:10px; font-weight:bold;"><?php echo $saveMessage; ?></p>
<?php endif; ?>

<!-- redo quiz button -->
<a href="quiz.php" class="btn btn-success" style="margin-top:20px;">
    Tee visa uudelleen
</a>

<?php
include 'footer_z.php';
exit; // VERY important or the quiz form shows again under results
endif; // closes if ($score !== null)
?>

<!-- QUIZ FORM (only shown before submitting!) -->
<form method="post" action="quiz.php">

<?php
// Now show questions first time
foreach ($questions as $num => $text):
    echo "<h4>$num. $text</h4>";

    $opts = $answers[$num];
    shuffle($opts); // random order (little trick)

    foreach ($opts as $opt):
?>
        <label>
            <input type="radio" name="q<?php echo $num; ?>" 
                   value="<?php echo $opt; ?>" required>
            <?php echo $opt; ?>
        </label><br>
<?php
    endforeach;

    echo "<br>";
endforeach;
?>

<button type="submit" name="submit_quiz" class="btn btn-primary">
    Lähetä vastaukset
</button>
</form>

<?php include 'footer_z.php'; ?>
