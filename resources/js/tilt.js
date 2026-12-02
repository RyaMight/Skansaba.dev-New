// 3D tilt mengikuti kursor untuk elemen [data-tilt] (kartu prestasi dkk).
// Style originkit.dev "functional/tilt — cards & badges": kartu miring halus
// mengikuti posisi pointer, lalu kembali mulus saat kursor keluar.
//
// Vanilla + event listener per elemen: aman untuk konten yang dirender
// belakangan (Livewire mount ulang / navigate) tanpa dependensi Alpine.
function initTilt() {
    // Hormati preferensi pengguna: tidak miring kalau reduced-motion,
    // dan hanya aktif di perangkat yang memang punya hover pointer halus
    // (desktop/trackpad). Layar sentuh murni tetap dapat tap biasa.
    if (
        window.matchMedia("(prefers-reduced-motion: reduce)").matches ||
        !window.matchMedia("(hover: hover) and (pointer: fine)").matches
    ) {
        return;
    }

    const MAX_TILT = 12;

    const onPointerEnter = (event) => {
        const el = event.currentTarget;
        el.style.transition = "transform 140ms ease-out";
    };

    const onPointerMove = (event) => {
        const el = event.currentTarget;
        const rect = el.getBoundingClientRect();
        if (rect.width === 0 || rect.height === 0) return;

        // Posisi pointer relatif ke tengah kartu (0..1)
        const px = (event.clientX - rect.left) / rect.width;
        const py = (event.clientY - rect.top) / rect.height;

        const rx = (0.5 - py) * 2 * MAX_TILT;
        const ry = (px - 0.5) * 2 * MAX_TILT;

        // Posisi glare (dipakai CSS ::after di .tilt-card)
        el.style.setProperty("--tilt-x", `${(px * 100).toFixed(2)}%`);
        el.style.setProperty("--tilt-y", `${(py * 100).toFixed(2)}%`);
        el.style.transition = "transform 140ms ease-out";
        el.style.transform =
            `perspective(1000px) rotateX(${rx.toFixed(2)}deg) ` +
            `rotateY(${ry.toFixed(2)}deg) scale(1.015)`;
    };

    const onPointerLeave = (event) => {
        const el = event.currentTarget;
        // Kembali pelan (mulus) memakai ease yang sama dengan reveal landing
        el.style.transition = "transform 640ms cubic-bezier(0.22, 1, 0.36, 1)";
        el.style.transform = "perspective(1000px) rotateX(0deg) rotateY(0deg) scale(1)";
    };

    const bind = () => {
        document.querySelectorAll("[data-tilt]:not([data-tilt-ready])").forEach((el) => {
            el.dataset.tiltReady = "1";
            el.addEventListener("pointerenter", onPointerEnter);
            el.addEventListener("pointermove", onPointerMove);
            el.addEventListener("pointerleave", onPointerLeave);
        });
    };

    bind();
    document.addEventListener("livewire:navigated", bind);
}

document.addEventListener("DOMContentLoaded", initTilt);
