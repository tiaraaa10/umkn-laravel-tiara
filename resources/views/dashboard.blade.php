<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Paddy Play Store') }}
        </h2>
    </x-slot>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .paddy-container {
            background-color: #f9eaea;
            color: #333;
            line-height: 1.6;
        }

        .paddy-section {
            padding: 40px 20px;
            text-align: center;
            opacity: 0;
            animation: fadeIn 1s ease-out forwards;
            animation-delay: 0.2s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ===== CAROUSEL ===== */
        .carousel {
            position: relative;
            width: 100%;
            overflow: hidden;
            border-radius: 20px;
            margin-bottom: 30px;
        }

        .carousel-track {
            display: flex;
            transition: transform 0.5s ease-in-out;
        }

        .carousel-slide {
            min-width: 100%;
        }

        .carousel-slide img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            display: block;
        }

        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0,0,0,0.5);
            color: white;
            border: none;
            padding: 10px 16px;
            cursor: pointer;
            border-radius: 50%;
            z-index: 10;
        }

        .carousel-btn.prev {
            left: 15px;
        }

        .carousel-btn.next {
            right: 15px;
        }

        /* ===== INTRO ===== */
        .intro-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            align-items: center;
            padding: 20px;
        }

        .intro-banner img {
            width: 100%;
            border-radius: 16px;
        }

        /* ===== TABS ===== */
        .tab-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 24px;
            justify-content: center;
        }

        .tab-btn {
            border: none;
            background: #fff;
            padding: 10px 18px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .tab-btn.active {
            background: #ff006e;
            color: white;
        }

        /* ===== PRODUCTS ===== */
        .products-row {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            padding-bottom: 20px;
        }

        .product-card {
            flex: 0 0 240px;
            background: white;
            border-radius: 16px;
            padding: 15px;
            position: relative;
            transition: 0.3s;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .product-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 12px;
        }

        .discount-tag {
            position: absolute;
            top: 10px;
            left: 10px;
            background: #ff006e;
            color: white;
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: bold;
        }

        .love-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            color: #ccc;
            cursor: pointer;
            font-size: 20px;
            transition: 0.3s;
        }

        .love-btn.active {
            color: #ff006e;
        }

        .price .old {
            color: #aaa;
            text-decoration: line-through;
            font-size: 14px;
        }

        .price .new {
            color: #ff006e;
            font-weight: bold;
            font-size: 18px;
        }

        /* ===== GALLERY ===== */
        .product-gallery {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .gallery-item img {
            width: 100%;
            border-radius: 16px;
            transition: 0.3s;
        }

        .gallery-item img:hover {
            transform: scale(1.03);
        }

        /* ===== WISHLIST ===== */
        .wishlist-modal {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 999;
        }

        .wishlist-modal.open {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 20px;
            width: 90%;
            max-width: 500px;
            border-radius: 16px;
        }

        .wishlist-item {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-bottom: 12px;
        }

        .wishlist-item img {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
        }

        .remove-btn {
            margin-left: auto;
            background: #ffebeb;
            border: none;
            padding: 6px 10px;
            border-radius: 8px;
            cursor: pointer;
        }

        @media(max-width:768px) {
            .intro-grid {
                grid-template-columns: 1fr;
            }

            .product-gallery {
                grid-template-columns: 1fr;
            }

            .carousel-slide img {
                height: 250px;
            }
        }
    </style>

    <div class="py-6 paddy-container">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- WELCOME -->
            <div class="paddy-section bg-pink-100 rounded-2xl mb-8">
              <h2 class="text-3xl font-bold">
    👋 Halo, {{ Auth::check() ? Auth::user()->nama : 'Guest' }}!
</h2>

                <p class="mt-3 text-lg">
                    Selamat datang di Paddy Play Store.
                    Temukan produk lucu dan aksesoris keren favoritmu!
                </p>
            </div>

            <!-- CAROUSEL -->
            <div class="carousel">
                <div class="carousel-track">
                    <div class="carousel-slide">
                        <img src="https://down-tx-id.img.susercontent.com/id-11134210-7rbk4-m7bpv8js1fcc3a.webp">
                    </div>

                    <div class="carousel-slide">
                        <img src="https://paddy.id/wp-content/uploads/2025/06/Banner-Paddy-Bags-Website-Banner.jpg">
                    </div>

                    <div class="carousel-slide">
                        <img src="https://paddy.id/wp-content/uploads/2024/12/Paddy-Cases-Banner-Website-TikTok.jpg">
                    </div>
                </div>

                <button class="carousel-btn prev">❮</button>
                <button class="carousel-btn next">❯</button>
            </div>

            <!-- INTRO -->
            <div class="bg-white rounded-2xl shadow-sm p-6 mb-8">
                <div class="intro-grid">
                    <div>
                        <img src="https://paddy.id/wp-content/uploads/2021/07/Paddy_Logo_FA_Black-1.png"
                            class="h-16 mb-4">

                        <h2 class="text-3xl font-bold">
                            Customized Phone Cases & Cute Accessories
                        </h2>

                        <p class="text-gray-600 mt-3">
                            Jelajahi koleksi pilihan kami yang bikin gadget kamu makin aesthetic ✨
                        </p>
                    </div>

                    <div class="intro-banner">
                        <img src="http://localhost/projectps/Screenshot%202025-09-05%20121544.png">
                    </div>
                </div>
            </div>
<button id="openWishlist"
    class="mb-4 bg-pink-500 text-white px-4 py-2 rounded-xl">
    ❤️ Wishlist
</button>
            <!-- FEATURED -->
            <div class="bg-white rounded-2xl shadow-sm p-6 mb-8">
                <h1 class="text-3xl font-bold text-center mb-2">
                    Featured Product
                </h1>

                <p class="text-center text-gray-500 mb-6">
                    This is our latest collection 🔥
                </p>

                <!-- TABS -->
                <div class="tab-bar">
                    <button class="tab-btn active" data-tab="cases">Paddy Cases</button>
                    <button class="tab-btn" data-tab="watch">Paddy Watch</button>
                    <button class="tab-btn" data-tab="bags">Paddy Bags</button>
                    <button class="tab-btn" data-tab="pods">Paddy Pods</button>
                </div>

                <!-- CASES -->
                <div id="tab-cases" class="tab-panel products-row">

                    <article class="product-card" data-name="Snoopy Stars">
                        <span class="discount-tag">-61%</span>

                        <i class="fa-solid fa-heart love-btn"></i>

                        <img src="https://paddy.id/wp-content/uploads/2022/10/Snoopy-Stars-600x600.png">

                        <p class="text-xs text-gray-400 mt-2">Animal</p>

                        <h3 class="font-bold">Snoopy Stars</h3>

                        <p class="price">
                            <span class="old">Rp 100k</span><br>
                            <span class="new">Rp 39k</span>
                        </p>
                    </article>

                    <article class="product-card" data-name="Monster Inc">
                        <span class="discount-tag">-61%</span>

                        <i class="fa-solid fa-heart love-btn"></i>

                        <img src="https://paddy.id/wp-content/uploads/2022/10/Monster-Inc-Sticker2-600x600.png">

                        <p class="text-xs text-gray-400 mt-2">Sticker</p>

                        <h3 class="font-bold">Monster Inc</h3>

                        <p class="price">
                            <span class="old">Rp 100k</span><br>
                            <span class="new">Rp 39k</span>
                        </p>
                    </article>

                </div>

                <!-- WATCH -->
                <div id="tab-watch" class="tab-panel products-row" style="display:none">

                    <article class="product-card" data-name="Watch 01">
                        <span class="discount-tag">-34%</span>

                        <i class="fa-solid fa-heart love-btn"></i>

                        <img src="https://paddy.id/wp-content/uploads/2023/06/Watch-01-2-600x600.jpg">

                        <p class="text-xs text-gray-400 mt-2">Watch</p>

                        <h3 class="font-bold">Paddy Watch</h3>

                        <p class="price">
                            <span class="old">Rp 300k</span><br>
                            <span class="new">Rp 199k</span>
                        </p>
                    </article>

                </div>

                <!-- BAGS -->
                <div id="tab-bags" class="tab-panel products-row" style="display:none">

                    <article class="product-card">
                        <span class="discount-tag">-36%</span>

                        <i class="fa-solid fa-heart love-btn"></i>

                        <img src="https://paddy.id/wp-content/uploads/2025/03/Paddy-Ollie-C-3-600x600.jpg">

                        <p class="text-xs text-gray-400 mt-2">Bag</p>

                        <h3 class="font-bold">Paddy Urban Bag</h3>

                        <p class="price">
                            <span class="old">Rp 200k</span><br>
                            <span class="new">Rp 129k</span>
                        </p>
                    </article>

                </div>

                <!-- PODS -->
                <div id="tab-pods" class="tab-panel products-row" style="display:none">

                    <article class="product-card">
                        <span class="discount-tag">-41%</span>

                        <i class="fa-solid fa-heart love-btn"></i>

                        <img src="https://paddy.id/wp-content/uploads/2022/02/pods-putih-suga-600x600.png">

                        <p class="text-xs text-gray-400 mt-2">Pods</p>

                        <h3 class="font-bold">Paddy Pods</h3>

                        <p class="price">
                            <span class="old">Rp 150k</span><br>
                            <span class="new">Rp 89k</span>
                        </p>
                    </article>

                </div>

            </div>

            <!-- NEW ARRIVALS -->
            <div class="bg-white rounded-2xl shadow-sm p-6 mb-8">
                <h2 class="text-2xl font-bold mb-5">
                    New Arrivals ✨
                </h2>

                <div class="products-row">

                    <div class="product-card">
                        <img src="https://paddy.id/wp-content/uploads/2025/09/case-tomato-is-life-600x600.png">

                        <h3 class="font-bold mt-3">
                            Tomato Is Life
                        </h3>

                        <p class="text-gray-500 text-sm">
                            Paddy Case
                        </p>

                        <p class="price mt-2">
                            <span class="new">Rp 79k</span>
                        </p>
                    </div>

                    <div class="product-card">
                        <img src="https://paddy.id/wp-content/uploads/2025/09/case-sweet-home2-600x600.png">

                        <h3 class="font-bold mt-3">
                            Sweet Home
                        </h3>

                        <p class="text-gray-500 text-sm">
                            Paddy Case
                        </p>

                        <p class="price mt-2">
                            <span class="new">Rp 79k</span>
                        </p>
                    </div>

                </div>
            </div>

            <!-- CATEGORY -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-center mb-6">
                    Shop Our Products
                </h2>

                <div class="product-gallery">

                    <div class="gallery-item">
                        <img src="https://paddy.id/wp-content/uploads/2023/12/Banner-Category-Paddy-Bag.jpg">
                    </div>

                    <div class="gallery-item">
                        <img src="https://paddy.id/wp-content/uploads/2023/12/Banner-Category-Paddy-Apparel.jpg">
                    </div>

                    <div class="gallery-item">
                        <img src="https://paddy.id/wp-content/uploads/2023/12/Banner-Category-Paddy-Case.jpg">
                    </div>

                </div>
            </div>

            <!-- INFO -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="bg-purple-100 p-6 rounded-2xl">
                    <h2 class="font-bold text-xl mb-3">
                        🛠️ Cara Pesan Custom
                    </h2>

                    <ul class="list-decimal list-inside space-y-2 text-sm">
                        <li>Klik menu Order</li>
                        <li>Kirim ide desain unik kamu</li>
                        <li>Kami hitung biaya & waktu proses</li>
                        <li>Pesanan diproses tim kreatif</li>
                    </ul>
                </div>

                <div class="bg-green-100 p-6 rounded-2xl">
                    <h2 class="font-bold text-xl mb-3">
                        📞 Hubungi Kami
                    </h2>

                    <p>Buka: 09.00 - 21.00</p>

                    <p class="mt-2 font-semibold">
                        WhatsApp: +62 812-3456-7890
                    </p>

                    <p class="font-semibold">
                        Instagram: @paddyplaystore
                    </p>
                </div>

            </div>

        </div>
    </div>

    <!-- WISHLIST MODAL -->
    <div class="wishlist-modal" id="wishlistModal">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-bold text-xl">
                    Wishlist ❤️
                </h2>

                <button id="closeWishlist"
                    class="bg-gray-200 px-3 py-1 rounded-lg">
                    Tutup
                </button>
            </div>

            <div id="wishlistItems"></div>
        </div>
    </div>

    <script>
        // ===== CAROUSEL =====
        const track = document.querySelector('.carousel-track');
        const slides = document.querySelectorAll('.carousel-slide');

        let index = 0;

        function updateCarousel() {
            track.style.transform =
                `translateX(-${index * 100}%)`;
        }

        document.querySelector('.next')
            .addEventListener('click', () => {
                index = (index + 1) % slides.length;
                updateCarousel();
            });

        document.querySelector('.prev')
            .addEventListener('click', () => {
                index = (index - 1 + slides.length) % slides.length;
                updateCarousel();
            });

        setInterval(() => {
            index = (index + 1) % slides.length;
            updateCarousel();
        }, 4000);

        // ===== TAB =====
        const tabBtns = document.querySelectorAll('.tab-btn');
        const panels = document.querySelectorAll('.tab-panel');

        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {

                tabBtns.forEach(b =>
                    b.classList.remove('active')
                );

                panels.forEach(p =>
                    p.style.display = 'none'
                );

                btn.classList.add('active');

                document.getElementById(
                    'tab-' + btn.dataset.tab
                ).style.display = 'flex';
            });
        });

        // ===== WISHLIST =====
        const wishlist = [];

        const wishlistModal =
            document.getElementById('wishlistModal');

        const wishlistItems =
            document.getElementById('wishlistItems');

        document.querySelectorAll('.love-btn')
            .forEach(btn => {

                btn.addEventListener('click', () => {

                    btn.classList.toggle('active');

                    const card =
                        btn.closest('.product-card');

                    const name =
                        card.querySelector('h3').innerText;

                    const img =
                        card.querySelector('img').src;

                    wishlist.push({
                        name,
                        img
                    });

                    renderWishlist();
                });

            });

        function renderWishlist() {

            wishlistItems.innerHTML = '';

            wishlist.forEach(item => {

                wishlistItems.innerHTML += `
                    <div class="wishlist-item">
                        <img src="${item.img}">
                        <div>${item.name}</div>
                    </div>
                `;
            });
        }

        document.getElementById('closeWishlist')
            .addEventListener('click', () => {
                wishlistModal.classList.remove('open');
            });
            document.getElementById('openWishlist')
    .addEventListener('click', () => {
        wishlistModal.classList.add('open');
    });
    </script>

</x-app-layout>