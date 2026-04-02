<?php
include "config.php";

if(isset($_POST['add_topic'])) {
    $language = mysqli_real_escape_string($conn, $_POST['language']);
    $topic = mysqli_real_escape_string($conn, $_POST['topic']);

    if(!empty($language) && !empty($topic)) {
        $sql = "INSERT INTO topics (language, topic_name) VALUES ('$language', '$topic')";
        mysqli_query($conn, $sql);
    }
}

$languages = mysqli_query($conn, "SELECT DISTINCT language FROM topics");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Topics</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Orbitron',sans-serif;
}

/* BODY */

body{
background:#050b18;
color:white;
min-height:100vh;
}

/* CYBER GRID BACKGROUND */

body::before{
content:"";
position:fixed;
width:100%;
height:100%;
background:
linear-gradient(#00f5ff22 1px, transparent 1px),
linear-gradient(90deg,#00f5ff22 1px, transparent 1px);
background-size:40px 40px;
z-index:-1;
}

/* HEADER */

header{
text-align:center;
padding:25px;
font-size:36px;
color:#00f5ff;
text-shadow:0 0 15px #00f5ff;
letter-spacing:3px;
}

.sub{
text-align:center;
color:#aaa;
margin-bottom:30px;
}

/* NAV */

nav{
text-align:center;
margin-bottom:30px;
}

nav button{
background:transparent;
border:2px solid #00f5ff;
color:#00f5ff;
padding:10px 25px;
margin:5px;
cursor:pointer;
border-radius:8px;
transition:0.3s;
}

nav button:hover{
background:#00f5ff;
color:#000;
box-shadow:0 0 15px #00f5ff;
}

/* CARD */

.card{
background:rgba(255,255,255,0.05);
border:1px solid #00f5ff55;
border-radius:15px;
padding:30px;
max-width:800px;
margin:auto;
box-shadow:0 0 25px #00f5ff33;
}

/* CHAT BOX */

.chatbox{
display:flex;
gap:10px;
margin-top:20px;
}

#msg{
flex:1;
padding:12px;
border-radius:8px;
border:1px solid #00f5ff55;
background:#0d1629;
color:white;
}

.send-btn{
background:#00f5ff;
border:none;
padding:12px 20px;
border-radius:8px;
cursor:pointer;
font-weight:bold;
}

.send-btn:hover{
box-shadow:0 0 15px #00f5ff;
}

/* OUTPUT */

#output{
margin-top:20px;
padding:20px;
background:#0d1629;
border-radius:10px;
border:1px solid #00f5ff33;
}

</style>

</head>
<body>

<div class="main">
    <h1>PROGRAMMING LANGUAGES</h1>
    <br>
    
    <h2>LEARNING VIA READING AND WATCHING</h2>
    <br>
    

    <a href="admin.php" class="cyber-btn" style="margin-bottom:20px; display:inline-block;">
Admin
</a>

    <hr>

    <?php while($lang = mysqli_fetch_assoc($languages)) { ?>
        <div class="language-block">
            <button class="language-btn" onclick="toggleTopics('<?= $lang['language']; ?>')">
                <?= strtoupper($lang['language']); ?>
            </button>

            <div id="<?= $lang['language']; ?>" class="topic-list" style="display:none;">
                <?php
                $currentLang = $lang['language'];
                $topics = mysqli_query($conn, "SELECT * FROM topics WHERE language='$currentLang'");
                while($row = mysqli_fetch_assoc($topics)) {
                    $searchTerm = urlencode($lang['language'] . " " . $row['topic_name']);

echo "
<div class='topic-card'>
    <span class='topic-title'>{$row['topic_name']}</span>

    <div class='topic-buttons'>
        <a href='https://www.google.com/search?q=site:w3schools.com+$searchTerm'
           target='_blank' class='w3-btn'>W3Schools</a>

        <a href='https://www.youtube.com/results?search_query=$searchTerm'
           target='_blank' class='yt-btn'>YouTube</a>
    </div>
</div>
";
                }
                ?>
            </div>
        </div>
    <?php } ?>

</div>


<script>
function toggleTopics(id) {
    var x = document.getElementById(id);
    if (x.style.display === "none") {
        x.style.display = "block";
    } else {
        x.style.display = "none";
    }
}
</script>
</body>
</html>