<?php
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$aboutPages = ['Visi&misi.php', 'sejarah gereja.html', 'program pelayanan.php', 'Galeri.php'];
$activityPages = ['Koor.php', 'Event.php', 'Remaja Naposo.php'];
?>
<div class="site-topbar">
    <div class="container">
        <span><i class="fa fa-map-marker" aria-hidden="true"></i> Lumban Bulbul, Balige</span>
        <a href="tel:+6282162118932"><i class="fa fa-phone" aria-hidden="true"></i> +62 821-6211-8932</a>
    </div>
</div>
<header class="header site-header">
    <div class="container site-header-inner">
        <a class="site-brand" href="index.php" aria-label="Beranda HKBP Tiberias">
            <img src="assets/corporate/img/logos/LOGO HKBP.png" alt="Logo HKBP">
            <span><strong>HKBP Tiberias</strong><small>Lumban Bulbul</small></span>
        </a>
        <button class="site-menu-toggle" type="button" aria-expanded="false" aria-controls="site-navigation">
            <span class="sr-only">Buka menu navigasi</span>
            <i class="fa fa-bars" aria-hidden="true"></i>
        </button>
        <nav class="header-navigation site-navigation" id="site-navigation" aria-label="Navigasi utama">
            <ul>
                <li class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
                    <a href="index.php" <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>>Beranda</a>
                </li>
                <li class="dropdown <?= in_array($currentPage, $aboutPages, true) ? 'active' : '' ?>">
                    <button class="site-dropdown-toggle" type="button" aria-expanded="false">
                        Tentang <i class="fa fa-angle-down" aria-hidden="true"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a href="Visi&amp;misi.php">Visi &amp; Misi</a></li>
                        <li><a href="sejarah gereja.html">Sejarah Gereja</a></li>
                        <li><a href="program pelayanan.php">Program Pelayanan</a></li>
                        <li><a href="Galeri.php">Galeri</a></li>
                    </ul>
                </li>
                <li class="<?= $currentPage === 'jemaat.php' ? 'active' : '' ?>">
                    <a href="jemaat.php" <?= $currentPage === 'jemaat.php' ? 'aria-current="page"' : '' ?>>Jemaat</a>
                </li>
                <li class="<?= $currentPage === 'Warta Jemaat.php' ? 'active' : '' ?>">
                    <a href="Warta Jemaat.php" <?= $currentPage === 'Warta Jemaat.php' ? 'aria-current="page"' : '' ?>>Warta Jemaat</a>
                </li>
                <li class="<?= $currentPage === 'Struktur Gereja.php' ? 'active' : '' ?>">
                    <a href="Struktur Gereja.php" <?= $currentPage === 'Struktur Gereja.php' ? 'aria-current="page"' : '' ?>>Struktur</a>
                </li>
                <li class="dropdown <?= in_array($currentPage, $activityPages, true) ? 'active' : '' ?>">
                    <button class="site-dropdown-toggle" type="button" aria-expanded="false">
                        Kegiatan <i class="fa fa-angle-down" aria-hidden="true"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a href="Koor.php">Koor</a></li>
                        <li><a href="Event.php">Event Gereja</a></li>
                        <li><a href="Remaja Naposo.php">Remaja Naposo</a></li>
                    </ul>
                </li>
                <li class="<?= $currentPage === 'Peta.php' ? 'active' : '' ?>">
                    <a href="Peta.php" <?= $currentPage === 'Peta.php' ? 'aria-current="page"' : '' ?>>Lokasi</a>
                </li>
                <li class="site-search-item">
                    <button class="site-search-toggle" type="button" aria-expanded="false" aria-controls="site-search">
                        <span class="sr-only">Cari di halaman ini</span>
                        <i class="fa fa-search" aria-hidden="true"></i>
                    </button>
                    <form class="site-search" id="site-search" role="search">
                        <label class="sr-only" for="site-search-input">Cari di halaman ini</label>
                        <input id="site-search-input" type="search" placeholder="Cari di halaman ini">
                        <button type="submit">Cari</button>
                        <p class="site-search-status" role="status" aria-live="polite"></p>
                    </form>
                </li>
            </ul>
        </nav>
    </div>
</header>
<script>
    (function () {
        var menuToggle = document.querySelector('.site-menu-toggle');
        var navigation = document.querySelector('.site-navigation');

        if (menuToggle && navigation) {
            menuToggle.addEventListener('click', function () {
                var isOpen = navigation.classList.toggle('is-open');
                menuToggle.setAttribute('aria-expanded', String(isOpen));
            });
        }

        document.querySelectorAll('.site-dropdown-toggle').forEach(function (toggle) {
            toggle.addEventListener('click', function () {
                var isOpen = this.getAttribute('aria-expanded') === 'true';
                this.setAttribute('aria-expanded', String(!isOpen));
                this.parentElement.classList.toggle('is-open', !isOpen);
            });
        });

        var searchToggle = document.querySelector('.site-search-toggle');
        var searchForm = document.querySelector('.site-search');
        var searchInput = document.getElementById('site-search-input');

        if (searchToggle && searchForm && searchInput) {
            searchToggle.addEventListener('click', function () {
                var isOpen = searchForm.classList.toggle('is-open');
                searchToggle.setAttribute('aria-expanded', String(isOpen));
                if (isOpen) searchInput.focus();
            });

            searchForm.addEventListener('submit', function (event) {
                event.preventDefault();
                var query = searchInput.value.trim();
                var status = searchForm.querySelector('.site-search-status');
                var content = document.querySelector('.main') || document.body;

                content.querySelectorAll('mark.site-search-result').forEach(function (mark) {
                    mark.replaceWith(document.createTextNode(mark.textContent));
                });
                content.normalize();

                if (!query) {
                    status.textContent = 'Masukkan kata yang ingin dicari.';
                    return;
                }

                var walker = document.createTreeWalker(content, NodeFilter.SHOW_TEXT);
                var textNode;
                var match = null;
                while ((textNode = walker.nextNode())) {
                    var parent = textNode.parentElement;
                    if (parent && !parent.closest('script, style, noscript, .site-search-result')) {
                        var index = textNode.nodeValue.toLocaleLowerCase().indexOf(query.toLocaleLowerCase());
                        if (index !== -1) {
                            match = { node: textNode, start: index, end: index + query.length };
                            break;
                        }
                    }
                }

                if (!match) {
                    status.textContent = 'Kata tidak ditemukan pada halaman ini.';
                    return;
                }

                var range = document.createRange();
                range.setStart(match.node, match.start);
                range.setEnd(match.node, match.end);
                var highlight = document.createElement('mark');
                highlight.className = 'site-search-result';
                range.surroundContents(highlight);
                highlight.scrollIntoView({ behavior: 'smooth', block: 'center' });
                status.textContent = 'Hasil pertama ditemukan dan disorot.';
            });
        }
    }());
</script>
