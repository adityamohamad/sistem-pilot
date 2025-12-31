document.addEventListener("DOMContentLoaded", () => {
    // === 1️⃣ Animasi Angka (Counter Naik) ===
    const counters = document.querySelectorAll(".count");
    counters.forEach(counter => {
        const target = +counter.textContent.trim(); // Ambil angka aslinya
        counter.textContent = "0"; // Mulai dari 0
        let count = 0;
        const speed = 25; // Semakin kecil semakin cepat

        const updateCounter = () => {
            if (count < target) {
                count += Math.ceil(target / 50); // Naik bertahap
                counter.textContent = count > target ? target : count;
                requestAnimationFrame(updateCounter);
            }
        };
        updateCounter();
    });

    // === 2️⃣ Efek Hover pada Card ===
    const cards = document.querySelectorAll(".card");
    cards.forEach(card => {
        card.addEventListener("mouseenter", () => {
            card.style.transform = "scale(1.05)";
            card.style.boxShadow = "0 10px 25px rgba(0,0,0,0.15)";
        });

        card.addEventListener("mouseleave", () => {
            card.style.transform = "scale(1)";
            card.style.boxShadow = "0px 6px 15px rgba(0, 0, 0, 0.1)";
        });
    });

    // === 3️⃣ Animasi Masuk Saat Scroll (Fade In) ===
    const fadeElements = document.querySelectorAll(".card, .dashboard-header");
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = "1";
                entry.target.style.transform = "translateY(0)";
                entry.target.style.transition = "all 0.8s ease";
            }
        });
    }, { threshold: 0.2 });

    fadeElements.forEach(el => {
        el.style.opacity = "0";
        el.style.transform = "translateY(40px)";
        observer.observe(el);
    });

    // === 4️⃣ Background Gradient Bergerak ===
    let gradientPosition = 0;
    const body = document.body;
    setInterval(() => {
        gradientPosition += 1;
        body.style.background = `linear-gradient(${135 + gradientPosition}deg, #eef2f3, #ffffff)`;
    }, 1000);

    // === 5️⃣ Toast Sambutan ===
    const pilotNameElement = document.querySelector(".dashboard-header strong");
    if (pilotNameElement) {
        const pilotName = pilotNameElement.textContent.trim();
        const toast = document.createElement("div");
        toast.className = "pilot-toast";
        toast.innerHTML = `👋 Selamat datang kembali, <b>${pilotName}</b>!`;

        Object.assign(toast.style, {
            position: "fixed",
            bottom: "30px",
            right: "-300px",
            background: "#0d6efd",
            color: "#fff",
            padding: "15px 25px",
            borderRadius: "10px",
            boxShadow: "0 6px 20px rgba(0,0,0,0.2)",
            transition: "right 0.8s ease",
            zIndex: "9999"
        });

        document.body.appendChild(toast);

        // Munculkan toast
        setTimeout(() => (toast.style.right = "30px"), 800);
        // Hilangkan toast setelah 5 detik
        setTimeout(() => (toast.style.right = "-300px"), 6000);
    }
});
