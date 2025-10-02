<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Pegawai</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f0f17, #1b1c22); /* tema gelap */
            margin: 0;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #e0e0e0;
        }

        .card {
            background: #2a2d35;
            padding: 30px 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.6);
            max-width: 650px;
            width: 100%;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.8);
        }

        h1 {
            text-align: center;
            color: #fff;
            margin-bottom: 20px;
            font-size: 32px;
            letter-spacing: 1px;
        }

        .avatar {
            display: block;
            margin: 0 auto 15px auto;
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #6c5ce7; /* ungu neon */
            box-shadow: 0 0 15px #6c5ce7;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .avatar:hover {
            transform: scale(1.05);
            box-shadow: 0 0 25px #6c5ce7;
        }

        p {
            margin: 8px 0;
            color: #dcdcdc;
            font-size: 15px;
        }

        strong {
            color: #fff;
        }

        ul {
            list-style: none;
            padding-left: 0;
            margin: 10px 0 20px 0;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        ul li {
            background: linear-gradient(135deg, #232526, #414345); /* dark gradient */
            padding: 12px;
            border-radius: 10px;
            color: #f5f5f5;
            font-weight: 500;
            text-align: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }

        ul li:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(108, 92, 231, 0.6);
        }

        .info {
            margin: 20px 0;
            padding: 15px;
            border-left: 6px solid #6c5ce7; /* ungu neon */
            background: linear-gradient(135deg, #2c2f38, #3a3d46);
            border-radius: 10px;
            font-weight: bold;
            color: #f5f5f5;
        }

        .career {
            margin-top: 20px;
            padding: 14px;
            background: linear-gradient(135deg, #3a3d46, #2c2f38);
            border-radius: 10px;
            font-style: italic;
            color: #f1f1f1;
            font-weight: 500;
            box-shadow: 0 4px 10px rgba(0,0,0,0.4);
        }

        .salary {
            font-size: 16px;
            font-weight: bold;
            color: #00ff99;
            background: #1d1f24;
            padding: 6px 10px;
            border-radius: 8px;
            box-shadow: 0 0 8px #00ff99;
        }
    </style>
</head>
<body>

    <div class="card">
        <img src="{{ asset('images/farid.jpg') }}" alt="Foto Profil" class="avatar">

        <h1>Profil Pegawai</h1>

        <p><strong>Nama:</strong> {{ $employee_name }}</p>
        <p><strong>Usia:</strong> {{ $age }} tahun</p>
        <p><strong>Jabatan:</strong> {{ $position }}</p>

        <p><strong>Keahlian:</strong></p>
        <ul>
            @foreach($skills as $skill)
                <li>{{ $skill }}</li>
            @endforeach
        </ul>

        <p><strong>Tanggal Mulai Bekerja:</strong> {{ $join_date }}</p>
        <p><strong>Lama Bekerja:</strong> {{ $working_duration }} hari</p>
        <p><strong>Gaji Bulanan:</strong> <span class="salary">Rp {{ number_format($salary, 0, ',', '.') }}</span></p>

        <div class="info">
            <strong>Status Pegawai:</strong> {{ $work_info }}
        </div>

        <div class="career">
            <strong>Cita-cita Karir:</strong> {{ $career_goal }}
        </div>
    </div>

</body>
</html>
