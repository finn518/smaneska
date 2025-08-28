// --- DATA SISWA DARI SHEETDB ---
let siswaPerKelas = {};
let isDataLoaded = false;

// --- DATA PELANGGARAN DAN SKOR ---
const dataPelanggaran = {
  sikap: {
    "Mencoret-coret atau mengotori dinding, pintu, meja, kursi, pagar sekolah.": 10,
    "Membawa atau bermain kartu remi dan domino di Sekolah": 10,
    "Bermain bola di koridor dan di dalam kelas": 10,
    "Melindungi teman yang bersalah": 15,
    "Berpacaran di lingkungan sekolah": 20,
    "Berperilaku jorok atau asusila baik di dalam maupun di luar sekolah": 20,
    "Merayakan ulang tahun berlebihan": 20,
    "Membawa atau menyembunyikan petasan": 30,
    "Membuat surat izin palsu": 40,
    "Meloncat jendela dan pagar sekolah": 40,
    "Merusak sarana dan prasarana sekolah": 40,
    "Bertindak tidak sopan/melecehkan Kepala Sekolah, guru dan karyawan sekolah": 50,
    "Mengancam/mengintimidasi teman sekelas/teman sekolah": 75,
    "Mengancam/mengintimidasi Kepala Sekolah, guru dan karyawan": 100,
    "Membawa/merokok di lingkungan sekolah dan di luar sekolah saat masih mengenakan seragam sekolah": 100,
    "Menyalahgunakan media sosial yang merugikan pihak lain yang berhubungan dengan sekolah": 100,
    "Membuat dan menyebarkan berita bohong (hoax)": 100,
    "Berjudi dalam bentuk apapun disekolah": 150,
    "Membawa senjata tajam, senjata api dsb. di sekolah": 150,
    "Terlibat langsung maupun tidak langsung perkelahian/tawuran di sekolah, diluar sekolah atau antar sekolah": 150,
    "Mengikuti aliran/perkumpulan/geng terlarang/ Komunitas LGBT dan Radikalisme": 150,
    "Membawa, menggunakan atau mengedarkan miras, narkoba dan zat psikotropika lainnya": 250,
    "Membuat dan menyebarkan video, foto, konten yang berbau pronografi dan pornoaksi": 250,
    "Membuat atay menyebarkan video, foto, konten yang berbau bullying": 250,
    "Mencuri di sekolah dan diluar sekolah": 250,
    "Memalsukan stempel sekolah, edaran sekolah atau tanda tangan Kepala Sekolah, guru dan karyawan sekolah": 250,
    "Terbukti hamil atau menghamili": 250,
    "Terbukti menikah": 250
  },
  kedisiplinan: {
    "Datang terlambat": 10,
    "Tidak mengikuti dan melaksanakan piket kelas.": 10,
    "Tidak masuk sekolah tanpa keterangan.": 20,
    "Tidak mengikuti upacara": 20,
    "Tidak mengikuti kegiatan sekolah": 20,
    "Tidak hadir mengikuti kegiatan ekstrakurikuler yang diikutinya": 20
  },
  kerapian: {
    "Tidak berseragam sesuai dengan ketentuan.": 10,
    "Tidak memasukkan baju.": 10,
    "Melipat lengan baju, baju tidak dikancingkan.": 10,
    "Seragam yang dicoret-coret.": 10,
    "Celana atau rok bawah tidak dikelim.": 10,
    "Celana atau rok sobek": 10,
    "Tidak memakai kaos kaki.": 10,
    "Memakai kaos kaki tidak sesuai ketentuan ( senin-kamis putih, Jum'at hitam).": 10,
    "Tidak memakai ikat pinggang.": 10,
    "Memakai ikat pinggang tidak sesuai dengan ketentuan (hitam)": 10,
    "Atribut seragam tidak lengkap.": 10,
    "Tidak memakai sepatu hitam sesuai hari yang sudah ditetapkan": 10,
    "Peserta didik memakai sandal di lingkungan sekolah di luar jadwal kegiatan sholat.": 10,
    "Berambut panjang terurai.": 10,
    "Memakai perhiasan berlebihan selain cincin, kalung, dan  anting.": 10,
    "Memakai segala bentuk jenis gelang kecuali jam tangan.": 10,
    "Memakai anting, tindik, tato, kalung, gelang dan rantai di saku.": 20,
    "Alis dicukur, memakai make up berlebihan, memakai lipstik, dan memakai cat kuku.": 20,
    "Memakai baju ketat.": 20,
    "Memakai celana pensil / ketat.": 20
  }
};

async function loadStudentData() {
    try {
        const res = await fetch("https://sheetdb.io/api/v1/latgs76bdloli");
        const data = await res.json();

        siswaPerKelas = { X: {}, XI: {}, XII: {} };

        data.forEach((row) => {
            // Normalisasi key → hapus spasi, lowercase
            const normalized = {};
            Object.keys(row).forEach((key) => {
                normalized[key.trim().toLowerCase()] = row[key].trim();
            });

            const jenjang = normalized["jenjang"];
            const kelas = normalized["kelas"];
            const nama = normalized["nama siswa"];

            if (["X", "XI", "XII"].includes(jenjang) && kelas && nama) {
                if (!siswaPerKelas[jenjang][kelas]) {
                    siswaPerKelas[jenjang][kelas] = [];
                }
                siswaPerKelas[jenjang][kelas].push(nama);
            }
        });

        // isi dropdown jenjang
        const jenjangSelect = document.getElementById("jenjang");
        jenjangSelect.innerHTML =
            '<option value="">-- Pilih Jenjang --</option>';
        Object.keys(siswaPerKelas).forEach((j) => {
            if (Object.keys(siswaPerKelas[j]).length > 0) {
                const opt = document.createElement("option");
                opt.value = j;
                opt.textContent = j;
                jenjangSelect.add(opt);
            }
        });

        isDataLoaded = true;
        console.log("✅ Data siswa berhasil dimuat:", siswaPerKelas);
    } catch (err) {
        console.error("❌ Gagal load data siswa:", err);
        isDataLoaded = false;
    }
}
window.addEventListener("DOMContentLoaded", loadStudentData);

// --- UPDATE DROPDOWN ---
function updateKelas() {
    const jenjang = document.getElementById("jenjang").value;
    const kelasSelect = document.getElementById("kelasSiswa");
    const namaSelect = document.getElementById("namaSiswa");

    kelasSelect.innerHTML = '<option value="">-- Pilih Kelas --</option>';
    namaSelect.innerHTML = '<option value="">-- Pilih Nama --</option>';
    kelasSelect.disabled = true;

    if (jenjang && siswaPerKelas[jenjang]) {
        Object.keys(siswaPerKelas[jenjang]).forEach((kls) => {
            const opt = document.createElement("option");
            opt.value = kls;
            opt.textContent = `${jenjang} ${kls}`;
            kelasSelect.add(opt);
        });
        kelasSelect.disabled = false;
    }
}

function updateNamaSiswa() {
    const jenjang = document.getElementById("jenjang").value;
    const kelas = document.getElementById("kelasSiswa").value;
    const namaSelect = document.getElementById("namaSiswa");

    namaSelect.innerHTML = '<option value="">-- Pilih Nama --</option>';

    if (jenjang && kelas && siswaPerKelas[jenjang]?.[kelas]) {
        siswaPerKelas[jenjang][kelas].forEach((nm) => {
            const opt = document.createElement("option");
            opt.value = nm;
            opt.textContent = nm;
            namaSelect.add(opt);
        });
    }
}

// --- ISI OPTION PELANGGARAN BERDASARKAN KATEGORI ---
document.getElementById("kategoriSelect").addEventListener("change", function () {
  const kategori = this.value;
  const pelanggaranSelect = document.getElementById("pelanggaranSelect");

  pelanggaranSelect.innerHTML = '<option value="">-- Pilih Pelanggaran --</option>';

  if (kategori && dataPelanggaran[kategori]) {
    Object.keys(dataPelanggaran[kategori]).forEach((pel) => {
      const option = document.createElement("option");
      option.value = pel;
      option.textContent = pel + " (" + dataPelanggaran[kategori][pel] + " poin)";
      pelanggaranSelect.appendChild(option);
    });
  }
});


// --- MODAL ---
const modal = document.getElementById("modalForm");
const btnOpen = document.getElementById("addBtn");
const btnClose = document.querySelector(".close");

btnOpen.onclick = () => {
    if (!isDataLoaded) {
        alert("Data siswa masih dimuat, coba lagi sebentar...");
        return;
    }
    modal.style.display = "block";
    document.getElementById("tanggal").valueAsDate = new Date();
};

btnClose.onclick = () => (modal.style.display = "none");
window.onclick = (e) => {
    if (e.target === modal) modal.style.display = "none";
};

// --- SIMPAN DATA PELANGGARAN KE DATABASE ---
document
    .getElementById("kategoriSelect")
    .addEventListener("change", function () {
        const kategori = this.value;
        const pelanggaranSelect = document.getElementById("pelanggaranSelect");

        pelanggaranSelect.innerHTML =
            '<option value="">-- Pilih Pelanggaran --</option>';

        if (kategori && dataPelanggaran[kategori]) {
            Object.keys(dataPelanggaran[kategori]).forEach((pel) => {
                const option = document.createElement("option");
                option.value = pel;
                option.textContent =
                    pel + " (" + dataPelanggaran[kategori][pel] + " poin)";
                pelanggaranSelect.appendChild(option);
            });
        }
    });

// --- SIMPAN KE DB ---
document.getElementById("btnTambah").addEventListener("click", async (e) => {
    e.preventDefault();

    const nama = document.getElementById("namaSiswa").value;
    const jenjang = document.getElementById("jenjang").value;
    const kelas = document.getElementById("kelasSiswa").value;
    const kategori = document.getElementById("kategoriSelect").value;
    const jenis = document.getElementById("pelanggaranSelect").value;
    const tanggalInput = document.getElementById("tanggal").valueAsDate;
    const tanggal = tanggalInput.toISOString().split("T")[0]; 

    if (!nama || !jenjang || !kelas || !tanggal || !kategori || !jenis) {
        alert("⚠️ Semua field wajib diisi!");
        return;
    }

    const skor = Number(dataPelanggaran[kategori][jenis] || 0);
    try {
        const res = await fetch(window.routes.pelanggaranStore, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
            },
            body: JSON.stringify({
                nama_siswa: nama,
                jenjang: jenjang,
                kelas: kelas,
                tanggal: tanggal,
                kategori_pelanggaran: kategori,
                jenis_pelanggaran: jenis,
                skor: skor,
            }),
        });
                console.log(res);

        if (!res.ok) throw new Error("Gagal simpan!");

        const data = await res.json();
        alert("✅ Data berhasil disimpan!");

        window.location.reload();
    } catch (err) {

        console.error("❌ Error:", err);
        alert("Terjadi kesalahan saat menyimpan.");
    }
});

// --- PDF GENERATOR ---
document.getElementById("downloadPDF").addEventListener("click", () => {
    const { jsPDF } = window.jspdf;

    const headers = [
        [
            "No",
            "Nama",
            "Kelas",
            "Tanggal",
            "Pelanggaran",
            "Skor",
            "Kategori",
            "Tindakan",
        ],
    ];
    const body = [];

    document.querySelectorAll("#tabelHasil tr").forEach((row) => {
        body.push(Array.from(row.cells).map((c) => c.textContent.trim()));
    });

    const today = new Date();
    const tanggalCetak = `${today.getDate().toString().padStart(2, "0")}-${(
        today.getMonth() + 1
    )
        .toString()
        .padStart(2, "0")}-${today.getFullYear()}`;

    const img = new Image();
    img.src = "/images/image.png"; // ✅ logo dari public/images

    img.onload = () => {
        const pdf = new jsPDF("p", "mm", "a4");

        // Header
        pdf.addImage(img, "PNG", 15, 10, 25, 25);
        pdf.setFont("helvetica", "bold");
        pdf.setFontSize(14);
        pdf.text("REKAPITULASI PELANGGARAN SISWA", 105, 15, {
            align: "center",
        });
        pdf.setFontSize(12);
        pdf.text("SMAN 1 KARANGAN", 105, 22, { align: "center" });

        pdf.setFont("helvetica", "normal");
        pdf.setFontSize(10);
        pdf.text("Jl. Raya Karangan No. 45, Trenggalek, Jawa Timur", 105, 28, {
            align: "center",
        });
        pdf.text(
            "Tel: (0355) 791540, E-mail: sman1karangan@email.sch.id",
            105,
            33,
            { align: "center" }
        );

        pdf.setDrawColor(0);
        pdf.setLineWidth(0.5);
        pdf.line(15, 37, 195, 37);

        // Tanggal cetak
        pdf.setFontSize(10);
        pdf.text(`Tanggal Cetak : ${tanggalCetak}`, 15, 43);

        // Tabel
        pdf.autoTable({
            head: headers,
            body: body,
            startY: 48,
            styles: { fontSize: 9, cellPadding: 3 },
            headStyles: { fillColor: [41, 128, 185] },
            theme: "grid",
        });

        // Footer tanda tangan
        const pageHeight = pdf.internal.pageSize.getHeight();
        const ttdY = pageHeight - 65;
        const centerKiri = 55;
        const centerKanan = 170;

        pdf.setFontSize(10);
        pdf.text(`Karangan, ${tanggalCetak}`, centerKiri, ttdY, {
            align: "center",
        });
        pdf.text("Kepala SMAN 1 Karangan,", centerKiri, ttdY + 6, {
            align: "center",
        });
        pdf.text("AGUS JOKO SANTOSO,S.Pd", centerKiri, ttdY + 26, {
            align: "center",
        });
        pdf.text("NIP. 19670921 199003 1 005", centerKiri, ttdY + 31, {
            align: "center",
        });

        pdf.text("Mengetahui,", centerKanan, ttdY, { align: "center" });
        pdf.text("Tim Tata Tertib,", centerKanan, ttdY + 6, {
            align: "center",
        });
        pdf.text("MAHFUD, S.Pd.", centerKanan, ttdY + 26, { align: "center" });
        pdf.text("NIP. 196907201995121002", centerKanan, ttdY + 31, {
            align: "center",
        });

        pdf.save("rekap_pelanggaran.pdf");
    };
});

// --- INIT ---
document.addEventListener("DOMContentLoaded", () => {
    document.getElementById("jenjang").addEventListener("change", updateKelas);
    document
        .getElementById("kelasSiswa")
        .addEventListener("change", updateNamaSiswa);
});
