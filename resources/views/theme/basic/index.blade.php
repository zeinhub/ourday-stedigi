<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Pernikahan - Rian & Aulia</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>

    <style>
        /* Custom CSS for fonts and animations */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #fdf8f5;
            color: #4a2c2a;
        }
        .font-dancing {
            font-family: 'Dancing Script', cursive;
        }
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.6s ease-out, transform 0.6s ease-out;
        }
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
        .bg-hero {
            background-image: url('https://placehold.co/1200x800/fdf8f5/4a2c2a?text=R%26A');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="antialiased">

    <!-- Hero Section -->
    <header class="bg-hero h-screen flex flex-col items-center justify-center text-white text-center relative">
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="relative z-10 p-4">
            <p class="text-lg md:text-xl mb-2 tracking-wider">UNDANGAN PERNIKAHAN</p>
            <h1 class="font-dancing text-6xl md:text-8xl font-bold mb-4">Rian & Aulia</h1>
            <p class="text-lg md:text-2xl font-semibold" id="wedding-date-hero">17 . 10 . 2025</p>
        </div>
    </header>

    <main class="overflow-x-hidden">

        <!-- Couple Section -->
        <section id="couple" class="py-20 px-6 fade-in">
            <div class="container mx-auto text-center">
                <h2 class="font-dancing text-4xl md:text-5xl mb-4">Pasangan Bahagia</h2>
                <p class="max-w-2xl mx-auto mb-12 text-gray-600">Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan pernikahan putra-putri kami:</p>
                <div class="flex flex-col md:flex-row justify-center items-center gap-12">
                    <!-- Groom -->
                    <div class="text-center">
                        <img src="https://placehold.co/200x200/e2e8f0/4a2c2a?text=Rian" alt="Rian" class="w-48 h-48 rounded-full mx-auto mb-4 border-4 border-amber-800/50 shadow-lg">
                        <h3 class="font-dancing text-4xl font-bold">Rian Setiawan</h3>
                        <p class="mt-2 text-gray-700">Putra dari Bapak Budi & Ibu Harti</p>
                    </div>
                    <div class="font-dancing text-5xl font-bold my-6 md:my-0 text-amber-900">&</div>
                    <!-- Bride -->
                    <div class="text-center">
                        <img src="https://placehold.co/200x200/e2e8f0/4a2c2a?text=Aulia" alt="Aulia" class="w-48 h-48 rounded-full mx-auto mb-4 border-4 border-amber-800/50 shadow-lg">
                        <h3 class="font-dancing text-4xl font-bold">Aulia Putri</h3>
                        <p class="mt-2 text-gray-700">Putri dari Bapak Joko & Ibu Wati</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Event Details Section -->
        <section id="event" class="py-20 px-6 bg-amber-800/10 fade-in">
            <div class="container mx-auto text-center">
                <h2 class="font-dancing text-4xl md:text-5xl mb-12">Detail Acara</h2>
                <div class="flex flex-col md:flex-row justify-center gap-8">
                    <!-- Akad Nikah -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-sm mx-auto">
                        <h3 class="font-dancing text-3xl font-bold mb-4">Akad Nikah</h3>
                        <div class="flex items-center justify-center gap-3 mb-2">
                            <i data-feather="calendar"></i>
                            <span>Jumat, 17 Oktober 2025</span>
                        </div>
                        <div class="flex items-center justify-center gap-3 mb-4">
                            <i data-feather="clock"></i>
                            <span>09:00 WIB - Selesai</span>
                        </div>
                        <p class="text-gray-600">Gedung Serbaguna Bintaro<br>Jl. Merpati Raya No. 12, Tangerang</p>
                    </div>
                    <!-- Resepsi -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-sm mx-auto">
                        <h3 class="font-dancing text-3xl font-bold mb-4">Resepsi</h3>
                        <div class="flex items-center justify-center gap-3 mb-2">
                           <i data-feather="calendar"></i>
                           <span>Jumat, 17 Oktober 2025</span>
                        </div>
                        <div class="flex items-center justify-center gap-3 mb-4">
                           <i data-feather="clock"></i>
                           <span>11:00 - 14:00 WIB</span>
                        </div>
                        <p class="text-gray-600">Gedung Serbaguna Bintaro<br>Jl. Merpati Raya No. 12, Tangerang</p>
                    </div>
                </div>
                <div class="mt-8">
                    <a href="https://maps.app.goo.gl/YourMapLink" target="_blank" class="inline-block bg-amber-800 text-white font-semibold px-6 py-3 rounded-full hover:bg-amber-900 transition-colors duration-300 shadow-md">
                        <i data-feather="map-pin" class="inline-block mr-2 -mt-1"></i>Lihat Peta Lokasi
                    </a>
                </div>
            </div>
        </section>
        
        <!-- Countdown Timer Section -->
        <section id="countdown" class="py-20 px-6 text-center fade-in">
             <h2 class="font-dancing text-4xl md:text-5xl mb-8">Menuju Hari Bahagia</h2>
             <div id="timer" class="flex justify-center gap-4 md:gap-8">
                 <div class="bg-white/60 p-4 rounded-xl shadow-md min-w-[70px] md:min-w-[100px]">
                     <div id="days" class="text-4xl md:text-5xl font-bold text-amber-900">00</div>
                     <div class="text-sm">Hari</div>
                 </div>
                 <div class="bg-white/60 p-4 rounded-xl shadow-md min-w-[70px] md:min-w-[100px]">
                     <div id="hours" class="text-4xl md:text-5xl font-bold text-amber-900">00</div>
                     <div class="text-sm">Jam</div>
                 </div>
                 <div class="bg-white/60 p-4 rounded-xl shadow-md min-w-[70px] md:min-w-[100px]">
                     <div id="minutes" class="text-4xl md:text-5xl font-bold text-amber-900">00</div>
                     <div class="text-sm">Menit</div>
                 </div>
                 <div class="bg-white/60 p-4 rounded-xl shadow-md min-w-[70px] md:min-w-[100px]">
                     <div id="seconds" class="text-4xl md:text-5xl font-bold text-amber-900">00</div>
                     <div class="text-sm">Detik</div>
                 </div>
             </div>
        </section>

        <!-- Gallery Section -->
        <section id="gallery" class="py-20 px-6 bg-amber-800/10 fade-in">
            <div class="container mx-auto text-center">
                <h2 class="font-dancing text-4xl md:text-5xl mb-12">Galeri Kenangan</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <img src="https://placehold.co/400x400/fdf8f5/4a2c2a?text=R%26A" alt="Gallery 1" class="rounded-lg shadow-md hover:scale-105 transition-transform duration-300">
                    <img src="https://placehold.co/400x600/fdf8f5/4a2c2a?text=R%26A" alt="Gallery 2" class="rounded-lg shadow-md hover:scale-105 transition-transform duration-300">
                    <img src="https://placehold.co/400x600/fdf8f5/4a2c2a?text=R%26A" alt="Gallery 3" class="rounded-lg shadow-md hover:scale-105 transition-transform duration-300">
                    <img src="https://placehold.co/400x400/fdf8f5/4a2c2a?text=R%26A" alt="Gallery 4" class="rounded-lg shadow-md hover:scale-105 transition-transform duration-300">
                </div>
            </div>
        </section>

        <!-- Wedding Gift Section -->
        <section id="gift" class="py-20 px-6 fade-in">
            <div class="container mx-auto text-center max-w-2xl">
                <h2 class="font-dancing text-4xl md:text-5xl mb-4">Hadiah Pernikahan</h2>
                <p class="text-gray-600 mb-8">Doa restu Anda adalah hadiah terindah bagi kami. Namun, jika Anda ingin memberikan tanda kasih, kami dengan senang hati menerimanya.</p>
                <div class="bg-white p-8 rounded-2xl shadow-lg space-y-4">
                    <div class="text-left">
                        <p class="font-bold text-lg">Bank BCA</p>
                        <p class="text-gray-700">a.n. Rian Setiawan</p>
                        <div class="flex items-center mt-1">
                            <p id="bca-account" class="text-lg text-amber-900 font-semibold mr-4">1234567890</p>
                            <button onclick="copyToClipboard('bca-account')" class="bg-amber-100 text-amber-800 text-sm px-3 py-1 rounded-full hover:bg-amber-200 transition-colors">Salin</button>
                        </div>
                    </div>
                    <hr>
                    <div class="text-left">
                        <p class="font-bold text-lg">E-Wallet (Dana)</p>
                        <p class="text-gray-700">a.n. Aulia Putri</p>
                        <div class="flex items-center mt-1">
                            <p id="dana-account" class="text-lg text-amber-900 font-semibold mr-4">081234567890</p>
                            <button onclick="copyToClipboard('dana-account')" class="bg-amber-100 text-amber-800 text-sm px-3 py-1 rounded-full hover:bg-amber-200 transition-colors">Salin</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Toast Notification -->
        <div id="toast" class="fixed bottom-5 right-5 bg-green-500 text-white px-5 py-2 rounded-lg shadow-lg opacity-0 transition-opacity duration-300">
            Nomor berhasil disalin!
        </div>
    </main>

    <footer class="py-12 px-6 text-center bg-amber-800/10">
         <p class="text-gray-600 mb-4">Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu kepada kami.</p>
         <h3 class="font-dancing text-3xl mb-2">Terima Kasih</h3>
         <p class="font-dancing text-5xl font-bold text-amber-900">Rian & Aulia</p>
    </footer>


    <script>
        // --- Feather Icons ---
        feather.replace();

        // --- Countdown Timer ---
        // Set the date we're counting down to
        const countDownDate = new Date("Oct 17, 2025 09:00:00").getTime();

        // Update the count down every 1 second
        const countdownInterval = setInterval(function() {
            const now = new Date().getTime();
            const distance = countDownDate - now;

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById("days").innerText = days.toString().padStart(2, '0');
            document.getElementById("hours").innerText = hours.toString().padStart(2, '0');
            document.getElementById("minutes").innerText = minutes.toString().padStart(2, '0');
            document.getElementById("seconds").innerText = seconds.toString().padStart(2, '0');

            if (distance < 0) {
                clearInterval(countdownInterval);
                document.getElementById("timer").innerHTML = "<div class='text-xl font-bold'>Acara Telah Berlangsung</div>";
            }
        }, 1000);
        
        // --- Copy to Clipboard ---
        function copyToClipboard(elementId) {
            const textToCopy = document.getElementById(elementId).innerText;
            const tempInput = document.createElement('input');
            tempInput.value = textToCopy;
            document.body.appendChild(tempInput);
            tempInput.select();
            
            try {
                document.execCommand('copy');
                showToast();
            } catch (err) {
                console.error('Gagal menyalin teks: ', err);
            }

            document.body.removeChild(tempInput);
        }
        
        function showToast() {
            const toast = document.getElementById('toast');
            toast.style.opacity = '1';
            setTimeout(() => {
                toast.style.opacity = '0';
            }, 3000);
        }
        
        // --- Fade-in on Scroll ---
        const faders = document.querySelectorAll('.fade-in');
        const appearOptions = {
            threshold: 0.1,
            rootMargin: "0px 0px -50px 0px"
        };
        
        const appearOnScroll = new IntersectionObserver(function(entries, appearOnScroll) {
            entries.forEach(entry => {
                if (!entry.isIntersecting) {
                    return;
                } else {
                    entry.target.classList.add('visible');
                    appearOnScroll.unobserve(entry.target);
                }
            });
        }, appearOptions);
        
        faders.forEach(fader => {
            appearOnScroll.observe(fader);
        });

    </script>
</body>
</html>

