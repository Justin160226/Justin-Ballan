<?php

//strings
$title = "Weak";
$artist = "Micheal Pangilinan";
$mood = "In love";

//counting the sections of the lyrics
$verseCount = 2;
$prechorusCount = 2;
$chorus = 2;
$outro = 1;

//arrays of the variables in the songs
$nouns = ["it", "me", "way", "whatever", "feeling", "heart", "thoughts", "mind", "cause", "cure", "knees", "control", "something", "daze", "phase", "side", "pride", "love", "feet", "condition", "alone"];
$vers = ["know", "done", "caused", "act", "do", "understand", "starts", "beating", "can't figure out", "get", "can hardly speak", "lose", "takes over", "swallow", "knocks", "explain", "makes", "try", "fight", "keeps", "holding", "fading"];

$verse1 = "I don't know what it is that you've done to me
But it's caused me to act in such a crazy way
Whatever it is that you do when you do what you're doing
It's a feeling that I don't understand
";

$prechorus = "'Cause my heart starts beating triple time
With thoughts of loving you on my mind
I can't figure out just what to do
When the cause and cure is you, you, ohh";

$chorus = "I get so weak in the knees, I can hardly speak
I lose all control and something takes over me
In a daze and it's so amazing
It's not a phase, I want you to stay with me
By my side, I swallow my pride
Your love is so sweet
It knocks me right off of my feet
Can't explain why your loving makes me weak";

$verse2 = "Time after time, after time I try to fight it
But your love is strong, it keeps on holding on
Resistance is down when you're around, cries fading
In my condition, I don't want to be alone";

$prechorus = "'Cause my heart starts beating triple time
With thoughts of loving you on my mind
I can't figure out just what to do
When the cause and cure is you";

$chorus = "I get so weak in the knees, I can hardly speak
I lose all control and something takes over me
In a daze and it's so amazing
It's not a phase, I want you to stay with me
By my side, I swallow my pride
Your love is so sweet
It knocks me right off of my feet
Can't explain why your loving makes me weak";

$outro = "Can't explain why your loving makes me weak";

?>
<!-- the design and coding for the website -->
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Weak - Michael Pangilinan</title>

<style>
    body {
        font-family: "Poppins", Arial, sans-serif;
        background: #f7f2f9;
        margin: 0;
        padding: 0;
        line-height: 1.7;
        color: #333;
    }

    .container {
        max-width: 800px;
        background: #f7f2f9;
        margin: 40px auto;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        border-radius: 10px;
    }

    .title-section {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
    }

    .img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        margin-right: 20px;
        object-fit: cover;
    }

    .title-text {
        text-align: center;
    }

    h1 {
        text-align: center;
        color: rgb(189, 125, 43);
        margin-bottom: 0;
        font-size: 2.3rem;
    }

    h3 {
        text-align: center;
        color: rgb(201, 96, 10);
        margin-top: 5px;
        font-weight: 500;
    }

    .section-title {
        margin-top: 25px;
        font-size: 1.2rem;
        font-weight: bold;
        color: rgb(207, 96, 22);
        border-left: 5px solid rgb(165, 12, 12);
        padding-left: 10px;
    }

    .lyrics {
        white-space: pre-line; 
        margin-bottom: 20px;
        font-size: 1.05rem;
    }

    .chorus {
        background: rgb(145, 142, 151);
        padding: 15px;
        border-radius: 8px;
        border-left: 4px solid #a35ec4;
    }
</style>
</head>

<body>

<div class="container">

    <div class="title-section">
        <img src="https://images.genius.com/e77257dd8edfe56945bcee7c4665ee76.640x640x1.jpg" alt="PHOTO OF MICHEAL" class="img">
        <div class="title-text">
            <h1>Weak</h1>
            <h3>Michael Pangilinan</h3>
        </div>
    </div>

    <h2>Song mood: <?php echo $mood; ?></h2>

    <!-- verse1 -->
    <div class="section-title">Verse 1</div>
    <div class="lyrics">
    <p><?php echo $verse1; ?></p>
    </div>

    <!-- prechorus -->
    <div class="section-title">Pre-Chorus</div>
    <div class="lyrics">
    <p><?php echo $prechorus; ?></p>
    </div>

    <!-- chorus -->
    <div class="section-title">Chorus</div>
    <div class="lyrics chorus">
    <p><?php echo $chorus; ?></p>
    </div>

    <!-- verse2 -->
    <div class="section-title">Verse 2</div>
    <div class="lyrics">
    <p><?php echo $verse2; ?></p>
    </div>

    <!-- prechorus -->
    <div class="section-title">Pre-Chorus</div>
    <div class="lyrics">
    <p><?php echo $prechorus; ?></p>
    </div>

    <!-- chorus -->
    <div class="section-title">Chorus</div>
    <div class="lyrics chorus">
    <p><?php echo $chorus; ?></p>
    </div>

    <!-- outro -->
    <div class="section-title">Outro</div>
    <div class="lyrics">
    <p><?php echo $outro; ?></p>
    </div>

</div>

</body>
</html>