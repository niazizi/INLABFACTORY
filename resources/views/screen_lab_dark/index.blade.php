<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Jadwal Lab Komputer - Dark Screen</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; }
        body {
            font-family: "Poppins", sans-serif;
            background: radial-gradient(circle at top left, #36396f, #18152e);
            height: 100vh;
            overflow: hidden;
            color: white;
        }

        .page {
            width: 100%;
            height: 100vh;
            padding: 40px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: absolute;
            top: 30px;
            left: 40px;
            right: 40px;
            z-index: 10;
        }

        .header-left h1 { font-size: 40px; font-weight: 700; }
        .header-right { display: flex; align-items: center; gap: 20px; }
        .lab-logos { display: flex; gap: 12px; align-items: center; }

        .logo-img {
            width: 50px;
            height: 50px;
            object-fit: contain;
            border-radius: 8px;
        }

        .buttons { display: flex; gap: 10px; }
        .btn {
            background: #1e40af;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 8px 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.25s;
            font-size: 16px;
        }
        .btn:hover { background: #3b82f6; }

        .content {
            display: grid;
            grid-template-columns: 3fr 2fr;
            gap: 40px;
            height: 100%;
            align-items: end;
        }

        /* ==== TANGGAL & JAM (DIPERBAIKI) ==== */
        .date-line {
            font-size: 20px;
            font-weight: 600;
            color: #7dd3fc;
            margin-top: -6px;        /* naikkan sedikit */
            margin-bottom: 0;
        }

        .time-line {
            margin-top: -4px;        /* jam ikut naik */
            margin-bottom: 30px;     /* kasih jarak dari box jadwal */
            font-size: 40px;
            font-weight: 700;
        }

        .schedule-card {
            margin-top: -25px;                     /* dinaikkan ke atas */
            background: rgba(15, 23, 42, 0.95);
            border-radius: 22px;
            padding: 18px 20px;

            height: 400px;                         /* box lebih besar */
            border: 1px solid rgba(148,163,184,0.25);

            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            overflow: hidden;
        }

        /* Kontainer slot */
        .lesson-list {
            display: flex;
            flex-direction: column;
            height: 100%;
            gap: 6px;

            /* AUTO-SHRINK jika slot terlalu banyak */
            overflow: hidden;
        }

        /* Masing-masing slot mengecil otomatis */
        .lesson-row {
            background: rgba(2,6,23,0.7);
            border-radius: 10px;

            padding: 4px 8px;                    /* lebih kecil */
            display: flex;
            justify-content: space-between;
            align-items: center;

            border: 1px solid rgba(148,163,184,0.25);
            flex: 1;                              /* kunci utama → slot mengecil otomatis */
            min-height: 28px;                     /* batas minimum */
            max-height: 36px;                     /* agar proporsional */
        }

        /* Slot aktif */
        .lesson-row.active {
            background: rgba(37,99,235,0.45);
            border: 1px solid #3b82f6;
        }

        /* Tulisan */
        .lesson-name {
            font-size: 12px;
            font-weight: 600;
        }

        .lesson-time {
            font-size: 12px;
            opacity: 0.9;
        }

        .right-column {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }

        .teacher-photo-img {
            max-height: 320px;
            width: auto;
            object-fit: contain;
        }

        .teacher-card {
            width: 100%;
            max-width: 360px;
            background: rgba(2,6,23,0.7);
            border-radius: 26px;
            padding: 20px 24px;
            border: 1px solid rgba(148,163,184,0.4);
            text-align: center;
        }

        .teacher-name {
            font-size: 22px;
            font-weight: 700;
            color: #7dd3fc;
            margin-bottom: 10px;
        }

        .teacher-subject { font-size: 18px; }
    </style>
</head>
<body>

<div class="page">

    {{-- ================= HEADER ================= --}}
    <div class="header">
        <div class="header-left">
            <h1>Jadwal Lab Komputer</h1>
        </div>

        <div class="header-right">
            <div class="buttons">
                <a href="{{ route('schedules.index',['day'=>1]) }}"><button class="btn">Admin</button></a>
                <a href="{{ route('screen.lab.dark') }}"><button class="btn">Layar</button></a>
            </div>

            <h1>Lab 2</h1>

            <div class="lab-logos">
                <img class="logo-img" src="/images/logo1.png">
                <img class="logo-img" src="/images/logo2.png">
            </div>
        </div>
    </div>

    {{-- ================= MAIN CONTENT ================= --}}
    <div class="content">

        {{-- LEFT SIDE --}}
        <div class="left-column">

            {{-- DATE + TIME --}}
            <div class="date-line" id="dateText"></div>
            <div class="time-line">
                <span id="timeText"></span>
            </div>

            {{-- ================= TODAY SCHEDULE ================= --}}
            <div class="schedule-card">
                <div class="lesson-list">

                    {{-- Tampilkan pelajaran yang ada --}}
                    @foreach($lessons as $row)
                        <div class="lesson-row {{ $current && $current->id == $row->id ? 'active' : '' }}">
                            <div class="lesson-name">{{ $row->subject }}</div>
                            <div class="lesson-time">{{ $row->start_time }} – {{ $row->end_time }}</div>
                        </div>
                    @endforeach

                    {{-- Jika slot kurang dari 5 → tambahkan strip --}}
                    @for($i = count($lessons); $i < 5; $i++)
                        <div class="lesson-row">
                            <div class="lesson-name">-</div>
                            <div class="lesson-time">-</div>
                        </div>
                    @endfor

                </div>
            </div>
        </div>

        {{-- RIGHT SIDE --}}
        <div class="right-column">

            @php
                // Foto aman tanpa error
                $guruFoto = '/images/no-photo.png';
                if ($current && $current->photo_path) {
                    $guruFoto = asset('storage/' . $current->photo_path);
                }
            @endphp

            <img class="teacher-photo-img" src="{{ $guruFoto }}" alt="Foto Guru">

            <div class="teacher-card">
                <div class="teacher-name">{{ $current ? strtoupper($current->teacher_name) : '-' }}</div>
                <div class="teacher-subject">{{ $current ? $current->subject : 'Tidak ada pelajaran' }}</div>
            </div>

        </div>

    </div>
</div>

<script>
    function updateDateTime() {
        const now = new Date();

        const dateString = now.toLocaleDateString("id-ID", {
            timeZone: "Asia/Jakarta",
            weekday: "long",
            day: "numeric",
            month: "long",
            year: "numeric"
        });

        const timeString = now.toLocaleTimeString("id-ID", {
            timeZone: "Asia/Jakarta",
            hour: "2-digit",
            minute: "2-digit",
            second: "2-digit",
            hour12: false
        }).replace(/:/g, ".");

        document.getElementById("dateText").textContent = dateString;
        document.getElementById("timeText").textContent = timeString;
    }

    updateDateTime();
    setInterval(updateDateTime, 1000);

    // Auto refresh every 30 seconds
    setInterval(() => location.reload(), 30000);
</script>

</body>
</html>