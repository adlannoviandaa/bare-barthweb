// ==========================================
// AUTH.JS — Animasi Halaman Login & Register
// ==========================================

document.addEventListener("DOMContentLoaded", function () {

    // ==========================================
    // 1. TYPEWRITER UNTUK JUDUL LOGIN
    // ==========================================
    const loginTitle = document.getElementById("login-title");
    if (loginTitle) {
        const text = "THE\nESSENCE\nOF\nPRESENCE.";
        let index = 0;

        function typeWriter() {
            if (index < text.length) {
                if (text.charAt(index) === '\n') {
                    loginTitle.innerHTML += '<br>';
                } else {
                    loginTitle.innerHTML += text.charAt(index);
                }
                index++;
                setTimeout(typeWriter, 150);
            } else {
                loginTitle.classList.remove('typewriter-cursor');
            }
        }
        setTimeout(typeWriter, 1500);
    }

    // ==========================================
    // 2. REVEAL PER HURUF UNTUK JUDUL DAFTAR
    // ==========================================
    const registerTitle = document.getElementById("register-title");
    if (registerTitle) {
        const lines = ["JOIN", "THE", "RITUAL."];

        lines.forEach((line, lineIndex) => {
            const lineDiv = document.createElement("div");
            lineDiv.style.display = "block";

            line.split("").forEach((char, charIndex) => {
                const span = document.createElement("span");
                span.innerText = char;
                span.classList.add("flip-letter");

                const delay = 0.5 + (lineIndex * 0.7) + (charIndex * 0.05);
                span.style.animationDelay = `${delay}s`;

                lineDiv.appendChild(span);
            });

            registerTitle.appendChild(lineDiv);
        });
    }

});
