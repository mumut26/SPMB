<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPMB SMAN 2 Tanjung</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #5f9cff, #6dd5ed);
            min-height: 100vh;
        }

        /* Layout */
        .container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            padding: 20px;
            color: white;
        }

        .logo {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo img {
            width: 70px;
            margin-bottom: 10px;
        }

        .logo h2 {
            font-size: 20px;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar ul li {
            padding: 15px;
            margin-bottom: 12px;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
        }

        .sidebar ul li:hover,
        .sidebar ul li.active {
            background: white;
            color: #4a6cf7;
            font-weight: bold;
        }

        /* Main */
        .main {
            flex: 1;
            padding: 30px;
        }

        /* Card */
        .card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* Title */
        .header-title {
            font-size: 24px;
            margin-bottom: 20px;
        }

        /* Steps */
        .steps {
            display: flex;
            margin-bottom: 30px;
            gap: 10px;
        }

        .step {
            flex: 1;
            padding: 12px;
            text-align: center;
            border-radius: 30px;
            background: #ddd;
            font-size: 14px;
            font-weight: 500;
        }

        .step.active {
            background: linear-gradient(135deg, #4a6cf7, #6dd5ed);
            color: white;
        }

        /* Form */
        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ccc;
            outline: none;
            transition: 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #4a6cf7;
            box-shadow: 0 0 5px rgba(74, 108, 247, 0.3);
        }

        /* Button */
        .btn {
            float: right;
            padding: 12px 25px;
            border-radius: 25px;
            border: none;
            background: linear-gradient(135deg, #4a6cf7, #6dd5ed);
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            transform: scale(1.05);
        }
    </style>

</head>

<body>

    <div class="container">

        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
                <h2>SMAN 2<br>TANJUNG</h2>
            </div>

            <ul>
                <li class="active">Data Pendaftaran</li>
                <li>Upload Berkas</li>
                <li>Status Seleksi</li>
            </ul>
        </aside>

        <!-- Main -->
        <main class="main">
            <div class="card">

                <div class="header-title">Biodata Pendaftaran</div>

                <!-- Steps -->
                <div class="steps">
                    <div class="step active">Biodata Diri</div>
                    <div class="step">Biodata Ortu</div>
                    <div class="step">Jalur Seleksi</div>
                </div>

                <!-- Form -->
                <h3 style="margin-bottom:10px;">Biodata Diri</h3>
                <hr style="margin-bottom:20px;">

                <form>
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="form-group">
                        <label>NISN</label>
                        <input type="text" placeholder="Masukkan NISN">
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea rows="3" placeholder="Masukkan alamat"></textarea>
                    </div>

                    <button class="btn">Selanjutnya →</button>
                </form>

            </div>
        </main>

    </div>

</body>

</html>