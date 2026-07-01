    <?php
    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $suka_pedas = $_POST['suka_pedas'] ?? 0;
        $suka_gurih = $_POST['suka_gurih'] ?? 0;
        $suka_asam = $_POST['suka_asam'] ?? 0;
        $suka_manis = $_POST['suka_manis'] ?? 0;
        $suka_ikan = $_POST['suka_ikan'] ?? 0;
        $suka_udang = $_POST['suka_udang'] ?? 0;
        $suka_berkuah = $_POST['suka_berkuah'] ?? 0;
        $suka_kue = $_POST['suka_kue'] ?? 0;
        $suka_makanan_berat = $_POST['suka_makanan_berat'] ?? 0;
        $berbahan_sagu = $_POST['berbahan_sagu'] ?? 0;
        $acara_formal = $_POST['acara_formal'] ?? 0;

        $fakta = [
            'suka_pedas' => $suka_pedas,
            'suka_gurih' => $suka_gurih,
            'suka_asam' => $suka_asam,
            'suka_manis' => $suka_manis,
            'suka_ikan' => $suka_ikan,
            'suka_udang' => $suka_udang,
            'suka_berkuah' => $suka_berkuah,
            'suka_kue' => $suka_kue,
            'suka_makanan_berat' => $suka_makanan_berat,
            'berbahan_sagu' => $berbahan_sagu,
            'acara_formal' => $acara_formal
        ];
    }
    ?>