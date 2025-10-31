<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Gereja HKBP Bengkalis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fb;
            margin: 0;
        }

        /* === TOPBAR === */
        .topbar {
            background-color: #e6e6e6;
            padding: 15px 25px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 10;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .topbar i {
            margin-right: 8px;
            color: #2c3e50;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-info img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* === SIDEBAR === */
        .sidebar {
            background-color: #7eb4ec;
            width: 240px;
            height: 100vh;
            position: fixed;
            top: 60px;
            left: 0;
            padding-top: 25px;
            box-shadow: 2px 0 6px rgba(0,0,0,0.05);
        }

        .sidebar h5 {
            color: #fff;
            text-align: center;
            margin-bottom: 30px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            color: #ffffff;
            padding: 12px 25px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 15px;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: #5da3e0;
            border-left: 4px solid #fff;
        }

        .sidebar a i {
            margin-right: 10px;
            font-size: 17px;
        }

        /* === MAIN CONTENT === */
        .main-content {
            margin-left: 240px;
            padding: 100px 30px 30px 30px;
        }

        .welcome-card {
            background: #ffffff;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .welcome-card h3 {
            font-weight: 600;
            color: #333;
        }

        .welcome-card p {
            color: #666;
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <!-- TOPBAR -->
    <div class="topbar">
        <div>
            <i class="bi bi-geo-alt-fill"></i> GEREJA HKBP BENGKALIS
        </div>
        <div class="user-info">
            <span>Admin</span>
            <img src="https://ui-avatars.com/api/?name=Admin&background=0D8ABC&color=fff" alt="Admin">
        </div>
    </div>

    <!-- SIDEBAR -->
   <div class="sidebar">
    <h5>Menu Admin</h5>
    <a href="{{ route('admin.dashboard') }}" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="#"><i class="bi bi-people-fill"></i> Data Jemaat</a>
    <a href="{{ route('jadwal.index') }}"><i class="bi bi-calendar-event"></i> Jadwal Ibadah</a>
    <a href="#"><i class="bi bi-megaphone"></i> Pengumuman</a>
    <a href="#"><i class="bi bi-wallet2"></i> Saldo Gereja</a>
    <a href="#"><i class="bi bi-hand-index-thumb"></i> Pengajuan Bantuan</a>
    <a href="#"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>


    <!-- MAIN CONTENT -->
    <div class="main-content">
        <div class="welcome-card">
            <h3>Selamat Datang di Dashboard Admin</h3>
            <p>Kelola seluruh data jemaat, jadwal ibadah, pengumuman, dan keuangan gereja HKBP Bengkalis di sini.</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
