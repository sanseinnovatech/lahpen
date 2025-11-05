document.addEventListener("DOMContentLoaded", function () {
    // Tambahkan elemen lampion
    let lampion = document.createElement("div");
    lampion.className = "lampion";
    lampion.style.top = "10px";
    lampion.style.left = "50%";
    document.body.appendChild(lampion);

    // Tambahkan teks selamat imlek
    let imlekText = document.createElement("div");
    imlekText.className = "imlek-text";
    imlekText.innerText = "🎊 Selamat Tahun Baru Imlek 🎊";
    document.body.appendChild(imlekText);

    // Tambahkan floating button
    let floatingBtn = document.createElement("button");
    floatingBtn.className = "floating-button";
    floatingBtn.innerText = "🎁 Hadiah Imlek";
    document.body.appendChild(floatingBtn);

    // Tambahkan event ketika tombol diklik
    floatingBtn.addEventListener("click", function () {
        alert("Gong Xi Fa Cai! 🎊 Semoga tahun ini membawa kebahagiaan dan keberuntungan!");
    });
});
document.addEventListener("DOMContentLoaded", function () {
    // Tambahkan floating button
    let floatingBtn = document.createElement("button");
    floatingBtn.className = "floating-button";
    floatingBtn.innerText = "🎁 Hadiah Imlek";
    document.body.appendChild(floatingBtn);

    // Tambahkan event ketika tombol diklik
    floatingBtn.addEventListener("click", function () {
        alert("Gong Xi Fa Cai! 🎊 Semoga tahun ini membawa kebahagiaan dan keberuntungan!");
    });
});
