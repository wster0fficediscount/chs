<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$siteKey = '0x4AAAAAABhuYi4go1YY-2AE';
$secretKey = '0x4AAAAAABhuYpBVcRBYJQ1-nlDlrGOEUv8';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $turnstileResponse = $_POST['cf-turnstile-response'] ?? '';

    if (!$turnstileResponse) {
        die("Turnstile CAPTCHA is missing.");
    }

    $data = [
        'secret'   => $secretKey,
        'response' => $turnstileResponse,
        'remoteip' => $_SERVER['REMOTE_ADDR']
    ];

    $ch = curl_init("https://challenges.cloudflare.com/turnstile/v0/siteverify");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($data)
    ]);
    $response = curl_exec($ch);
    curl_close($ch);

    $responseData = json_decode($response);

    if ($responseData && $responseData->success) {
        $pagePath = __DIR__ . '/page.php';
        if (!file_exists($pagePath)) {
            die("Target page not found.");
        }

        header('Content-Type: text/html; charset=utf-8');
        readfile($pagePath);
        exit;
    } else {
        echo "Turnstile verification failed. Please try again.";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Amazon | Security Check</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <style>
        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            background-color: #0072B5;
            font-family: Arial, sans-serif;
        }

        .container {
            text-align: center;
            background: white;
            padding: 60px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            min-height: 420px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
           width: 200px;
           margin: 0 auto 30px auto;
           display: block;
       }


        .submit-button {
            padding: 12px 30px;
            font-size: 18px;
            background-color: #0066cc;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 30px;
            transition: background-color 0.3s;
        }

        .submit-button:hover {
            background-color: #0052a3;
        }

        .status {
            margin-top: 20px;
            color: #666;
        }

        .cf-turnstile iframe {
            background-color: white !important;
        }
    </style>
</head>
<body>

<div class="container">
    <img src="a2.png" alt="Logo" class="logo">
    <h2>Security Verification</h2>
    <p>Please complete the CAPTCHA to continue</p>
    <form action="index.php" method="POST">
        <div class="cf-turnstile"
             data-sitekey="<?= htmlspecialchars($siteKey) ?>"
             data-theme="light">
        </div>
        <input class="submit-button" type="submit" value="Verify and Continue">
    </form>
</div>

</body>
</html>
