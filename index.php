<!DOCTYPE html>
<html lang="en">
    <?php require "layout/head.php";?>

    <body>
        <div id="app">
            <?php require "layout/sidebar.php";?>
            <div id="main">
                <header class="mb-3">
                    <a href="#" class="burger-btn d-block d-xl-none">
                        <i class="bi bi-justify fs-3"></i>
                    </a>
                </header>
                <div class="page-heading">
                    <h3>Dashboard</h3>
                </div>
                <div class="page-content">
                    <section class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4>Sistem Pendukung Keputusan Karyawan Terbaik dengan Metode SAW</h4>
                                </div>
                                <div class="card-content">
                                    <div class="card-body">
                                        <p class="card-text">
                                            Sistem Pendukung Keputusan adalah suatu sistem informasi 
                                            yang menggunakan model-model keputusan, basis data, dan pemikiran 
                                            manajer sendiri atau Decision Support System (DSS) adalah sebuah
                                            sebuah sistem yang mampu memberikan kemampuan pemecahan masalah maupun kemampuan 
                                            pengkomunikasian untuk masalah dengan kondisi semi terstruktur dan tak terstruktur.
                                            
                                        <p class="card card-text">
                                            Metode SAW (Simple Additive Weighting) adalah suatu metode yang mencari 
                                            penjumlah terbobot dari rating kinerja pada setiap alternatif dari semua kriteria. 
                                            Metode ini memerlukan langkah perhitungan ternormalisasi (R) dan
                                            normalisasi matriks keputusan (X) ke suatu skala yang dapat dibandingkan 
                                            dengan semua rating alternatif yang ada. 
                                            “Metode Simple Additive Weighting" mengenal adanya 2 (dua) atribut yaitu 
                                            kriteria keuntungan (benefit) dan kriteria biaya (cost).
                                        </p>
                                        <hr>
                                        <p class="card-text">
                                            Langkah Penyelesaian Simple Additive Weighting (SAW) adalah sebagai berikut
                                            :
                                        </p>
                                        <ol type="1">
                                            <li>Menentukan kriteria-kriteria yang akan dijadikan acuan dalam pengambilan
                                                keputusan, yaitu Ci</i>
                                            <li>Menentukan rating kecocokan setiap alternatif pada setiap kriteria (X).
                                            </li>
                                            <li>Membuat matriks keputusan berdasarkan kriteria(Ci), kemudian melakukan
                                                normalisasi matriks berdasarkan persamaan yang disesuaikan dengan jenis
                                                atribut (atribut keuntungan ataupun atribut biaya) sehingga diperoleh
                                                matriks ternormalisasi R.</li>
                                            <li>Hasil akhir diperoleh dari proses perankingan yaitu penjumlahan dari
                                                perkalian matriks ternormalisasi R dengan vektor bobot sehingga
                                                diperoleh nilai terbesar yang dipilih sebagai alternatif terbaik
                                                (Ai)sebagai solusi</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                <?php require "layout/footer.php";?>
            </div>
        </div>
        <?php require "layout/js.php";?>
    </body>

</html>