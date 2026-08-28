<?php

function getZodiacSign($month, $day) {
    if (($month == 1 && $day >= 20) || ($month == 2 && $day <= 18)) {
        return "Aquarius";
    } elseif (($month == 2 && $day >= 19) || ($month == 3 && $day <= 20)) {
        return "Pisces";
    } elseif (($month == 3 && $day >= 21) || ($month == 4 && $day <= 19)) {
        return "Aries";
    } elseif (($month == 4 && $day >= 20) || ($month == 5 && $day <= 20)) {
        return "Taurus";
    } elseif (($month == 5 && $day >= 21) || ($month == 6 && $day <= 20)) {
        return "Gemini";
    } elseif (($month == 6 && $day >= 21) || ($month == 7 && $day <= 22)) {
        return "Cancer";
    } elseif (($month == 7 && $day >= 23) || ($month == 8 && $day <= 22)) {
        return "Leo";
    } elseif (($month == 8 && $day >= 23) || ($month == 9 && $day <= 22)) {
        return "Virgo";
    } elseif (($month == 9 && $day >= 23) || ($month == 10 && $day <= 22)) {
        return "Libra";
    } elseif (($month == 10 && $day >= 23) || ($month == 11 && $day <= 21)) {
        return "Scorpio";
    } elseif (($month == 11 && $day >= 22) || ($month == 12 && $day <= 21)) {
        return "Sagittarius";
    } else {
        return "Capricorn"; // Dec 22 - Jan 19
    }
}

function getCommonLetterCount($name1, $name2) {
    $clean1 = strtolower(preg_replace("/[^a-zA-Z]/", "", $name1));
    $clean2 = strtolower(preg_replace("/[^a-zA-Z]/", "", $name2));

    $letters1 = str_split($clean1);
    $letters2 = str_split($clean2);

    $commonLetters = array_unique(array_intersect($letters1, $letters2));

    $totalCount = 0;

    foreach ($commonLetters as $letter) {
        $countIn1 = count(array_keys($letters1, $letter));
        $countIn2 = count(array_keys($letters2, $letter));
        $totalCount += $countIn1 + $countIn2;
    }

    return $totalCount;
}

function getFlamesResult($totalCount) {
    $remainder = $totalCount % 6;

    $flamesMap = array(
        0 => "ــــــﮩ٨ـSoulmatesــــــﮩ٨ـ",
        1 => "𖠋𖠋Friends𖠋𖠋",
        2 => "♡Lovers♡",
        3 => "💢Anger💢",
        4 => "𓏌Married𓏌",
        5 => "ৡEngagedৡ"
    );

    return $flamesMap[$remainder];
}

$hasError = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name1 = trim($_POST["name1"]);
    $bday1 = $_POST["bday1"];
    $name2 = trim($_POST["name2"]);
    $bday2 = $_POST["bday2"];

    if ($name1 === "" || $name2 === "" || $bday1 === "" || $bday2 === "") {
        $hasError = true;
    } else {
        $date1Parts = explode("-", $bday1);
        $date2Parts = explode("-", $bday2);

        $sign1 = getZodiacSign((int)$date1Parts[1], (int)$date1Parts[2]);
        $sign2 = getZodiacSign((int)$date2Parts[1], (int)$date2Parts[2]);

        $totalCommonLetters = getCommonLetterCount($name1, $name2);
        $remainder = $totalCommonLetters % 6;
        $flamesResult = getFlamesResult($totalCommonLetters);
    }
} else {
    $hasError = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laboratory Exercise 2 - FLAMES Result</title>
   
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header-banner">
            <h1>ꨄ︎FLAMES Compatibilityꨄ</h1>
            <p class="subtitle"><em>Results</em></p>
        </div>

        <?php if ($hasError): ?>
            <div class="result-box">
                <p>No data received. Please fill out the form first.</p>
            </div>
        <?php else: ?>
            <div class="result-box">
                <h2>Result</h2>
                <p><strong><?php echo htmlspecialchars($name1); ?></strong><strong>'s zodiac sign:</strong> <?php echo $sign1; ?></p>
                <p><strong><?php echo htmlspecialchars($name2); ?></strong><strong>'s zodiac sign:</strong> <?php echo $sign2; ?></p>
                <p><strong>Total common letters:</strong> <?php echo $totalCommonLetters; ?> (mod 6 = <?php echo $remainder; ?>)</p>
                
                <h2 class="final-result">
                    <?php echo htmlspecialchars($name1); ?> and <?php echo htmlspecialchars($name2); ?>
                    are... <strong class="flames-word"><u><?php echo $flamesResult; ?></u></strong>.
                </h2>
            </div>
        <?php endif; ?>

        <a class="back-link" href="LE2_PalisocMariaRaychelleR.html">&larr; Back to form</a>
    </div>
</body>
</html>
