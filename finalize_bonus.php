<?php
session_start();

// Config
$maxBonus = 140;
$secretKey = 'f3Kq2DkRv7Mye6X9PtQ0hUz5aWgBcnLd';
$iv = 'Z8pRq7mHc4V9T1Jx';

$currentBonus = $_SESSION['credits'] ?? 0;

// Encrypt function
function encrypt_payload($data, $key, $iv) {
    $json = json_encode($data);
    $encrypted = openssl_encrypt($json, 'AES-256-CBC', $key, 0, $iv);
    return base64_encode($encrypted);
}

// Handle submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['bonus_locked'] = true;
    $code = $_SESSION['code'] ?? 'UNKNOWN';
    $payload = [
        'bonus' => $currentBonus,
        'code' => $code,
        'timestamp' => time(),
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
    ];
    $encrypted = encrypt_payload($payload, $secretKey, $iv);
    header('Location: https://dev-coupon.digifront.biz/claim-bonus?data=' . urlencode($encrypted));
    exit;
}
?>
<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <title>Fullfør Bonus</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-Z4J27DVSLC"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-Z4J27DVSLC');
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white shadow-lg rounded-xl max-w-xl w-full p-8 text-center">
        <h2 class="text-2xl font-bold text-red-700 mb-4">Kjære kunde,</h2>
        <p class="text-gray-700 mb-2"><strong>Før du går videre!</strong></p>
        <p class="text-gray-600 mb-4">Vi ser at du ikke har maksimert bonusen din ved å besøke alle lenkene.</p>
        <p class="text-gray-600 mb-4">Husk: Du kan ikke komme tilbake og kjøre denne siden igjen. Resten av kontantbonusen vil ikke være tilgjengelig senere.</p>
        <p class="text-gray-700 font-semibold mb-6">Hvis du bare vil ha <strong><?= $currentBonus ?>,-</strong> bonus, klikk på "Fortsett".</p>

        <form method="POST">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg shadow-md transition duration-200">
                Fortsett med <?= $currentBonus ?>,- bonus
            </button>
        </form>

        <a href="https://fabconcept.no/linktree" class="mt-6 inline-block text-sm text-blue-600 hover:underline">
            ⬅ Tilbake og samle mer bonus
        </a>
    </div>
</body>
</html>
