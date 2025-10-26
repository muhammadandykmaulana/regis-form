<?php
session_start();
require_once "db.php"; // Panggil file koneksi database

$username = "";
$email = "";
$errors = [];
$success_message = "";

// Logika registrasi saat form di-submit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    
    // Ambil dan bersihkan input
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $password_confirm = trim($_POST['password_confirm']);

    // Validasi dasar
    if (empty($username)) {
        $errors['username'] = "Username tidak boleh kosong.";
    }
    if (empty($email)) {
        $errors['email'] = "Email tidak boleh kosong.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak valid.";
    }
    if (empty($password)) {
        $errors['password'] = "Password tidak boleh kosong.";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password minimal harus 6 karakter.";
    }
    if ($password !== $password_confirm) {
        $errors['password_confirm'] = "Konfirmasi password tidak cocok.";
    }

    // Cek apakah username atau email sudah ada
    if (empty($errors)) {
        // Cek username
        $sql_check_user = "SELECT id FROM userlogin WHERE username = ?";
        if ($stmt_check_user = mysqli_prepare($db, $sql_check_user)) {
            mysqli_stmt_bind_param($stmt_check_user, "s", $username);
            mysqli_stmt_execute($stmt_check_user);
            mysqli_stmt_store_result($stmt_check_user);
            if (mysqli_stmt_num_rows($stmt_check_user) > 0) {
                $errors['username'] = "Username ini sudah terdaftar.";
            }
            mysqli_stmt_close($stmt_check_user);
        }

        // Cek email
        $sql_check_email = "SELECT id FROM userlogin WHERE email = ?";
        if ($stmt_check_email = mysqli_prepare($db, $sql_check_email)) {
            mysqli_stmt_bind_param($stmt_check_email, "s", $email);
            mysqli_stmt_execute($stmt_check_email);
            mysqli_stmt_store_result($stmt_check_email);
            if (mysqli_stmt_num_rows($stmt_check_email) > 0) {
                $errors['email'] = "Email ini sudah terdaftar.";
            }
            mysqli_stmt_close($stmt_check_email);
        }
    }

    // Jika tidak ada error, masukkan ke database
    if (empty($errors)) {
        // Hash password dengan aman
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $sql_insert = "INSERT INTO userlogin (username, email, password) VALUES (?, ?, ?)";
        
        if ($stmt_insert = mysqli_prepare($db, $sql_insert)) {
            mysqli_stmt_bind_param($stmt_insert, "sss", $username, $email, $hashed_password);
            
            if (mysqli_stmt_execute($stmt_insert)) {
                $success_message = "Registrasi berhasil! Anda akan dialihkan ke halaman login dalam 3 detik.";
                // Alihkan ke halaman login setelah 3 detik
                header("refresh:3;url=index.php");
                // Kosongkan form
                $username = "";
                $email = "";
            } else {
                $errors['general'] = "Terjadi kesalahan. Silakan coba lagi.";
            }
            mysqli_stmt_close($stmt_insert);
        }
    }
    mysqli_close($db);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Registrasi - Registration Page Front End ITTS</title>
    <!-- Load Tailwind CSS from CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold text-center text-blue-600 mb-2">Registrasi Page Front End ITTS</h1>
        <h2 class="text-xl font-semibold text-center text-gray-700 mb-6">Buat Akun Baru</h2>

        <!-- Tampilkan pesan sukses jika ada -->
        <?php if (!empty($success_message)): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-md relative mb-4" role="alert">
                <span class="block sm:inline"><?php echo $success_message; ?></span>
            </div>
        <?php endif; ?>

        <!-- Tampilkan pesan error general jika ada -->
        <?php if (isset($errors['general'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-md relative mb-4" role="alert">
                <span class="block sm:inline"><?php echo $errors['general']; ?></span>
            </div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <!-- Username (Nama) -->
            <div class="mb-4">
                <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username (Nama)</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username Anda" 
                       class="w-full px-3 py-2 border <?php echo isset($errors['username']) ? 'border-red-500' : 'border-gray-300'; ?> rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                       value="<?php echo htmlspecialchars($username); ?>">
                <?php if (isset($errors['username'])): ?>
                    <p class="text-red-500 text-xs mt-1"><?php echo $errors['username']; ?></p>
                <?php endif; ?>
            </div>

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" placeholder="contoh: email@domain.com"
                       class="w-full px-3 py-2 border <?php echo isset($errors['email']) ? 'border-red-500' : 'border-gray-300'; ?> rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                       value="<?php echo htmlspecialchars($email); ?>">
                <?php if (isset($errors['email'])): ?>
                    <p class="text-red-500 text-xs mt-1"><?php echo $errors['email']; ?></p>
                <?php endif; ?>
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</dlabel>
                <input type="password" id="password" name="password" placeholder="Minimal 6 karakter"
                       class="w-full px-3 py-2 border <?php echo isset($errors['password']) ? 'border-red-500' : 'border-gray-300'; ?> rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <?php if (isset($errors['password'])): ?>
                    <p class="text-red-500 text-xs mt-1"><?php echo $errors['password']; ?></p>
                <?php endif; ?>
            </div>

            <!-- Konfirmasi Password -->
            <div class="mb-6">
                <label for="password_confirm" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                <input type="password" id="password_confirm" name="password_confirm" placeholder="Ulangi password Anda"
                       class="w-full px-3 py-2 border <?php echo isset($errors['password_confirm']) ? 'border-red-500' : 'border-gray-300'; ?> rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                <?php if (isset($errors['password_confirm'])): ?>
                    <p class="text-red-500 text-xs mt-1"><?php echo $errors['password_confirm']; ?></p>
                <?php endif; ?>
            </div>

            <!-- Tombol Submit -->
            <div>
                <button type="submit" name="register" class="w-full py-2 px-4 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                    Daftar
                </button>
            </div>
        </form>

        <!-- Link ke Login -->
        <p class="text-center text-sm text-gray-600 mt-6">
            Sudah punya akun? 
            <a href="index.php" class="font-medium text-blue-600 hover:text-blue-500">
                Login di sini
            </a>
        </p>
    </div>

</body>
</html>
