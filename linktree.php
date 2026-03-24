<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'credit' && isset($_POST['buttonId'])) {
    $buttonId = $_POST['buttonId'];
    $points = isset($_POST['points']) ? (int)$_POST['points'] : 0;

    if (!isset($_SESSION['credits'])) {
        $_SESSION['credits'] = 0;
    }

    if (!isset($_SESSION['clicked_buttons'])) {
        $_SESSION['clicked_buttons'] = [];
    }
    if (!isset($_SESSION['bonus_locked'])) $_SESSION['bonus_locked'] = false;

    if (!in_array($buttonId, $_SESSION['clicked_buttons'])) {
        $_SESSION['code'] = "YGHKJN";
        $_SESSION['credits'] += $points;
        $_SESSION['clicked_buttons'][] = $buttonId;
        echo json_encode([
            'status' => 'success',
            'credited' => true,
            'credits' => $_SESSION['credits'],
            'points' => $points
        ]);
    } else {
        echo json_encode([
            'status' => 'success',
            'credited' => false,
            'credits' => $_SESSION['credits'],
            'points' => 0
        ]);
    }

    exit;
}

$currentCredits = $_SESSION['credits'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FabConcept</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/webp" href="download.webp">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 font-mono p-4">
    <div class="fixed top-4 right-6 bg-white text-black px-4 py-2 rounded-lg shadow-md z-50 font-bold">
        Total: <span id="creditTotal"><?= $currentCredits ?></span>
    </div>

    <div class="max-w-md mx-auto">
        <div class="flex flex-col items-center mb-6">
            <div class="w-28 h-28 mb-2 flex items-center justify-center">
              <img src="./FMBlogo.png" alt="fabconcept" class="object-contain w-full h-full" />
            </div>
            <h1 class="text-xl font-semibold text-gray-900">FARGERIKE MAJORSTUEN</h1>
            <p class="text-sm text-gray-600">fabconcept</p>
        </div>

        <div class="space-y-3">
            <a class="block bg-white text-gray-800 text-center py-3 rounded-xl shadow hover:bg-gray-100 transition showBtn" data-id="facebook" data-points="50" href="https://www.facebook.com/MajorstuenFargerike/" target="_blank">Facebook</a>
            <a class="block bg-white text-gray-800 text-center py-3 rounded-xl shadow hover:bg-gray-100 transition showBtn" data-id="instagram" data-points="30" href="https://www.instagram.com/fargerike_majorstuen/" target="_blank">Instagram</a>
            <a class="block bg-white text-gray-800 text-center py-3 rounded-xl shadow hover:bg-gray-100 transition showBtn" data-id="webpage" data-points="20" href="https://fabconcept.no/" target="_blank">Web Page</a>
            <a class="block bg-white text-gray-800 text-center py-3 rounded-xl shadow hover:bg-gray-100 transition showBtn" data-id="carousel1" data-points="40" href="https://admin.easyque.eu/carousel.php?client_id=1" target="_blank">Ads Carousel</a>
            <a class="block bg-white text-gray-800 text-center py-3 rounded-xl shadow hover:bg-gray-100 transition showBtn" data-id="webform" data-points="20" href="#">Web Form</a>
            <a class="block bg-white text-gray-800 text-center py-3 rounded-xl shadow hover:bg-gray-100 transition showBtn" data-id="map" data-points="20" href="https://maps.app.goo.gl/Gcg4tKiw7cs7wRis9" target="_blank">Map / Parking</a>
            <a class="block bg-indigo-600 text-white text-center py-3 rounded-xl shadow hover:bg-indigo-700 transition" href="finalize_bonus">Coupons</a>
        </div>
    </div>

    <footer class="mt-12 text-center text-sm text-gray-600 space-y-1 bg-white py-4 px-2 rounded-lg shadow-inner max-w-md mx-auto mt-10">
        <p><strong>Fargerike Majorstuen</strong></p>
        <p>Sørkedalsveien 10, 0369 Oslo</p>
        <p>Telefon: <a class="text-blue-600 hover:underline" href="tel:95 40 60 10">95 40 60 10</a></p>
        <p>Butikk: <a class="text-blue-600 hover:underline" href="mailto:majorstuen@fargerike.no">majorstuen@fargerike.no</a></p>
        <p>Proff: <a class="text-blue-600 hover:underline" href="mailto:mpp.majorstuen@fargerike.no">mpp.majorstuen@fargerike.no</a></p>
        <p class="pt-2"><strong>Åpningstider:</strong></p>
        <p>Man–Ons: 06:30–18:00 | Tor–Fre: 06:30–19:00 | Lør: 08:00–16:00</p>
    </footer>

<script>
$(document).ready(function () {
    $('.showBtn').on('click', function (e) {
        const buttonId = $(this).data('id');
        const points = $(this).data('points');

        $.post('', {
            action: 'credit',
            buttonId: buttonId,
            points: points
        }, function (data) {
            $('#creditTotal').text(data.credits);
            Swal.fire({
                title: data.credited ? `+${data.points} Credited!` : 'Already credited!',
                text: `Total: ${data.credits}`,
                icon: data.credited ? 'success' : 'info',
                showConfirmButton: true
            });

            // Disable the button after any credit attempt
            if (data.credited || !data.credited) {
                $(`.showBtn[data-id="${buttonId}"]`).addClass('opacity-50 cursor-not-allowed pointer-events-none');
            }
        }, 'json');
    });
});
</script>

</body>
</html>
