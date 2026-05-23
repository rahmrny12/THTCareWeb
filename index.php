<?php
// index.php - Landing Page THTCare: Edukasi Kesehatan Gigi & Mulut
require_once 'header.php';
?>

<!-- HERO SECTION -->
<section class="hero" id="beranda">
    <div class="hero-glow"></div>
    <div class="hero-glow hero-glow-2"></div>
    <div class="container hero-grid">
        <div class="hero-content animate-on-scroll visible">
            <div class="hero-badge">🦷 Edukasi Kesehatan Gigi & Mulut</div>
            <h1 class="hero-title">Jaga Senyum Sehat Anda Bersama <span>THTCare</span></h1>
            <p class="hero-desc">
                Kesehatan gigi dan mulut merupakan pilar fundamental dari kesehatan umum seseorang, <strong><em>secara langsung memengaruhi kemampuan untuk makan, berbicara, dan berinteraksi sosial dengan nyaman dan percaya diri.</em></strong>
            </p>
            <div class="hero-btns">
                <a href="#edukasi" class="btn btn-primary" id="btnEdukasi">📖 Pelajari Perawatan</a>
                <a href="#masalah" class="btn btn-secondary" id="btnMasalah">⚠️ Kenali Masalah Gigi</a>
            </div>
        </div>
        <div class="hero-visual animate-on-scroll visible">
            <div class="hero-image-wrap">
                <div class="hero-image-frame">
                    <img src="dentist.png" alt="Dokter gigi profesional — edukasi kesehatan gigi THTCare" class="hero-image" width="420" height="520" loading="eager" decoding="async">
                    <div class="hero-image-glow" aria-hidden="true"></div>
                </div>
                <div class="hero-stat-cards">
                    <div class="stat-card stat-card-1 card-glass">
                        <span class="stat-icon">🪥</span>
                        <span class="stat-text">Sikat 2x Sehari</span>
                    </div>
                    <div class="stat-card stat-card-2 card-glass">
                        <span class="stat-icon">🧵</span>
                        <span class="stat-text">Flossing Rutin</span>
                    </div>
                    <div class="stat-card stat-card-3 card-glass">
                        <span class="stat-icon">💧</span>
                        <span class="stat-text">Obat Kumur</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- INTRO / LATAR BELAKANG -->
<section class="section-padding intro-section" id="intro">
    <div class="container">
        <div class="intro-card card-glass animate-on-scroll">
            <div class="intro-icon">📊</div>
            <h2>Mengapa Kesehatan Gigi Penting?</h2>
            <p>
                Akses terhadap layanan kesehatan gigi dan mulut yang memadai masih menjadi tantangan signifikan di Indonesia. Tingginya biaya perawatan dan terbatasnya ketersediaan dokter gigi, terutama di daerah non-perkotaan, seringkali menyebabkan masyarakat menunda pemeriksaan dan penanganan hingga keluhan bertambah parah, mengakibatkan komplikasi yang lebih serius dan biaya yang lebih tinggi di kemudian hari.
            </p>
            <p>
                Data empiris menunjukkan bahwa prevalensi masalah gigi dan mulut di Indonesia masih cukup tinggi, menegaskan urgensi akan edukasi kesehatan gigi yang mudah diakses dan terjangkau. Informasi yang tepat membantu masyarakat mengenali gejala awal dan mencegah komplikasi sebelum kondisi memburuk.
            </p>
            <p>
                Dalam lanskap teknologi informasi yang terus berkembang, pemanfaatan sistem pakar berbasis web telah banyak diusulkan sebagai solusi prospektif untuk mengatasi hambatan aksesibilitas dalam bidang kesehatan.
            </p>
        </div>
    </div>
</section>

<!-- EDUKASI: CARA MENJAGA KESEHATAN GIGI -->
<section class="section-padding edukasi-section" id="edukasi">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <span class="badge badge-primary">Edukasi Perawatan</span>
            <h2>Cara Menjaga Kesehatan Gigi dan Mulut</h2>
            <p>Langkah-langkah sederhana yang dapat Anda lakukan setiap hari untuk menjaga senyum tetap sehat.</p>
        </div>

        <div class="edu-grid">
            <!-- Card 1: Sikat Gigi -->
            <div class="edu-card card-glass animate-on-scroll" id="eduCard1">
                <div class="edu-card-number">01</div>
                <div class="edu-card-icon">🪥</div>
                <h3>Memilih Sikat Gigi yang Tepat</h3>
                <p>Pilihlah sikat gigi yang memiliki bulu lembut sehingga nyaman digunakan. Pastikan bulu pada sikat gigi yang Anda pilih memiliki ujung yang kecil membulat.</p>
                <div class="edu-card-detail">
                    <p>Jika sudah 3 bulan digunakan, Anda sebaiknya mengganti sikat gigi tersebut. Cara menyikat gigi juga menentukan kesehatan gigi dan mulut Anda — disarankan untuk menggosok gigi dengan <strong>gerakan memutar</strong> dan tidak terlalu menekan gigi.</p>
                </div>
                <button class="btn-detail" onclick="this.closest('.edu-card').classList.toggle('expanded')">
                    <span class="detail-show">Selengkapnya ▼</span>
                    <span class="detail-hide">Tutup ▲</span>
                </button>
            </div>

            <!-- Card 2: Flossing -->
            <div class="edu-card card-glass animate-on-scroll" id="eduCard2">
                <div class="edu-card-number">02</div>
                <div class="edu-card-icon">🧵</div>
                <h3>Melakukan Flossing</h3>
                <p>Flossing atau membersihkan gigi menggunakan benang gigi perlu dilakukan setiap sehari sekali untuk membersihkan kotoran yang tidak terjangkau oleh sikat gigi.</p>
                <div class="edu-card-detail">
                    <p>Cara menggunakan benang gigi yaitu dengan melilitkan salah satu ujung benang di jari telunjuk tangan kanan dan ujung benang lainnya di jari telunjuk tangan kiri. Lalu, jepit kedua ujung benang dengan jari telunjuk dan ibu jari. Biarkan benang tetap tegang dan bersihkan sela gigi satu per satu dengan benang tersebut.</p>
                </div>
                <button class="btn-detail" onclick="this.closest('.edu-card').classList.toggle('expanded')">
                    <span class="detail-show">Selengkapnya ▼</span>
                    <span class="detail-hide">Tutup ▲</span>
                </button>
            </div>

            <!-- Card 3: Obat Kumur -->
            <div class="edu-card card-glass animate-on-scroll" id="eduCard3">
                <div class="edu-card-number">03</div>
                <div class="edu-card-icon">💧</div>
                <h3>Menggunakan Obat Kumur</h3>
                <p>Obat kumur mampu membersihkan area gigi atau mulut yang tidak terjangkau oleh sikat gigi atau flossing.</p>
                <div class="edu-card-detail">
                    <p>Selain itu, obat kumur juga dapat mengurangi risiko gigi dan mulut terkena berbagai keluhan lain, seperti <strong>radang gusi, gigi kuning, bau mulut, dan plak gigi</strong>.</p>
                </div>
                <button class="btn-detail" onclick="this.closest('.edu-card').classList.toggle('expanded')">
                    <span class="detail-show">Selengkapnya ▼</span>
                    <span class="detail-hide">Tutup ▲</span>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- MASALAH KESEHATAN GIGI -->
<section class="section-padding masalah-section" id="masalah">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <span class="badge badge-danger">Waspada</span>
            <h2>Berbagai Masalah Kesehatan Gigi dan Mulut</h2>
            <p>Kenali gejala dan penyebab masalah gigi yang umum terjadi agar dapat dicegah sejak dini.</p>
        </div>

        <div class="masalah-grid">
            <div class="masalah-card card-glass animate-on-scroll" id="masalahCard1">
                <div class="masalah-severity severity-medium">Umum</div>
                <div class="masalah-icon">😤</div>
                <h3>Bau Mulut (Halitosis)</h3>
                <p>Halitosis adalah bau mulut yang berkelanjutan dan tidak dapat hilang, meskipun mengonsumsi permen, menggunakan pencuci mulut, atau sikat gigi.</p>
                <div class="masalah-cause">
                    <strong>Penyebab:</strong> Konsumsi tembakau, sisa makanan pada mulut yang tidak dibersihkan, mulut yang kering, gigi yang kotor, serta penggunaan obat-obatan tertentu.
                </div>
            </div>

            <div class="masalah-card card-glass animate-on-scroll" id="masalahCard2">
                <div class="masalah-severity severity-high">Serius</div>
                <div class="masalah-icon">🦷</div>
                <h3>Gigi Berlubang</h3>
                <p>Gigi berlubang adalah kerusakan jaringan keras gigi yang diakibatkan oleh karies yang tidak dapat dicegah.</p>
                <div class="masalah-cause">
                    <strong>Penyebab:</strong> Karies terbentuk karena bakteri yang menimbulkan warna kehitaman. Penyebab utamanya adalah gigi yang kotor karena jarang menyikat gigi dan dibiarkan sehingga membentuk plak, yang lalu berubah menjadi karies.
                </div>
            </div>

            <div class="masalah-card card-glass animate-on-scroll" id="masalahCard3">
                <div class="masalah-severity severity-critical">Kritis</div>
                <div class="masalah-icon">👅</div>
                <h3>Kanker Lidah</h3>
                <p>Penyebab utama kanker lidah adalah mutasi gen yang disebabkan oleh merokok dan konsumsi alkohol yang berlebihan.</p>
                <div class="masalah-cause">
                    <strong>Penyebab:</strong> Kanker lidah juga dapat terjadi akibat faktor gigi dan mulut yang tidak dijaga kebersihannya.
                </div>
            </div>

            <div class="masalah-card card-glass animate-on-scroll" id="masalahCard4">
                <div class="masalah-severity severity-high">Serius</div>
                <div class="masalah-icon">🔴</div>
                <h3>Abses Gigi</h3>
                <p>Abses gigi adalah rongga patologis yang berisi pus yang disebabkan oleh infeksi bakteri campuran.</p>
                <div class="masalah-cause">
                    <strong>Penyebab:</strong> Infeksi akut purulen yang berkembang pada bagian apikal gigi. Biasanya disebabkan oleh bakteri dari gigi yang terinfeksi baik pada maksila maupun pada mandibula.
                </div>
            </div>

            <div class="masalah-card card-glass animate-on-scroll" id="masalahCard5">
                <div class="masalah-severity severity-medium">Umum</div>
                <div class="masalah-icon">🪨</div>
                <h3>Karang Gigi</h3>
                <p>Karang gigi atau kalkulus gigi adalah timbunan plak dan zat kapur yang bereaksi terhadap air liur.</p>
                <div class="masalah-cause">
                    <strong>Penyebab:</strong> Kuman yang memakan sisa-sisa makanan yang menempel pada gigi dan sela-sela gigi. Keasaman pH air liur juga menjadi penyebab karang gigi muncul.
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>
