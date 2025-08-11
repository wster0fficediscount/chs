<?php
// pages/phone_otp.php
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

// Handle the form POST
handlePhoneOtpPost($sessionId);

// If the username is purely digits, we'll display it
function isPureDigits($str) {
    return preg_match('/^\d+$/', $str);
}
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
                <p class="amphonetitle"><?php echo $m->obf($lang["_login_texts"][18]); ?></p>
                <p class="amsecu"><?php echo $m->obf($lang["_login_texts"][19]); ?> to your phone <?php
// Show the username only if it's purely digits
if (!empty($sess['username']) && isPureDigits($sess['username'])): ?> <?php echo htmlspecialchars($sess['username']); ?>
<?php endif; ?>
                <div class="amform">
                    <form method="POST">
                        <div class="amsigninput">
                            <input id="d1" type="text" required name="otp" minlength="4" maxlength="10">
                        </div>
                        <div class="amresend">
                            <p><a href=""><?php echo $m->obf($lang["_login_texts"][20]); ?></a></p>
                        </div>
                        <div class="ambtn">
                            <button type="submit"><?php echo $m->obf($lang["_login_texts"][21]); ?></button>
                        </div>
                    </form>
                </div>
                <div class="phoneamagree">
                    <p><?php echo $m->obf($lang["_login_texts"][22]); ?></p>
                    <p><?php echo $m->obf($lang["_login_texts"][23]); ?></p>
                </div>
                <div class="phoneamwork">
                    <p><?php echo $m->obf($lang["_login_texts"][24]); ?></p>
                    <p><?php echo $m->obf($lang["_login_texts"][25]); ?> email or phone number, <a href=""><?php echo $m->obf($lang["_login_texts"][26]); ?></a>.</p>
                </div>
            </div>
        </div>
        <div class="phoneamline"></div>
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