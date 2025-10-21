<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php?error=Silakan login terlebih dahulu");
    exit(); 
}

// Menangani proses logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: login.php?success=Anda telah berhasil logout");
    exit();
}

// Menangani proses update profile
if (isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $current_password = trim($_POST['current_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    $update_query = "UPDATE users SET name = ?";
    $params = [$name];
    $types = "s";

    // Check if email is changed
    if ($email != $user['email']) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND id != ?");
        $stmt->bind_param("si", $email, $user_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $update_error = "Email sudah digunakan oleh pengguna lain";
        } else {
            $update_query .= ", email = ?";
            $params[] = $email;
            $types .= "s";
        }
        $stmt->close();
    }

    // Check if password is being changed
    if (!empty($new_password)) {
        if (empty($current_password) || !password_verify($current_password, $user['password'])) {
            $update_error = "Password saat ini salah";
        } elseif ($new_password != $confirm_password) {
            $update_error = "Password baru dan konfirmasi tidak cocok";
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_query .= ", password = ?";
            $params[] = $hashed_password;
            $types .= "s";
        }
    }

    // Complete the query and update if no errors
    if (!isset($update_error)) {
        $update_query .= " WHERE id = ?";
        $params[] = $user_id;
        $types .= "i";

        $stmt = $conn->prepare($update_query);
        $stmt->bind_param($types, ...$params);
        if ($stmt->execute()) {
            $_SESSION['nama'] = $name;
            $_SESSION['user_name'] = $name;
            $_SESSION['email'] = $email;
            $_SESSION['user_email'] = $email;
            $update_success = "Profil berhasil diperbarui";
        } else {
            $update_error = "Terjadi kesalahan: " . $conn->error;
        }
        $stmt->close();
    }
}

// Menangani proses reset password
if (isset($_POST['reset_password'])) {
    $reset_email = trim($_POST['reset_email']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $reset_email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 1) {
        $reset_success = "Instruksi reset password telah dikirim ke email Anda (simulasi)";
    } else {
        $reset_error = "Email tidak ditemukan";
    }
    $stmt->close();
}

// Get user information for profile section
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Handling page navigation
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style1.css">
    <title>RuangPadang</title>
    <style>
        /* Additional styles for profile and reset password sections */
        .profile-section, .reset-section {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin: 20px auto;
            max-width: 800px;
        }
        
        .profile-section h2, .reset-section h2 {
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .form-submit {
            background-color: #0097a7;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        
        .form-submit:hover {
            background-color: #007b8e;
        }
        
        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        
        .success {
            background-color: #dff0d8;
            border: 1px solid #d6e9c6;
            color: #0097a7;
        }
        
        .error {
            background-color: #f2dede;
            border: 1px solid #ebccd1;
            color: #a94442;
        }
        
        .tabs {
            display: flex;
            margin-bottom: 20px;
        }
        
        .tab {
            padding: 10px 20px;
            background-color: #f1f1f1;
            border: none;
            cursor: pointer;
            margin-right: 5px;
            border-radius: 5px 5px 0 0;
        }
        
        .tab.active {
            background-color: #0097a7;
            color: white;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .profile-picture {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 20px;
            display: block;
            border: 5px solid #ddd;
        }
        
        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .profile-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        
        .dropdown {
            position: relative;
            display: inline-block;
        }
        
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            right: 0;
        }
        
        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }
        
        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }
        
        .dropdown:hover .dropdown-content {
            display: block;
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header class="header">
        <div class="nav">
            <div class="logo">
                <h2><img src="./img/logo.png" alt=""><a href="./index.php">RuangPadang</a></h2>
            </div>
            <ul class="nav_menu_list">
                <li class="nav_menu_item"><a href="index.php" class="nav_menu_link">Home</a></li>
                <li class="nav_menu_item"><a href="transportasi.php" class="nav_menu_link">Transportasi</a></li>
                <li class="nav_menu_item"><a href="layanan.php" class="nav_menu_link">Layanan</a></li>
                <li class="nav_menu_item"><a href="kontak.php" class="nav_menu_link">Contact</a></li>
                <li class="nav_menu_item"><a href="./budaya.php" class="nav_menu_link">Event Budaya</a></li>
                <li class="nav_menu_item"><a href="./lapor.php" class="nav_menu_link">Lapor</a></li>
            </ul>
        </div>
        <div class="profile-menu dropdown">
            <a href="#" class="profile-link"><?php echo isset($_SESSION['nama']) ? htmlspecialchars($_SESSION['nama']) : 'Pengguna'; ?></a>
            <a href="#"><img src="./img/profile.webp" alt=""></a>
            <div class="dropdown-content">
                <a href="index.php?page=profile">Profil Saya</a>
                <a href="index.php?action=logout">Logout</a>
            </div>
        </div>
    </header>

    <?php if ($page == 'profile'): ?>
    <!-- Profile Section -->
    <section class="profile-section">
        <div class="profile-header">
            <img src="./img/profile.webp" alt="Profile Picture" class="profile-picture">
            <h1><?php echo htmlspecialchars($user['name']); ?></h1>
            <p><?php echo htmlspecialchars($user['email']); ?></p>
        </div>
        
        <div class="tabs">
            <button class="tab active" onclick="openTab(event, 'edit-profile')">Edit Profil</button>
            <button class="tab" onclick="openTab(event, 'reset-password')">Reset Password</button>
        </div>
        
        <!-- Edit Profile Tab -->
        <div id="edit-profile" class="tab-content active">
            <h2>Update Profil</h2>
            
            <?php if (isset($update_error)): ?>
                <div class="message error"><?php echo $update_error; ?></div>
            <?php endif; ?>
            
            <?php if (isset($update_success)): ?>
                <div class="message success"><?php echo $update_success; ?></div>
            <?php endif; ?>
            
            <form action="index.php?page=profile" method="POST">
                <div class="form-group">
                    <label for="name">Nama:</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="current_password">Password Saat Ini (diperlukan untuk perubahan):</label>
                    <input type="password" id="current_password" name="current_password">
                </div>
                <div class="form-group">
                    <label for="new_password">Password Baru (kosongkan jika tidak ingin mengubah):</label>
                    <input type="password" id="new_password" name="new_password">
                </div>
                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password Baru:</label>
                    <input type="password" id="confirm_password" name="confirm_password">
                </div>
                <input type="hidden" name="update_profile" value="1">
                <button type="submit" class="form-submit">Update Profil</button>
            </form>
        </div>
        
        <!-- Reset Password Tab -->
        <div id="reset-password" class="tab-content">
            <h2>Reset Password</h2>
            
            <?php if (isset($reset_error)): ?>
                <div class="message error"><?php echo $reset_error; ?></div>
            <?php endif; ?>
            
            <?php if (isset($reset_success)): ?>
                <div class="message success"><?php echo $reset_success; ?></div>
            <?php endif; ?>
            
            <form action="index.php?page=profile" method="POST">
                <div class="form-group">
                    <label for="reset_email">Email:</label>
                    <input type="email" id="reset_email" name="reset_email" placeholder="Masukkan email Anda" required>
                </div>
                <input type="hidden" name="reset_password" value="1">
                <button type="submit" class="form-submit">Kirim Instruksi Reset</button>
            </form>
            <p>Instruksi untuk reset password akan dikirim ke email Anda.</p>
        </div>
    </section>
    
    <?php else: ?>
    <!-- Main Banner -->
    <section class="banner">
        <div class="banner-card">
            <img src="img/padang.jpg" alt="Beautiful Padang">
            <div class="banner-text">
                <h2>Cuaca Saat Ini</h2>
                <div id="weather"></div>
                <h1>Welcome to Padang</h1>
                <p>Mari Kita Mengetahui Sejarah Kota Padang.</p>
                <a href="./profil.php" class="btn_home">Learn More</a>
            </div>
        </div>
    </section>
    
    <!-- Main Content -->
    <div class="wrapper-home1">
        <div class="grid-cols-2">
            <div class="grid-item-1">
                <h1 class="main-heading">Discover <span>Delicious</span> Food</h1>
                <div class="btn_wrapper">
                    <a href="./makanan.php" class="btn_home">Explore</a>
                </div>
            </div>
            <div class="grid-item-2">
                <div class="team_img_wrapper">
                    <img src="./img/rendangg.jpeg" alt="Delicious Rendang">
                </div>
            </div>
        </div>
    </div>

    <div class="wrapper-home2">
        <div class="grid-cols-2">
            <div class="grid-item-1">
                <h1 class="main-heading">Discover <span>Destination</span></h1>
                <div class="btn_wrapper">
                    <a href="./destinasi.php" class="btn_home">Explore</a>
                </div>
            </div>
            <div class="grid-item-2">
                <div class="team_img_wrapper">
                    <img src="./img/padang1.jpg" alt="rumah Gadang">
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-section">
                <h3>▼ Balai Kota :</h3>
                <p>
                    Jl. Bagindo Aziz Chan No.1 <br>
                    Aie Pacah - Kota Padang <br>
                    Sumatera Barat <br>
                    Telp. : 0751 4640800 <br>
                    Email : diskominfo@padang.go.id
                </p>
            </div>
            <div class="footer-section">
                <h3>▼ Jam Kerja :</h3>
                <p>
                    Senin - Kamis : 07.30 - 16.00 WIB <br>
                    Jum'at : 07.30 - 16.30 WIB
                </p>
            </div>
            <div class="footer-section">
                <h3>▼ Media Sosial :</h3>
                <div class="social-links">
                    <a href="#"><img src="./img/footer/fb.png" alt="Facebook"> Facebook</a>
                    <a href="#"><img src="./img/footer/twitter.png" alt="Twitter"> Twitter</a>
                    <a href="#"><img src="./img/footer/ig.jpeg" alt="Instagram"> Instagram</a>
                    <a href="#"><img src="./img/footer/yt.jpeg" alt="YouTube"> Youtube</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Chatbot -->
    <button class="chat-button" onclick="toggleChat()">💬 Chat</button>
    <div class="chat-container" id="chatContainer">
        <div class="chat-header">
            Chatbot RuangPadang
            <button onclick="toggleChat()" class="close-chat">✖</button>
        </div>
        <div class="chat-body" id="chatBody">
            <p><strong>Bot:</strong> Halo! Ada yang bisa saya bantu?</p>
        </div>
        <div class="chat-input">
            <input type="text" id="userInput" placeholder="Ketik pesan..." onkeypress="handleKeyPress(event)">
            <button onclick="sendMessage()">Kirim</button>
        </div>
    </div>
    
    <a href="tel:110" class="sos-button">🚨 SOS</a>
    <script src="./script.js"></script>
    
    <!-- Additional JavaScript for profile tab handling -->
    <script>
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].className = tabcontent[i].className.replace(" active", "");
            }
            tablinks = document.getElementsByClassName("tab");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(tabName).className += " active";
            evt.currentTarget.className += " active";
        }
    </script>
</body>
</html>