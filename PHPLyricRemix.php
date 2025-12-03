<?php
$title = "Die On This Hill";
$artist = "Sienna Spiro";
$album = "Single Release";

$introCount = 1;
$verseCount = 2;
$chorusCount = 3;

$nouns = ["day", "night", "words", "hill", "life", "book"];
$verbs = ["stay", "need", "care", "matter", "leave", "take", "see", "wish"];
$adjectives = ["stubborn", "patient", "blind"];

$intro = [
    "Got me to {$verbs[0]}, said that you {$verbs[1]} me.",
    "Stop 'cause these {$nouns[2]} don't have a meaning.",
    "No, they don't, at least not to me."
];
$introString = implode(" ", $intro);

$firstVerse = [
    "There'll be a {$nouns[0]} I'll be more creative.",
    "A poetic way to say I'm not leaving.",
    "To the world, not to your face, hm.",
    "I'll {$verbs[5]} my pride, stand here for you.",
    "No, I'm not {$adjectives[2]}, just seeing it through.",
    "You {$verbs[5]} my {$nouns[4]} just for the thrill.",
    "I'll {$verbs[5]} tonight and die on this {$nouns[3]}.",
    "I always will."
];
$fvString = implode(" ", $firstVerse);

$secondVerse = [
    "I know that I look {$adjectives[0]} and {$adjectives[1]}.",
    "But you wrote the {$nouns[5]}, I just took a page out.",
    "To be loved, to be loved and nothing more.",
    "And you kept your word, do you want a medal?",
    "The way that someone leaves this world is all just levels.",
    "Tell me now, oh tell me now.",
    "I'll {$verbs[5]} my pride, stand here for you.",
    "No, I'm not {$adjectives[2]}, just seeing it through.",
    "You {$verbs[5]} my {$nouns[4]} just for the thrill.",
    "I'll {$verbs[5]} tonight and die on this {$nouns[3]}.",
    "I always will."
];
$svString = implode(" ", $secondVerse);

$chorus = [
    "I'll be here the whole {$nouns[1]}.",
    "I'll be here 'cause I {$verbs[2]}.",
    "Yeah, I know you don't {$verbs[2]}.",
    "I know nothing could {$verbs[3]}.",
    "God, I {$verbs[7]} something mattered to you."
];
$chorusString = implode(" ", $chorus);

$finalChorus = [
    "I'll {$verbs[5]} my pride, stand here for you.",
    "No, I'm not {$adjectives[2]}, just seeing it through.",
    "You {$verbs[5]} my {$nouns[4]} just for the thrill.",
    "Well, I'll {$verbs[5]} tonight and die on this {$nouns[3]}.",
    "I always, always, I always will."
];
$finalChorusString = implode(" ", $finalChorus);

$lineCount = $introCount + $verseCount + $chorusCount;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sienna Spiro - Die On This Hill</title>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Crimson+Text:wght@400;600&family=Poppins:wght@300;400&display=swap');

    body {
        margin: 0;
        padding: 40px 0;
        background: linear-gradient(135deg, #ffd6e8, #f6e1ff, #ffe9f2);
        background-size: 400% 400%;
        animation: gradientFlow 14s ease infinite;
        font-family: 'Crimson Text', serif;
        display: flex;
        justify-content: center;
    }

    @keyframes gradientFlow {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .card {
        width: 90%;
        max-width: 720px;
        padding: 45px;
        border-radius: 25px;
        background: rgba(255, 255, 255, 0.45);
        backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        text-align: center;
        animation: fadeIn 1.2s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    img {
        width: 160px;
        height: 160px;
        object-fit: cover;
        border-radius: 20px;
        margin-bottom: 18px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.25);
    }

    h1 {
        font-size: 34px;
        margin: 12px 0 0 0;
        color: #a23e6e;
        letter-spacing: 0.5px;
    }

    h3 {
        font-family: 'Poppins', sans-serif;
        font-weight: 300;
        font-size: 18px;
        margin: 4px 0 2px;
        color: #864463;
    }

    .section-title {
        margin-top: 40px;
        font-size: 20px;
        font-weight: 600;
        color: #b8447c;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    p {
        margin: 14px 0;
        line-height: 1.75;
        color: #5c3a4d;
        font-size: 17px;
        padding: 0 12px;
    }

    .footer {
        margin-top: 40px;
        font-family: 'Poppins', sans-serif;
        font-size: 15px;
        color: #7a3c5b;
        opacity: 0.85;
    }
</style>
</head>

<body>

<div class="card">

    <img src="sienna.jfif">

    <h1><?= $title ?></h1>
    <h3><?= $artist ?></h3>
    <h3><?= $album ?></h3>

    <p><?= $introString ?></p>

    <p><?= $fvString ?></p>

    <p><?= $svString ?></p>

    <p><?= $chorusString ?></p>

    <p><?= $finalChorusString ?></p>

    <div class="footer">
        Dayrit, Dhalenzhei Anne C.<br>
        WD-201
    </div>

</div>

</body>
</html>
