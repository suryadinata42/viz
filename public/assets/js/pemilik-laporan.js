/* Panel Pemilik — Chart.js, validasi rentang tanggal, dan pencarian cepat tabel (100% data MySQL, tanpa dummy/localStorage) */
(function () {
    'use strict';

    function initGrafikTren() {
        var canvas = document.getElementById('grafikTrenPemilik');
        var dataEl = document.getElementById('dataGrafikTrenPemilik');
        if (!canvas || !dataEl || typeof window.Chart === 'undefined') {
            return;
        }

        var payload = null;
        try {
            payload = JSON.parse(dataEl.textContent || '{}');
        } catch (e) {
            return;
        }

        var labels = Array.isArray(payload.labels) ? payload.labels : [];
        var pesanan = Array.isArray(payload.pesanan) ? payload.pesanan : [];
        var pendapatan = Array.isArray(payload.pendapatan) ? payload.pendapatan : [];

        if (!labels.length) {
            return;
        }

        new window.Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Jumlah Pesanan',
                        data: pesanan,
                        backgroundColor: 'rgba(15, 23, 42, 0.85)',
                        borderRadius: 6,
                        yAxisID: 'yPesanan'
                    },
                    {
                        label: 'Pendapatan (Rp)',
                        data: pendapatan,
                        backgroundColor: 'rgba(34, 197, 94, 0.78)',
                        borderRadius: 6,
                        yAxisID: 'yPendapatan'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                var val = Number(ctx.raw || 0);
                                if (ctx.dataset.yAxisID === 'yPendapatan') {
                                    return ctx.dataset.label + ': Rp ' + val.toLocaleString('id-ID');
                                }
                                return ctx.dataset.label + ': ' + val + ' pesanan';
                            }
                        }
                    }
                },
                scales: {
                    yPesanan: {
                        type: 'linear',
                        position: 'left',
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        title: { display: true, text: 'Pesanan' }
                    },
                    yPendapatan: {
                        type: 'linear',
                        position: 'right',
                        beginAtZero: true,
                        grid: { drawOnChartArea: false },
                        ticks: {
                            callback: function (value) {
                                return 'Rp ' + Number(value).toLocaleString('id-ID');
                            }
                        },
                        title: { display: true, text: 'Pendapatan (Rp)' }
                    }
                }
            }
        });
    }

    function initValidasiTanggal() {
        document.querySelectorAll('.form-filter-tanggal-pemilik').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                var inputDari = form.querySelector('input[name="dari"]');
                var inputSampai = form.querySelector('input[name="sampai"]');
                if (inputDari && inputSampai && inputDari.value && inputSampai.value && inputDari.value > inputSampai.value) {
                    e.preventDefault();
                    if (typeof window.Swal !== 'undefined') {
                        window.Swal.fire({
                            icon: 'warning',
                            title: 'Rentang Tanggal Tidak Valid',
                            text: 'Tanggal awal tidak boleh melebihi tanggal akhir.',
                            background: '#FFCB56',
                            color: '#3D2800',
                            iconColor: '#3D2800',
                            confirmButtonText: 'Perbaiki',
                            buttonsStyling: false,
                            customClass: { confirmButton: 'ad-btn gelap' }
                        });
                    } else {
                        alert('Tanggal awal tidak boleh melebihi tanggal akhir.');
                    }
                }
            });
        });
    }

    function initPencarianCepat(inputId, tabelId, counterId) {
        var input = document.getElementById(inputId);
        var tabel = document.getElementById(tabelId);
        var counter = document.getElementById(counterId);
        if (!input || !tabel) {
            return;
        }

        input.addEventListener('input', function () {
            var q = (input.value || '').trim().toLowerCase();
            var rows = tabel.querySelectorAll('tbody tr[data-cari]');
            var tampil = 0;

            rows.forEach(function (tr) {
                var hay = tr.getAttribute('data-cari') || '';
                var cocok = q === '' || hay.indexOf(q) !== -1;
                tr.style.display = cocok ? '' : 'none';
                if (cocok) {
                    tampil++;
                }
            });

            if (counter) {
                counter.textContent = String(tampil);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initGrafikTren();
        initValidasiTanggal();
        initPencarianCepat('cariPemesananPemilik', 'tabelPemesananPemilik', 'hitungBarisPemesanan');
        initPencarianCepat('cariKeuanganPemilik', 'tabelKeuanganPemilik', 'hitungBarisKeuangan');
        initPencarianCepat('cariProyekPemilik', 'tabelProyekPemilik', 'hitungBarisProyek');
        initPencarianCepat('cariKomplainPemilik', 'tabelKomplainPemilik', 'hitungBarisKomplain');
    });
})();
