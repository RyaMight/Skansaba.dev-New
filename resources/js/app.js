// Livewire already includes Alpine.js and persist plugin
// No need to import Alpine separately

// Import Croppie for image cropping component
import Croppie from "croppie";
import "./theme-melt";
import "./tilt";

// Make Croppie globally available for Alpine components
window.Croppie = Croppie;

// Debug: Verify Croppie is loaded
console.log("Croppie loaded:", typeof Croppie !== "undefined");

// ============================================
// Reveal on scroll (landing page animasi)
// ============================================
// Catatan: komponen carousel landing page (landingSlider, karyaCarousel)
// sengaja ditulis inline via x-data di beranda.blade.php, karena Alpine
// (dari Livewire) start sebelum module app.js dieksekusi — registrasi
// via Alpine.data() tidak akan pernah terpanggil.

function initRevealOnScroll() {
    const revealEls = document.querySelectorAll("[data-reveal]:not(.is-visible)");

    if (!revealEls.length) return;

    // Urutan reveal per section dipakai untuk stagger: blok yang masuk
    // viewport bersama-sama muncul berurutan, bukan serentak.
    const revealedCount = new WeakMap();

    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                const el = entry.target;

                // Tampilkan saat masuk viewport. Bila elemen sudah terlewati
                // ke atas viewport (scroll cepat / lompat anchor), langsung
                // tampilkan agar tidak "nyangkut" transparan.
                const passedAbove = entry.boundingClientRect.top < 0;
                if (!entry.isIntersecting && !passedAbove) return;

                const scope = el.closest("section, footer") || document.body;
                const index = revealedCount.get(scope) || 0;
                revealedCount.set(scope, index + 1);

                // Naik bertahap, dibatasi agar tidak terasa lambat.
                el.style.setProperty(
                    "--reveal-delay",
                    `${Math.min(index * 70, 280)}ms`
                );

                el.classList.add("is-visible");
                io.unobserve(el);

                // Lepas will-change setelah animasi selesai (hemat GPU).
                el.addEventListener(
                    "transitionend",
                    () => {
                        el.style.willChange = "auto";
                    },
                    { once: true }
                );
            });
        },
        { threshold: 0.12, rootMargin: "0px 0px -40px 0px" }
    );

    revealEls.forEach((el) => io.observe(el));
}

document.addEventListener("DOMContentLoaded", initRevealOnScroll);
document.addEventListener("livewire:navigated", initRevealOnScroll);

// ============================================
// Struktur organisasi: slide-in dari kiri/kanan
// ============================================
// Berbeda dari reveal biasa: elemen BISA keluar lagi saat
// scroll naik melewati batas, sehingga animasi terasa
// "hidup" setiap kali user scroll ulang (bi-directional).
function initStrukturScroll() {
    const rows = document.querySelectorAll(".strutur-row");

    if (!rows.length) return;

    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    // Masuk: slide-in ke posisi normal
                    entry.target.classList.add("is-visible");
                } else if (
                    entry.boundingClientRect.top > 0
                ) {
                    // Keluar: hanya saat elemen kembali di bawah viewport
                    // (scroll naik) — biarkan animasi replay.
                    entry.target.classList.remove("is-visible");
                }
            });
        },
        { threshold: 0.18, rootMargin: "0px 0px -60px 0px" }
    );

    rows.forEach((el) => io.observe(el));
}

document.addEventListener("DOMContentLoaded", initStrukturScroll);
document.addEventListener("livewire:navigated", initStrukturScroll);

// ============================================
// Halaman Prestasi: animasi "deck" saat membuka halaman
// ============================================
// Kartu menumpuk di tengah grid (pile) dengan rotasi/scatter deterministik,
// lalu menyebar satu per satu ke posisi aslinya (FLIP) — mirip presets
// "deck carousel". Hover kartu tetap zoom + kilau (bukan membalik).
function initPrestasiDeck() {
    document
        .querySelectorAll("[data-prestasi-deck]:not([data-deck-played])")
        .forEach((root) => {
            root.setAttribute("data-deck-played", "1");
            window.playPrestasiDeck(root);
        });
}

window.playPrestasiDeck = function (root) {
    if (!root) return;

    const cards = Array.from(root.querySelectorAll("[data-prestasi-card]"));
    if (cards.length < 2) return; // satu kartu → tidak perlu pile
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

    const rootRect = root.getBoundingClientRect();
    const rects = cards.map((el) => el.getBoundingClientRect());
    const centerX = rootRect.left + rootRect.width / 2;
    const centerY = rootRect.top + Math.min(rootRect.height * 0.22, 200);

    // 1) Sinkron: tumpuk semua kartu di tengah (pile) sebelum paint berikutnya.
    cards.forEach((card, i) => {
        const r = rects[i];
        const dx = centerX - (r.left + r.width / 2);
        const dy = centerY - (r.top + r.height / 2);
        const tilt = Math.sin(i * 2.399) * 9; // deterministik, terlihat sama tiap load
        card.style.transition = "none";
        card.style.willChange = "transform, opacity";
        card.style.zIndex = String(20 + i);
        card.style.transform = `translate(${(dx + Math.sin(i * 1.7) * 12).toFixed(1)}px, ${(dy + Math.cos(i * 2.1) * 9).toFixed(1)}px) rotate(${tilt.toFixed(2)}deg) scale(1.05)`;
    });

    // 2) Setelah masuk viewport: lepas satu per satu (stagger) ke posisi asli.
    const deal = () => {
        void root.offsetWidth; // paksa reflow sebelum transisi

        const dur = 760;
        const step = Math.min(60, 520 / cards.length);
        cards.forEach((card, i) => {
            card.style.transition = `transform ${dur}ms cubic-bezier(0.34, 1.28, 0.5, 1), opacity 460ms ease`;
            card.style.transitionDelay = `${Math.round(i * step)}ms`;
            card.style.transform = "";
            card.style.opacity = "1";
        });

        // Bersihkan inline style agar hover (scale) & tema jalan normal.
        window.setTimeout(
            () => {
                cards.forEach((card) => {
                    card.style.transition = "";
                    card.style.transitionDelay = "";
                    card.style.transform = "";
                    card.style.opacity = "";
                    card.style.willChange = "";
                    card.style.zIndex = "";
                });
            },
            dur + cards.length * step + 200
        );
    };

    if ("IntersectionObserver" in window) {
        const io = new IntersectionObserver(
            (entries) => {
                if (entries.some((e) => e.isIntersecting)) {
                    io.disconnect();
                    deal();
                }
            },
            { threshold: 0.1, rootMargin: "0px 0px -8% 0px" }
        );
        io.observe(root);
    } else {
        deal();
    }
};

initPrestasiDeck();
document.addEventListener("livewire:navigated", initPrestasiDeck);
