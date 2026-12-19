/**
 * SIMASET — Interaksi Progresif, Validasi, Sorting, Filtering & SweetAlert2.
 *
 * Memenuhi FR-C.1, FR-C.2, FR-C.3, dan NFR-I.8:
 * - Seluruh notifikasi sukses/gagal dan konfirmasi penghapusan memakai SweetAlert2.
 * - Tidak menggunakan alert() atau confirm() bawaan browser.
 * - Progressive enhancement: sidebar collapse, view switcher, filter status,
 *   pencarian cepat + shortcut '/', sorting tabel, penghitung karakter, dan
 *   kalkulasi pratinjau nilai produk.
 */

(function () {
    'use strict';

    const SWAL_CUSTOM_CLASS = {
        popup: 'simaset-swal-popup',
        title: 'simaset-swal-title',
        htmlContainer: 'simaset-swal-text',
        confirmButton: 'btn btn-primary px-4',
        cancelButton: 'btn btn-outline-secondary px-4'
    };

    /**
     * Menampilkan notifikasi flash dari server menggunakan SweetAlert2.
     */
    function initFlashAlert() {
        const flashEl = document.getElementById('simaset-flash-data');
        if (!flashEl || typeof Swal === 'undefined') {
            return;
        }

        const type = flashEl.getAttribute('data-type') || 'info';
        const title = flashEl.getAttribute('data-title') || 'Informasi';
        const message = flashEl.getAttribute('data-message') || '';

        Swal.fire({
            icon: type,
            title: title,
            text: message,
            confirmButtonText: 'OK',
            customClass: SWAL_CUSTOM_CLASS,
            buttonsStyling: false
        }).then(function () {
            // Arahkan fokus ke ringkasan error (aksesibilitas WCAG) jika ada error form
            const errorSummary = document.querySelector('.js-error-summary');
            if (errorSummary) {
                errorSummary.focus();
            }
        });
    }

    /**
     * Dialog konfirmasi penghapusan SweetAlert2 (FR-C.2, SRS Bab 8.D).
     */
    function initDeleteConfirmation() {
        document.querySelectorAll('.js-delete-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                if (typeof Swal === 'undefined') {
                    return;
                }

                const itemName = form.getAttribute('data-item-name') || 'data ini';
                const itemType = form.getAttribute('data-item-type') || 'data';

                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    text: 'Apakah Anda yakin ingin menghapus ' + itemType + ' "' + itemName + '"? Tindakan ini tidak dapat dibatalkan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    customClass: {
                        popup: 'simaset-swal-popup',
                        title: 'simaset-swal-title',
                        htmlContainer: 'simaset-swal-text',
                        confirmButton: 'btn btn-danger ms-2 px-4',
                        cancelButton: 'btn btn-outline-secondary px-4'
                    },
                    buttonsStyling: false
                }).then(function (result) {
                    if (result.isConfirmed) {
                        const submitBtn = form.querySelector('button[type="submit"]');
                        if (submitBtn) {
                            submitBtn.disabled = true;
                            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
                        }
                        form.submit();
                    }
                });
            });
        });
    }

    /**
     * Toggle collapse sidebar desktop dengan penyimpanan preferensi di localStorage.
     */
    function initSidebarCollapse() {
        const toggleBtn = document.getElementById('js-sidebar-toggle');
        if (!toggleBtn) {
            return;
        }

        try {
            if (localStorage.getItem('simaset_sidebar_collapsed') === '1') {
                document.body.classList.add('sidebar-collapsed');
            }
        } catch (e) {
            // Abaikan jika storage diblokir browser
        }

        toggleBtn.addEventListener('click', function () {
            const collapsed = document.body.classList.toggle('sidebar-collapsed');
            try {
                localStorage.setItem('simaset_sidebar_collapsed', collapsed ? '1' : '0');
            } catch (e) {
                // Abaikan jika storage diblokir browser
            }
        });
    }

    /**
     * Progressive view switcher pada Dashboard (Semua Data / Pengguna / Produk).
     */
    function initDashboardSwitcher() {
        const buttons = document.querySelectorAll('.js-view-switch');
        const sections = document.querySelectorAll('.js-dashboard-section');
        if (!buttons.length || !sections.length) {
            return;
        }

        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const view = btn.getAttribute('data-view') || 'all';

                buttons.forEach(function (b) {
                    const isActive = b === btn;
                    b.classList.toggle('active', isActive);
                    b.setAttribute('aria-selected', isActive ? 'true' : 'false');
                });

                sections.forEach(function (sec) {
                    const secName = sec.getAttribute('data-section');
                    sec.style.display = (view === 'all' || view === secName) ? '' : 'none';
                });
            });
        });
    }

    /**
     * Menerapkan gabungan filter teks pencarian dan filter status stok pada tbody.
     */
    function applyTableFilters(tbodySelector) {
        const tbody = document.querySelector(tbodySelector);
        if (!tbody) {
            return;
        }

        const searchInput = document.querySelector('.js-table-search[data-target="' + tbodySelector + '"]');
        const activeFilterBtn = document.querySelector('.js-status-filter.active[data-target="' + tbodySelector + '"]');

        const keyword = searchInput ? searchInput.value.trim().toLowerCase() : '';
        const statusFilter = activeFilterBtn ? (activeFilterBtn.getAttribute('data-status') || 'all') : 'all';

        const rows = tbody.querySelectorAll('tr[data-search-row]');
        let visibleCount = 0;

        rows.forEach(function (row) {
            const textMatch = keyword === '' || row.textContent.toLowerCase().indexOf(keyword) !== -1;
            const rowStatus = row.getAttribute('data-status') || '';
            const statusMatch = statusFilter === 'all' || rowStatus === statusFilter;
            const show = textMatch && statusMatch;
            row.style.display = show ? '' : 'none';
            if (show) {
                visibleCount++;
            }
        });

        const noMatchRow = tbody.querySelector('tr.js-no-search-match');
        if (noMatchRow) {
            noMatchRow.style.display = (rows.length > 0 && visibleCount === 0) ? '' : 'none';
        }

        const counterEl = document.querySelector('.js-result-count[data-for="' + tbodySelector + '"]');
        if (counterEl) {
            counterEl.textContent = String(visibleCount);
        }
    }

    /**
     * Pencarian tabel, filter status stok, tombol reset, serta shortcut keyboard '/'.
     */
    function initTableFiltering() {
        document.querySelectorAll('.js-table-search').forEach(function (input) {
            const target = input.getAttribute('data-target');
            if (!target) {
                return;
            }
            input.addEventListener('input', function () {
                applyTableFilters(target);
            });
        });

        document.querySelectorAll('.js-status-filter').forEach(function (btn) {
            const target = btn.getAttribute('data-target');
            if (!target) {
                return;
            }
            btn.addEventListener('click', function () {
                document.querySelectorAll('.js-status-filter[data-target="' + target + '"]').forEach(function (other) {
                    other.classList.remove('active');
                });
                btn.classList.add('active');
                applyTableFilters(target);
            });
        });

        document.querySelectorAll('.js-reset-search').forEach(function (resetBtn) {
            const target = resetBtn.getAttribute('data-target');
            if (!target) {
                return;
            }
            resetBtn.addEventListener('click', function () {
                const searchInput = document.querySelector('.js-table-search[data-target="' + target + '"]');
                if (searchInput) {
                    searchInput.value = '';
                }
                const allBtn = document.querySelector('.js-status-filter[data-target="' + target + '"][data-status="all"]');
                if (allBtn) {
                    document.querySelectorAll('.js-status-filter[data-target="' + target + '"]').forEach(function (b) {
                        b.classList.remove('active');
                    });
                    allBtn.classList.add('active');
                }
                applyTableFilters(target);
            });
        });

        // Shortcut keyboard '/' untuk langsung fokus ke kolom pencarian pertama yang terlihat
        document.addEventListener('keydown', function (event) {
            if (event.key !== '/' || event.ctrlKey || event.metaKey || event.altKey) {
                return;
            }
            const tag = (document.activeElement && document.activeElement.tagName) || '';
            if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') {
                return;
            }
            const visibleSearch = Array.from(document.querySelectorAll('.js-table-search')).find(function (el) {
                return el.offsetParent !== null;
            });
            if (visibleSearch) {
                event.preventDefault();
                visibleSearch.focus();
            }
        });
    }

    /**
     * Progressive sorting kolom pada tabel (klik header kolom untuk urut naik/turun).
     */
    function initTableSorting() {
        document.querySelectorAll('.js-sortable-table').forEach(function (table) {
            const headers = table.querySelectorAll('thead th.sortable');
            const tbody = table.querySelector('tbody');
            if (!headers.length || !tbody) {
                return;
            }

            headers.forEach(function (th) {
                th.addEventListener('click', function () {
                    const colIdx = parseInt(th.getAttribute('data-sort-col') || '0', 10);
                    const sortType = th.getAttribute('data-sort-type') || 'text';
                    const isAsc = !th.classList.contains('sort-asc');

                    headers.forEach(function (other) {
                        other.classList.remove('sort-asc', 'sort-desc');
                        const icon = other.querySelector('.sort-indicator');
                        if (icon) {
                            icon.className = 'bi bi-chevron-expand sort-indicator';
                        }
                    });

                    th.classList.add(isAsc ? 'sort-asc' : 'sort-desc');
                    const icon = th.querySelector('.sort-indicator');
                    if (icon) {
                        icon.className = isAsc ? 'bi bi-chevron-up sort-indicator' : 'bi bi-chevron-down sort-indicator';
                    }

                    const dataRows = Array.from(tbody.querySelectorAll('tr[data-search-row]'));
                    dataRows.sort(function (rowA, rowB) {
                        const cellA = rowA.children[colIdx];
                        const cellB = rowB.children[colIdx];
                        const valA = cellA ? (cellA.getAttribute('data-sort-value') || cellA.textContent.trim()) : '';
                        const valB = cellB ? (cellB.getAttribute('data-sort-value') || cellB.textContent.trim()) : '';

                        if (sortType === 'number') {
                            const numA = parseFloat(valA) || 0;
                            const numB = parseFloat(valB) || 0;
                            return isAsc ? numA - numB : numB - numA;
                        }
                        return isAsc ? valA.localeCompare(valB, 'id') : valB.localeCompare(valA, 'id');
                    });

                    const noMatchRow = tbody.querySelector('tr.js-no-search-match');
                    dataRows.forEach(function (row) {
                        if (noMatchRow) {
                            tbody.insertBefore(row, noMatchRow);
                        } else {
                            tbody.appendChild(row);
                        }
                    });
                });
            });
        });
    }

    /**
     * Validasi HTML5 dan loading state saat form disubmit.
     */
    function initFormEnhancements() {
        document.querySelectorAll('.js-simaset-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                    form.classList.add('was-validated');
                    return;
                }

                const submitBtn = form.querySelector('.js-submit-btn');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    const loadingText = submitBtn.getAttribute('data-loading-text') || 'Menyimpan...';
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' + loadingText;
                }
            });
        });

        // Penghitung karakter real-time
        document.querySelectorAll('.js-char-input').forEach(function (input) {
            const id = input.getAttribute('id');
            const counter = document.querySelector('[data-counter-for="' + id + '"]');
            if (!counter) {
                return;
            }
            const max = input.getAttribute('maxlength') || '100';
            input.addEventListener('input', function () {
                counter.textContent = input.value.length + '/' + max;
            });
        });

        // Pratinjau nilai persediaan produk secara live (harga × stok)
        const previewBox = document.getElementById('js-produk-preview');
        const hargaInput = document.getElementById('harga');
        const stokInput = document.getElementById('stok');
        if (previewBox && hargaInput && stokInput) {
            const formulaEl = document.getElementById('js-preview-formula');
            const totalEl = document.getElementById('js-preview-total');
            const fmtId = new Intl.NumberFormat('id-ID');

            function updatePreview() {
                const rawH = hargaInput.value.trim();
                const rawS = stokInput.value.trim();
                if (/^\d+$/.test(rawH) && /^\d+$/.test(rawS)) {
                    const h = parseInt(rawH, 10);
                    const s = parseInt(rawS, 10);
                    formulaEl.textContent = 'Rp ' + fmtId.format(h) + ' \u00d7 ' + fmtId.format(s) + ' unit';
                    totalEl.textContent = 'Rp ' + fmtId.format(h * s);
                } else {
                    formulaEl.textContent = 'Masukkan harga dan stok berupa bilangan bulat (\u2265 0)';
                    totalEl.textContent = 'Rp 0';
                }
            }

            hargaInput.addEventListener('input', updatePreview);
            stokInput.addEventListener('input', updatePreview);
            updatePreview();
        }
    }

    /**
     * Merender 4 mini chart interaktif berbasis SVG murni pada kartu KPI Dashboard.
     */
    function initKpiCharts() {
        const dataEl = document.getElementById('simaset-kpi-charts-data');
        if (!dataEl) {
            return;
        }

        let payload;
        try {
            payload = JSON.parse(dataEl.textContent || '{}');
        } catch (e) {
            return;
        }

        const SVG_NS = 'http://www.w3.org/2000/svg';
        const fmtId = new Intl.NumberFormat('id-ID');

        function createSvgEl(tag, attrs) {
            const el = document.createElementNS(SVG_NS, tag);
            Object.keys(attrs || {}).forEach(function (k) {
                el.setAttribute(k, String(attrs[k]));
            });
            return el;
        }

        function attachTooltip(container) {
            const tip = document.createElement('div');
            tip.className = 'kpi-chart-tooltip';
            tip.setAttribute('role', 'tooltip');
            container.appendChild(tip);

            function show(text) {
                tip.textContent = text;
                tip.classList.add('visible');
            }
            function hide() {
                tip.classList.remove('visible');
            }
            return { show: show, hide: hide };
        }

        function bindHoverAndFocus(el, tip, text) {
            el.setAttribute('tabindex', '0');
            el.setAttribute('aria-label', text);
            el.addEventListener('mouseenter', function () { tip.show(text); });
            el.addEventListener('mouseleave', function () { tip.hide(); });
            el.addEventListener('focus', function () { tip.show(text); });
            el.addEventListener('blur', function () { tip.hide(); });
        }

        function renderEmpty(container, msg) {
            container.innerHTML = '<div class="kpi-chart-empty">' + msg + '</div>';
        }

        // 1. Area Sparkline Chart (Total Pengguna & Estimasi Nilai Aset)
        function renderAreaSparkline(container, items, strokeColor, gradId, valueFormatter) {
            if (!container) {
                return;
            }
            if (!items || !items.length) {
                renderEmpty(container, 'Belum ada data');
                return;
            }

            const tip = attachTooltip(container);
            const W = 240;
            const H = 54;
            const padX = 8;
            const padTop = 8;
            const padBottom = 6;
            const plotW = W - padX * 2;
            const plotH = H - padTop - padBottom;

            const values = items.map(function (d) { return Number(d.value) || 0; });
            const maxVal = Math.max.apply(null, values.concat([1]));
            const minVal = Math.min.apply(null, values.concat([0]));
            const span = Math.max(maxVal - minVal, 1);

            const coords = items.map(function (d, i) {
                const x = items.length === 1
                    ? padX + plotW / 2
                    : padX + (i / (items.length - 1)) * plotW;
                const y = padTop + plotH - (((Number(d.value) || 0) - minVal) / span) * plotH;
                return { x: Number(x.toFixed(1)), y: Number(y.toFixed(1)), item: d };
            });

            const svg = createSvgEl('svg', { viewBox: '0 0 ' + W + ' ' + H, class: 'kpi-chart-svg' });

            // Gradient area fill
            const defs = createSvgEl('defs', {});
            const grad = createSvgEl('linearGradient', { id: gradId, x1: '0', y1: '0', x2: '0', y2: '1' });
            grad.appendChild(createSvgEl('stop', { offset: '0%', 'stop-color': strokeColor, 'stop-opacity': '0.20' }));
            grad.appendChild(createSvgEl('stop', { offset: '100%', 'stop-color': strokeColor, 'stop-opacity': '0.01' }));
            defs.appendChild(grad);
            svg.appendChild(defs);

            // Baseline halus
            svg.appendChild(createSvgEl('line', {
                x1: padX, y1: H - padBottom, x2: W - padX, y2: H - padBottom,
                stroke: '#E2E8F0', 'stroke-width': '1'
            }));

            if (coords.length > 1) {
                const linePts = coords.map(function (c) { return c.x + ',' + c.y; }).join(' ');
                const areaD = 'M ' + coords[0].x + ' ' + (H - padBottom)
                    + ' L ' + coords.map(function (c) { return c.x + ' ' + c.y; }).join(' L ')
                    + ' L ' + coords[coords.length - 1].x + ' ' + (H - padBottom) + ' Z';

                svg.appendChild(createSvgEl('path', { d: areaD, fill: 'url(#' + gradId + ')' }));
                svg.appendChild(createSvgEl('polyline', {
                    points: linePts,
                    fill: 'none',
                    stroke: strokeColor,
                    'stroke-width': '2',
                    'stroke-linecap': 'round',
                    'stroke-linejoin': 'round'
                }));
            }

            coords.forEach(function (c) {
                const dot = createSvgEl('circle', {
                    cx: c.x, cy: c.y, r: '3.6',
                    fill: '#FFFFFF',
                    stroke: strokeColor,
                    'stroke-width': '2',
                    class: 'kpi-chart-dot'
                });
                bindHoverAndFocus(dot, tip, c.item.label + ': ' + valueFormatter(c.item.value));
                svg.appendChild(dot);
            });

            container.appendChild(svg);
        }

        // 2. Mini Donut Chart + Legend (Total Produk berdasarkan Status Stok)
        function renderDonutChart(container, slices) {
            if (!container) {
                return;
            }
            const total = (slices || []).reduce(function (acc, s) { return acc + (Number(s.value) || 0); }, 0);
            if (total === 0) {
                renderEmpty(container, 'Belum ada data');
                return;
            }

            const tip = attachTooltip(container);
            const layout = document.createElement('div');
            layout.className = 'kpi-donut-layout';

            const size = 54;
            const cx = size / 2;
            const cy = size / 2;
            const r = 20;
            const circumference = 2 * Math.PI * r;

            const svg = createSvgEl('svg', { viewBox: '0 0 ' + size + ' ' + size, class: 'kpi-donut-svg' });
            svg.appendChild(createSvgEl('circle', {
                cx: cx, cy: cy, r: r, fill: 'none', stroke: '#F1F5F9', 'stroke-width': '7'
            }));

            let offset = 0;
            slices.forEach(function (s) {
                const val = Number(s.value) || 0;
                if (val <= 0) {
                    return;
                }
                const pct = Math.round((val / total) * 100);
                const segLen = (val / total) * circumference;
                const circle = createSvgEl('circle', {
                    cx: cx, cy: cy, r: r,
                    fill: 'none',
                    stroke: s.color,
                    'stroke-width': '7',
                    'stroke-dasharray': segLen.toFixed(2) + ' ' + (circumference - segLen).toFixed(2),
                    'stroke-dashoffset': (-offset).toFixed(2),
                    transform: 'rotate(-90 ' + cx + ' ' + cy + ')',
                    class: 'kpi-donut-seg'
                });
                bindHoverAndFocus(circle, tip, s.label + ': ' + val + ' produk (' + pct + '%)');
                svg.appendChild(circle);
                offset += segLen;
            });

            const centerTxt = createSvgEl('text', {
                x: cx, y: cy + 3.5, 'text-anchor': 'middle',
                'font-size': '10.5', 'font-weight': '700', fill: '#0F172A',
                class: 'font-mono-num'
            });
            centerTxt.textContent = String(total);
            svg.appendChild(centerTxt);
            layout.appendChild(svg);

            const legend = document.createElement('div');
            legend.className = 'kpi-donut-legend';
            slices.forEach(function (s) {
                const row = document.createElement('div');
                row.className = 'kpi-legend-item';
                row.innerHTML =
                    '<span class="kpi-legend-label"><span class="kpi-legend-dot" style="background-color:' + s.color + '"></span>'
                    + '<span>' + s.label + '</span></span>'
                    + '<span class="font-mono-num fw-semibold text-dark">' + s.value + '</span>';
                legend.appendChild(row);
            });
            layout.appendChild(legend);

            container.appendChild(layout);
        }

        // 3. Mini Bar Chart (Total Unit Stok per Produk)
        function renderBarChart(container, items) {
            if (!container) {
                return;
            }
            if (!items || !items.length) {
                renderEmpty(container, 'Belum ada data');
                return;
            }

            const tip = attachTooltip(container);
            const W = 240;
            const H = 54;
            const padX = 6;
            const padTop = 6;
            const padBottom = 4;
            const plotW = W - padX * 2;
            const plotH = H - padTop - padBottom;

            const maxVal = Math.max.apply(null, items.map(function (d) { return Number(d.value) || 0; }).concat([1]));
            const gap = 6;
            const barW = Math.max(8, Math.min(28, (plotW - gap * (items.length - 1)) / items.length));
            const totalBarsW = items.length * barW + (items.length - 1) * gap;
            const startX = padX + (plotW - totalBarsW) / 2;

            const svg = createSvgEl('svg', { viewBox: '0 0 ' + W + ' ' + H, class: 'kpi-chart-svg' });
            svg.appendChild(createSvgEl('line', {
                x1: padX, y1: H - padBottom, x2: W - padX, y2: H - padBottom,
                stroke: '#E2E8F0', 'stroke-width': '1'
            }));

            items.forEach(function (d, i) {
                const val = Number(d.value) || 0;
                const barH = Math.max(4, (val / maxVal) * plotH);
                const x = startX + i * (barW + gap);
                const y = H - padBottom - barH;

                const rect = createSvgEl('rect', {
                    x: x.toFixed(1),
                    y: y.toFixed(1),
                    width: barW.toFixed(1),
                    height: barH.toFixed(1),
                    rx: '3',
                    fill: d.color || '#D97706',
                    class: 'kpi-chart-bar'
                });
                bindHoverAndFocus(rect, tip, d.label + ': ' + fmtId.format(val) + ' unit (' + d.status + ')');
                svg.appendChild(rect);
            });

            container.appendChild(svg);
        }

        renderAreaSparkline(
            document.getElementById('kpi-chart-pengguna'),
            payload.pengguna,
            '#2563EB',
            'simasetGradUser',
            function (v) { return 'Pengguna ke-' + fmtId.format(v); }
        );

        renderDonutChart(
            document.getElementById('kpi-chart-produk'),
            payload.produkStatus
        );

        renderBarChart(
            document.getElementById('kpi-chart-stok'),
            payload.stok
        );

        renderAreaSparkline(
            document.getElementById('kpi-chart-nilai'),
            payload.nilai,
            '#059669',
            'simasetGradAsset',
            function (v) { return 'Rp ' + fmtId.format(v); }
        );
    }

    document.addEventListener('DOMContentLoaded', function () {
        initFlashAlert();
        initDeleteConfirmation();
        initSidebarCollapse();
        initDashboardSwitcher();
        initTableFiltering();
        initTableSorting();
        initFormEnhancements();
        initKpiCharts();
    });
})();
