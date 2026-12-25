(function () {
    'use strict';

    const heroKetikEl = document.getElementById('heroTeksKetik');
    const kurangiGerak = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (heroKetikEl && !kurangiGerak) {
        const daftarFrasa = [
            [
                { teks: 'Desain Grafis', warna: '#00B7CD' },
                { teks: ' & ', warna: '' },
                { teks: '3D', kelas: 'oranye' },
                { teks: ' Impianmu', warna: '' }
            ],
            [
                { teks: 'Desain Grafis', warna: '#00B7CD' },
                { teks: ' Poster & Banner Profesional', warna: '' }
            ],
            [
                { teks: 'Model ', warna: '' },
                { teks: '3D', kelas: 'oranye' },
                { teks: ' Interaktif & Realistis', warna: '' }
            ]
        ];

        let idxFrasa = 0;
        let panjang = 0;
        let menghapus = false;

        function totalPanjang(segmen) {
            return segmen.reduce((sum, s) => sum + s.teks.length, 0);
        }

        function renderSegmen(segmen, batas) {
            let sisa = batas;
            let html = '';
            for (const s of segmen) {
                if (sisa <= 0) break;
                const potong = s.teks.slice(0, sisa);
                sisa -= potong.length;
                if (s.warna) {
                    html += `<span style="color:${s.warna};">${potong}</span>`;
                } else if (s.kelas) {
                    html += `<span class="${s.kelas}">${potong}</span>`;
                } else {
                    html += potong;
                }
            }
            heroKetikEl.innerHTML = html;
        }

        function jalankanKetik() {
            const segmen = daftarFrasa[idxFrasa];
            const maks = totalPanjang(segmen);

            if (!menghapus) {
                panjang++;
                renderSegmen(segmen, panjang);
                if (panjang >= maks) {
                    menghapus = true;
                    setTimeout(jalankanKetik, 4500);
                    return;
                }
                setTimeout(jalankanKetik, 115);
            } else {
                panjang--;
                renderSegmen(segmen, panjang);
                if (panjang <= 0) {
                    menghapus = false;
                    idxFrasa = (idxFrasa + 1) % daftarFrasa.length;
                    setTimeout(jalankanKetik, 650);
                    return;
                }
                setTimeout(jalankanKetik, 65);
            }
        }

        panjang = totalPanjang(daftarFrasa[0]);
        setTimeout(() => {
            menghapus = true;
            jalankanKetik();
        }, 4200);
    }

    function bukaDialog(dlg) {
        if (!dlg) return;
        if (typeof dlg.showModal === 'function') {
            dlg.showModal();
        } else {
            dlg.setAttribute('open', '');
        }
    }

    function tutupDialog(dlg) {
        if (!dlg) return;
        if (typeof dlg.close === 'function') {
            dlg.close();
        } else {
            dlg.removeAttribute('open');
        }
    }

    document.querySelectorAll('[data-buka-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = document.getElementById(btn.dataset.bukaModal);
            bukaDialog(target);
        });
    });

    document.querySelectorAll('.dlg-publik').forEach((dlg) => {
        dlg.querySelectorAll('[data-tutup-modal]').forEach((btn) => {
            btn.addEventListener('click', () => tutupDialog(dlg));
        });
        dlg.addEventListener('click', (e) => {
            if (e.target === dlg) tutupDialog(dlg);
        });
    });

    const halamanPortofolio = document.getElementById('halamanPortofolioPublik');
    const tabBento = document.querySelectorAll('#tabFilterBento .filter-tab');
    const itemBento = document.querySelectorAll('#gridBentoPortofolio .gallery-item');

    function saringBento(kategoriFilter) {
        tabBento.forEach((t) => {
            t.classList.toggle('active', t.dataset.filter === kategoriFilter);
        });

        itemBento.forEach((item) => {
            const kat = item.dataset.kategori;
            const sub = item.dataset.sub;
            const cocok =
                kategoriFilter === 'Semua' ||
                kat === kategoriFilter ||
                sub === kategoriFilter;
            item.classList.toggle('sembunyi', !cocok);
        });
    }

    tabBento.forEach((tab) => {
        tab.addEventListener('click', () => saringBento(tab.dataset.filter));
    });

    if (halamanPortofolio && tabBento.length) {
        const kategoriAwal = halamanPortofolio.dataset.kategoriAwal || 'Semua';
        saringBento(kategoriAwal);
    }

    itemBento.forEach((item) => {
        item.addEventListener('click', (e) => {
            if (e.target.tagName && e.target.tagName.toLowerCase() === 'model-viewer') return;

            const judul = item.dataset.judul;
            const desainer = item.dataset.desainer;
            const deskripsi = item.dataset.deskripsi;
            const sub = item.dataset.sub;
            const url = item.dataset.url;
            const is3d = item.dataset.tipe === '3d';

            const mediaHtml = is3d
                ? `<model-viewer src="${url}" camera-controls auto-rotate style="width:100%;height:320px;background:#ececf0;border-radius:10px;"></model-viewer>`
                : `<img src="${url}" alt="${judul}" style="width:100%;max-height:360px;object-fit:contain;border-radius:10px;background:#f4f4f7;">`;

            Swal.fire({
                title: judul,
                html: `
                    <div class="mb-3">${mediaHtml}</div>
                    <p class="mb-2 text-secondary">${deskripsi}</p>
                    <small class="fw-bold">Kategori: ${sub} &bull; Desainer: ${desainer}</small>
                `,
                width: 620,
                confirmButtonText: 'Tutup',
                buttonsStyling: false,
                customClass: { confirmButton: 'btn-utama' }
            });
        });
    });

    document.querySelectorAll('[data-layar-penuh]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const wadah = document.getElementById(btn.dataset.layarPenuh);
            if (!wadah) return;
            if (!document.fullscreenElement && wadah.requestFullscreen) {
                wadah.requestFullscreen().catch(() => {});
            } else if (document.exitFullscreen) {
                document.exitFullscreen().catch(() => {});
            }
        });
    });

    const slotVa = document.getElementById('slotVirtualAssistant');
    const barVa = document.getElementById('barVirtualAssistant');
    if (slotVa && barVa && 'IntersectionObserver' in window) {
        const pengamatVa = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    barVa.classList.toggle('melayang', !entry.isIntersecting);
                });
            },
            { threshold: 0.15 }
        );
        pengamatVa.observe(slotVa);
    }

    const inputCariReview = document.getElementById('inputCariReview');
    const tombolBintang = document.querySelectorAll('.rv-filter-btn');
    const trackReview = document.getElementById('trackReview');
    const kartuReview = document.querySelectorAll('#trackReview .rv-kartu');
    const pesanReviewKosong = document.getElementById('reviewKosongMsg');
    let bintangAktif = 0;

    function saringReview() {
        const kata = (inputCariReview?.value || '').trim().toLowerCase();
        let tampil = 0;

        kartuReview.forEach((kartu) => {
            const b = Number(kartu.dataset.bintang) || 0;
            const teks = kartu.dataset.pencarian || '';
            const cocokBintang = bintangAktif === 0 || b === bintangAktif;
            const cocokKata = !kata || teks.includes(kata);
            const cocok = cocokBintang && cocokKata;

            kartu.hidden = !cocok;
            if (cocok) tampil++;
        });

        if (pesanReviewKosong) {
            pesanReviewKosong.hidden = tampil > 0;
        }
    }

    tombolBintang.forEach((btn) => {
        btn.addEventListener('click', () => {
            bintangAktif = Number(btn.dataset.bintang) || 0;
            tombolBintang.forEach((b) => b.classList.toggle('active', b === btn));
            saringReview();
        });
    });

    if (inputCariReview) {
        inputCariReview.addEventListener('input', saringReview);
    }

    const btnPrev = document.getElementById('btnReviewPrev');
    const btnNext = document.getElementById('btnReviewNext');
    if (trackReview && btnPrev && btnNext) {
        btnPrev.addEventListener('click', () => {
            trackReview.scrollBy({ left: -340, behavior: 'smooth' });
        });
        btnNext.addEventListener('click', () => {
            trackReview.scrollBy({ left: 340, behavior: 'smooth' });
        });
    }

    const btnToggleDesainer = document.getElementById('btnToggleDesainer');
    const kartuEkstra = document.querySelectorAll('.desainer-ekstra');
    let desainerTerbuka = false;

    if (btnToggleDesainer && kartuEkstra.length) {
        btnToggleDesainer.addEventListener('click', () => {
            desainerTerbuka = !desainerTerbuka;
            kartuEkstra.forEach((k) => {
                k.hidden = !desainerTerbuka;
            });
            btnToggleDesainer.innerHTML = desainerTerbuka
                ? '<span>Tampilkan Lebih Sedikit</span> <i class="fa-solid fa-chevron-up"></i>'
                : '<span>Selengkapnya</span> <i class="fa-solid fa-chevron-down"></i>';
        });
    }
})();
