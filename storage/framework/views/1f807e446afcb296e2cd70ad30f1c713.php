<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'SDN Kenep 2 Balen Bojonegoro'); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* CSS Reset & Variables */
        :root {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --secondary: #3b82f6;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --bg-light: #f8fafc;
            --white: #ffffff;
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.6;
        }

        /* Header & Navigation */
        header {
            background: var(--white);
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
            color: var(--text-dark);
        }

        .logo img {
            height: 60px;
            width: auto;
            object-fit: contain;
        }

        .logo h1 {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e293b;
        }

        .logo span {
            display: block;
            font-size: 0.85rem;
            font-weight: 400;
            color: #64748b;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 1.5rem;
            align-items: center;
        }

        nav ul li {
            position: relative;
        }

        nav ul li a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 600;
            padding: 0.5rem;
            transition: color 0.3s;
        }

        nav ul li a:hover {
            color: var(--primary);
        }

        /* Dropdown Styles */
        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background: var(--white);
            min-width: 220px;
            box-shadow: var(--shadow);
            border-radius: 0.5rem;
            overflow: hidden;
            flex-direction: column;
            border: 1px solid #e2e8f0;
        }

        nav ul li:hover .dropdown-menu {
            display: flex;
            animation: fadeIn 0.3s ease;
        }

        .dropdown-menu li {
            width: 100%;
        }

        .dropdown-menu li a {
            display: block;
            padding: 0.75rem 1rem;
            font-weight: 400;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .dropdown-menu li:last-child a {
            border-bottom: none;
        }

        .dropdown-menu li a:hover {
            background: var(--bg-light);
            color: var(--primary);
        }

        /* Page Header (for subpages) */
        .page-header {
            background: linear-gradient(135deg, #1e293b, #2563eb);
            color: white;
            padding: 5rem 1rem;
            text-align: center;
        }

        .page-header h1 {
            font-size: 2.75rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .page-header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Layout Container */
        .page-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
            min-height: 50vh;
        }

        /* Footer */
        footer {
            background: var(--text-dark);
            color: var(--white);
            padding: 3rem 1rem 2rem;
            margin-top: 4rem;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 3rem;
            text-align: left;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .footer-logo img {
            height: 55px;
            width: auto;
            object-fit: contain;
        }

        .footer-col h4 {
            font-size: 1rem;
            font-weight: 700;
            color: #e2e8f0;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid rgba(255,255,255,0.15);
        }

        .footer-col p, .footer-col a {
            color: #94a3b8;
            font-size: 0.875rem;
            line-height: 1.8;
            text-decoration: none;
            display: block;
        }

        .footer-col a:hover { color: #e2e8f0; }

        .footer-location {
            display: flex;
            gap: 0.5rem;
            align-items: flex-start;
            margin-bottom: 0.5rem;
            color: #94a3b8;
            font-size: 0.875rem;
        }
        .footer-location span:first-child { flex-shrink: 0; }

        .maps-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.75rem;
            background: rgba(255,255,255,0.1);
            color: #e2e8f0 !important;
            padding: 0.4rem 0.85rem;
            border-radius: 2rem;
            font-size: 0.8rem !important;
            font-weight: 600;
            border: 1px solid rgba(255,255,255,0.2);
            transition: background 0.2s;
            text-decoration: none !important;
        }
        .maps-btn:hover { background: rgba(255,255,255,0.2) !important; }

        .social-links { display: flex; flex-direction: row; gap: 1.5rem; flex-wrap: wrap; }
        .social-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        .social-item:hover .social-app-icon { transform: translateY(-5px) scale(1.07); box-shadow: 0 14px 30px rgba(0,0,0,0.5); }
        .social-app-icon {
            width: 72px;
            height: 72px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.25s, box-shadow 0.25s;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        .social-app-icon svg { width: 40px; height: 40px; fill: white; }
        .social-app-label { font-size: 0.75rem; color: #94a3b8; font-weight: 500; }
        .social-ig .social-app-icon { background: linear-gradient(145deg, #405de6, #833ab4, #c13584, #e1306c, #fd1d1d, #f56040, #f77737, #fcaf45); }
        .social-fb .social-app-icon { background: linear-gradient(145deg, #1877f2, #0d5dbf); }
        .social-yt .social-app-icon { background: linear-gradient(145deg, #ff0000, #cc0000); }

        .copyright {
            margin-top: 2.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            width: 100%;
            color: #64748b;
            font-size: 0.825rem;
            text-align: center;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 900px) {
            .nav-container {
                flex-direction: column;
                gap: 1rem;
            }
            nav ul {
                flex-wrap: wrap;
                justify-content: center;
                gap: 1rem;
            }
        }
    </style>
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>

    <header>
        <div class="nav-container">
            <a href="/" class="logo">
                <img src="/images/logo.png" alt="Logo SDN Kenep 2" onerror="this.src='https://via.placeholder.com/60x60?text=Logo'">
                <div>
                    <h1>SDN Kenep 2</h1>
                    <span>Balen - Bojonegoro</span>
                </div>
            </a>
            <nav>
                <ul>
                    <li><a href="/">Beranda</a></li>
                    <li><a href="/berita">Berita</a></li>
                    <li>
                        <a href="#">Data Sekolah ▾</a>
                        <ul class="dropdown-menu">
                            <li><a href="/profile">Profile</a></li>
                            <li><a href="/data-guru">Data Guru</a></li>
                            <li><a href="/data-siswa">Data Siswa</a></li>
                            <li><a href="/data-kurikulum">Data Kurikulum</a></li>
                            <li><a href="/sarana">Sarana Pembelajaran</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">Layanan Guru ▾</a>
                        <ul class="dropdown-menu">
                            <li><a href="/layanan-administrasi">Layanan Administrasi</a></li>
                            <li><a href="/layanan-ektrakurikuler">Layanan Ektrakurikuler</a></li>
                            <li><a href="/layanan-bk">Layanan BK</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">Survei Masyarakat ▾</a>
                        <ul class="dropdown-menu">
                            <li><a href="/kritik-saran">Kritik dan Saran</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <?php echo $__env->yieldContent('content'); ?>

    <footer>
        <div class="footer-content">

            
            <div class="footer-col">
                <div class="footer-logo">
                    <img src="/images/logo.png" alt="Logo SDN Kenep 2" onerror="this.src='https://via.placeholder.com/50x50?text=Logo'">
                    <div>
                        <h3 style="font-size:1rem; font-weight:700; color:#e2e8f0;">SDN Kenep 2 Balen</h3>
                        <span style="font-size:0.8rem; color:#64748b;">Bojonegoro, Jawa Timur</span>
                    </div>
                </div>
                <p style="margin-bottom:1rem;">Mencetak generasi penerus bangsa yang unggul dalam prestasi, tangguh dalam kompetisi, dan santun dalam pekerti.</p>
                <h4>📍 Lokasi Sekolah</h4>
                <div class="footer-location"><span>🏫</span><span>Desa Kenep, Kecamatan Balen,<br>Kabupaten Bojonegoro, Jawa Timur</span></div>
                <div class="footer-location"><span>📮</span><span>Kode Pos: 62171</span></div>
                <div class="footer-location"><span>📧</span><span>sdnkenep2@gmail.com</span></div>
                <a href="https://maps.google.com/?q=SDN+Kenep+2+Balen+Bojonegoro" target="_blank" class="maps-btn">🗺️ Lihat di Google Maps</a>
            </div>

            
            <div class="footer-col">
                <h4>🔗 Menu Cepat</h4>
                <a href="/">Beranda</a>
                <a href="/berita">Berita & Pengumuman</a>
                <a href="/profile">Profil Sekolah</a>
                <a href="/data-guru">Data Guru</a>
                <a href="/data-siswa">Data Siswa</a>
                <a href="/data-kurikulum">Data Kurikulum</a>
                <a href="/sarana">Sarana Pembelajaran</a>
                <a href="/kritik-saran">Kritik & Saran</a>
            </div>

            
            <div class="footer-col">
                <h4>📱 Media Sosial & Jam Operasional</h4>
                <p style="margin-bottom:1rem;">Ikuti kami di media sosial:</p>
                <div class="social-links">

                    
                    <a href="https://instagram.com" target="_blank" class="social-item social-ig">
                        <div class="social-app-icon">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </div>
                        <span class="social-app-label">Instagram</span>
                    </a>

                    
                    <a href="https://facebook.com" target="_blank" class="social-item social-fb">
                        <div class="social-app-icon">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </div>
                        <span class="social-app-label">Facebook</span>
                    </a>

                    
                    <a href="https://youtube.com" target="_blank" class="social-item social-yt">
                        <div class="social-app-icon">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M23.495 6.205a3.007 3.007 0 0 0-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 0 0 .527 6.205a31.247 31.247 0 0 0-.522 5.805 31.247 31.247 0 0 0 .522 5.783 3.007 3.007 0 0 0 2.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 0 0 2.088-2.088 31.247 31.247 0 0 0 .5-5.783 31.247 31.247 0 0 0-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/>
                            </svg>
                        </div>
                        <span class="social-app-label">YouTube</span>
                    </a>

                </div>
                <div style="margin-top:1.25rem; padding:1rem; background:rgba(255,255,255,0.05); border-radius:0.75rem; border:1px solid rgba(255,255,255,0.1);">
                    <p style="color:#94a3b8; font-size:0.8rem; margin-bottom:0.25rem;">⏰ Jam Operasional</p>
                    <p style="color:#e2e8f0; font-size:0.875rem; font-weight:600;">Senin – Sabtu</p>
                    <p style="color:#94a3b8; font-size:0.8rem;">07.00 – 13.00 WIB</p>
                </div>
            </div>

        </div>
        <div class="copyright">
            &copy; <?php echo e(date('Y')); ?> SDN Kenep 2 Balen Bojonegoro. Hak Cipta Dilindungi Undang-Undang.
        </div>
    </footer>

    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\AR\website-sdn-kenep-2\resources\views/layouts/app.blade.php ENDPATH**/ ?>