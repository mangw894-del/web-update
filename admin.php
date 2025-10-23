<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard Admin - Kelola Sampah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #d1fae5 0%, #10b981 100%);
        }
        /* Popup overlay */
        #welcome-popup {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 50;
        }
        #welcome-popup.active {
            visibility: visible;
            opacity: 1;
        }
        #welcome-popup .popup-content {
            background: white;
            padding: 2rem 3rem;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            max-width: 400px;
            text-align: center;
        }
        #welcome-popup .popup-content h2 {
            color: #059669;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        #welcome-popup .popup-content button {
            background-color: #10b981;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        #welcome-popup .popup-content button:hover {
            background-color: #047857;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-6">

    <div class="bg-white rounded-xl shadow-lg p-10 max-w-xl w-full text-center">
        <h1 class="text-4xl font-bold text-green-700 mb-4">Dashboard Admin</h1>
        <p class="text-gray-700 mb-8">Selamat datang di sistem pengelolaan sampah modern.</p>
        <a href="logout.php" class="inline-block bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition">Logout</a>
    </div>

    <!-- Popup -->
    <div id="welcome-popup">
        <div class="popup-content">
            <h2>Selamat Datang, Admin!</h2>
            <p>Semoga hari Anda menyenangkan dan pengelolaan sampah berjalan lancar.</p>
            <button id="close-popup">Tutup</button>
        </div>
    </div>

    <script>
        // Tampilkan popup saat halaman dimuat
        window.addEventListener('load', () => {
            const popup = document.getElementById('welcome-popup');
            popup.classList.add('active');
        });

        // Tutup popup saat tombol diklik
        document.getElementById('close-popup').addEventListener('click', () => {
            const popup = document.getElementById('welcome-popup');
            popup.classList.remove('active');
        });
    </script>
</body>
</html>