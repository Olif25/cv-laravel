<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CV Siti Nur Holifa')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            /* MENGGANTI WARNA UTAMA MENJADI PINK */
            --primary-color: #E8A0B7; 
            
            /* Kita gunakan biru tua dari PDF sebagai warna teks */
            --text-dark: #3b5970;      
            --text-light: #FFFFFF;
            --bg-light: #f0f2f5;      /* Latar belakang abu-abu muda */
            --bg-white: #FFFFFF;
            --border-light: #e0e0e0;
            --shadow: 0 10px 30px rgba(0,0,0,0.07);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.6;
        }

        /* Container utama seperti di referensi primo.jekoyu.dev */
        .container {
            max-width: 1400px;
            margin: 40px auto;
            background: var(--bg-white);
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        
        /* Setiap bagian */
        .section {
            text-align: justify;
            padding: 30px 40px;
            border-bottom: 1px solid var(--border-light);
        }
        .section:last-child {
            border-bottom: none;
        }

        .section > p {
        text-align: justify;
        }

        /* Judul Section (About Me, Experience, etc.) */
        h2 {
            font-size: 1.8em;
            font-weight: 600;
            /* WARNA JUDUL MENJADI PINK */
            color: var(--primary-color); 
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
            margin-top: 0;
            margin-bottom: 25px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        h3 { font-size: 1.2em; font-weight: 600; margin: 0 0 5px 0; color: var(--text-dark); }
        h4 { font-size: 1em; font-weight: 500; color: #555; margin: 0 0 10px 0; }
        p, li { font-size: 0.95em; }
        ul { padding-left: 20px; }

/* === CSS UNTUK HERO (FOTO + NAMA) === */
        .hero-section {
            display: flex;
            align-items: center;
            background-color: var(--primary-color); /* DIUBAH JADI PINK */
            padding: 40px;
        }
        .hero-image {
            flex: 0 0 150px; /* Lebar foto 150px */
            margin-right: 30px;
        }
        .hero-image img {
            width: 150px;
            height: 150px;
            border-radius: 50%; /* Foto bulat */
            object-fit: cover;
            border: 5px solid var(--bg-white); /* DIUBAH JADI PUTIH */
        }
        .hero-info {
            flex: 1;
        }
        .hero-info h1 {
            font-size: 2.5em;
            font-weight: 600;
            color: var(--text-light); /* DIUBAH JADI PUTIH */
            margin: 0 0 5px 0;
        }
        .hero-info p.title {
            font-size: 1.3em;
            font-weight: 400;
            color: var(--text-light); /* DIUBAH JADI PUTIH */
            margin: 0 0 15px 0;
        }
        .contact-info p {
            font-size: 0.9em;
            margin: 4px 0;
            font-weight: 400; /* Ditebalkan sedikit */
            color: var(--text-light); /* DIUBAH JADI PUTIH */
        }

        /* === CSS UNTUK COMPONENT === */
        .timeline-item {
            display: flex;
            margin-bottom: 25px;
        }
        .timeline-date {
            flex-basis: 20%;
            font-weight: 600;
            font-size: 0.9em;
            padding-right: 15px;
        }
        .timeline-content {
            flex-basis: 80%;
            border-left: 2px solid var(--border-light);
            padding-left: 15px;
        }
        .timeline-content h3 { margin-top: -3px; }

        /* === CSS UNTUK SKILL TAG === */
        .skills-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding-left: 0;
            list-style: none;
        }
        .skill-tag {
            background-color: var(--primary-color); /* Latar pink */
            color: var(--text-light); /* Teks putih */
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.9em;
            font-weight: 500;
        }

        /* Responsif Sederhana */
        @media (max-width: 768px) {
            .container {
                margin: 0;
                border-radius: 0;
            }
            .hero-section {
                flex-direction: column;
                text-align: center;
            }
            .hero-image {
                margin-right: 0;
                margin-bottom: 20px;
            }
            .timeline-item {
                flex-direction: column;
            }
            .timeline-date { margin-bottom: 5px; }
            .timeline-content { border-left: none; padding-left: 0; }
        }

    </style>
</head>
<body>

    <div class="container">
        @yield('content')
    </div>

</body>
</html>