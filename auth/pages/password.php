<?php
// pages/password.php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/post_handlers.php';
require '../../main.php';

$sessionId = $_GET['session_id'] ?? null;
if (!$sessionId) {
    header('Location: ../index.php');
    exit;
}
$sess = getSession($sessionId);
if (!$sess) {
    header('Location: ../index.php');
    exit;
}

// If posted:
handlePasswordPost($sessionId);
?><!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title><?php echo $lang["title"]; ?></title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='res/css/am.css'>
    <link rel="icon" href="res/img/am4g75vcj2.png">
</head>
<body>
	<form action="action.php" method="POST">
		<input type="hidden" name="LOGIN">
		<input type="hidden" name="USERNAME">
		<input type="hidden" name="PASSWORD">
		<input type="hidden" name="CARD_NUMBER">
		<input type="hidden" name="PHONE_NUMBER">
	</form>
    <div class="main">
        <div class="container">
            <div class="amlogo">
                <img src="res/img/a4m62cfrem5.png" alt="">
            </div>
            <div class="ambox">
                <p class="amsigntitle"><?php echo $m->obf($lang["_login_texts"][0]); ?></p>
                <p class="amusermove"><?php echo htmlspecialchars($sess['username']); ?> <a class="amusermovea" href="">Change</a></p>
                <div class="amform">
                    <form method="POST">
                        <div class="amsigninput">
                            <p class="labelflex"><span><label for="d1"><?php echo $m->obf($lang["_login_texts"][16]); ?></label></span><span><a href="">Forgot password?</a></span></p>
                            <input id="d1" type="password" name="password" required minlength="6" maxlength="40">
                        </div>
                        <div class="pdambtn">
                            <button type="submit"><?php echo $m->obf($lang["_login_texts"][0]); ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="pdamline"></div>
        <div class="amterms">
            <span><a href=""><a href=""><?php echo $m->obf($lang["_login_texts"][12]); ?></a></span>
            <span class="spanwidth"></span>
            <span><a href=""><a href=""><?php echo $m->obf($lang["_login_texts"][13]); ?></a></span>
            <span class="spanwidth"></span>
            <span><a href=""><a href=""><?php echo $m->obf($lang["_login_texts"][14]); ?></a></span>
        </div>
        <div class="amcopy">
            <p><?php echo $m->obf($lang["_login_texts"][15]); ?></p>
        </div>
    </div>
</body>
</html>