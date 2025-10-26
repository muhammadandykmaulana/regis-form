<?php
// Mulai session
session_start();

// Cek apakah user sudah login, jika belum, alihkan ke halaman login
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}

// Ambil data user dari session
$username = htmlspecialchars($_SESSION["username"]);
$email = htmlspecialchars($_SESSION["email"]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Login Page Front End ITTS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-lg text-center">
        <h1 class="text-3xl font-bold text-blue-600 mb-4">Herzlich Willkommen!</h1>
        <p class="text-xl text-gray-700 mb-2">
            Halo, <span class="font-semibold"><?php echo $username; ?></span>!
        </p>
        <p class="text-lg text-gray-600 mb-6">
            Anda telah berhasil login dengan email: <span class="font-medium"><?php echo $email; ?></span>
        </p>
        
        <a href="logout.php" class="inline-block py-2 px-6 bg-red-600 text-white font-semibold rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition duration-200">
            Logout
        </a>
    </div>

</body>
</html>
