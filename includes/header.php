<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$title = isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - MyQuran REST Client' : 'MyQuran REST Client';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        arabic: ['"Amiri"', 'serif'],
                    },
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                            950: '#022c22'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .islamic-pattern {
            background-color: #032b21;
            background-image: radial-gradient(rgba(16, 185, 129, 0.15) 1px, transparent 0);
            background-size: 24px 24px;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }
        .font-arab { font-family: 'Amiri', serif; }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 min-h-screen flex flex-col">
    <header class="sticky top-0 z-40 bg-white/85 backdrop-blur-xl border-b border-slate-200/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="index.php" class="flex items-center gap-2.5 font-extrabold text-lg text-emerald-700">
                <span class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center shadow-sm">
                    <i class="fa-solid fa-mosque text-sm"></i>
                </span>
                <span>MyQuran</span>
            </a>

            <nav class="hidden md:flex items-center gap-1.5 bg-slate-100 p-1 rounded-2xl text-sm font-semibold">
                <a href="index.php" class="px-3.5 py-1.5 rounded-xl transition <?= $currentPage === 'index.php' ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' ?>">
                    Jadwal Sholat
                </a>
                <a href="quran.php" class="px-3.5 py-1.5 rounded-xl transition <?= $currentPage === 'quran.php' ? 'bg-white text-amber-600 shadow-sm' : 'text-slate-600 hover:text-slate-900' ?>">
                    Al-Qur'an
                </a>
                <a href="doa.php" class="px-3.5 py-1.5 rounded-xl transition <?= $currentPage === 'doa.php' ? 'bg-white text-sky-600 shadow-sm' : 'text-slate-600 hover:text-slate-900' ?>">
                    Doa Harian
                </a>
                <a href="asmaul-husna.php" class="px-3.5 py-1.5 rounded-xl transition <?= $currentPage === 'asmaul-husna.php' ? 'bg-white text-purple-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' ?>">
                    Asmaul Husna
                </a>
            </nav>
        </div>
    </header>
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-8">
