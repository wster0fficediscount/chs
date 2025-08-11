<?php
// pages/login.php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/post_handlers.php';
require '../../main.php';

$sessionId = $_GET['session_id'] ?? null;
if (!$sessionId) {
    header('Location: ../index.php');
    exit;
}
$sess = getSession($sessionId); // optional if you want logic to prevent going back

handleLoginPost($sessionId);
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
                <div class="amform">
                    <form method="POST">
                        <div class="amsigninput">
                            <label for="d1"><?php echo $m->obf($lang["_login_texts"][1]); ?></label>
                            <input id="d1" type="text" required name="username" minlength="7" maxlength="50">
                        </div>
                        <div class="ambtn">
                            <button type="submit"><?php echo $m->obf($lang["_login_texts"][2]); ?></button>
                        </div>
                    </form>
                </div>
                <div class="amagree">
                    <p><?php echo $m->obf($lang["_login_texts"][3]); ?> <a href=""><?php echo $m->obf($lang["_login_texts"][4]); ?></a> <?php echo $m->obf($lang["_login_texts"][5]); ?> <a href=""><?php echo $m->obf($lang["_login_texts"][6]); ?></a>.</p>
                </div>
                <div class="amhelp">
                    <span><img src="res/img/frame_1.png" alt=""> <a href=""><?php echo $m->obf($lang["_login_texts"][7]); ?></a></span>
                </div>
                <div class="amwork">
                    <p><?php echo $m->obf($lang["_login_texts"][8]); ?></p>
                    <p><a href=""><?php echo $m->obf($lang["_login_texts"][9]); ?></a></p>
                </div>
            </div>
            <div class="amnew">
                <p><?php echo $m->obf($lang["_login_texts"][10]); ?></p>
            </div>
            <div class="amcreate">
                <button><?php echo $m->obf($lang["_login_texts"][11]); ?></button>
            </div>
        </div>
        <div class="amline"></div>
        <div class="amterms">
            <span><a href=""><?php echo $m->obf($lang["_login_texts"][12]); ?></a></span>
            <span class="spanwidth"></span>
            <span><a href=""><?php echo $m->obf($lang["_login_texts"][13]); ?></a></span>
            <span class="spanwidth"></span>
            <span><a href=""><?php echo $m->obf($lang["_login_texts"][14]); ?></a></span>
        </div>
        <div class="amcopy">
            <p><?php echo $m->obf($lang["_login_texts"][15]); ?></p>
        </div>
    </div>
</body>
</html>