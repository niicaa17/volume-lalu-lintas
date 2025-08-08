<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $location = $_POST['location'];
    $vehicleType = $_POST['vehicle_type'];
    $selectedTime = $_POST['time']; // Mendapatkan waktu yang dipilih

    // Nilai emp berdasarkan jenis kendaraan
    $empValues = [
        "HV" => 1.3,
        "LV" => 1.0,
        "MC" => 0.5
    ];

    $empValue = $empValues[$vehicleType];
    $currentDate = date("Y-m-d");

    // Faktor waktu (contoh jam sibuk atau non-sibuk)
    $timeFactors = [
        "06:00" => 1.5,  // Waktu puncak
        "08:00" => 1.5,  // Waktu puncak
        "10:00" => 1.2,  // Jam sibuk sedang
        "12:00" => 1.0,  // Jam normal
        "14:00" => 1.2,  // Jam sibuk sedang
        "16:00" => 1.5   // Waktu puncak
    ];

    // Menghitung volume lalu lintas berdasarkan emp dan faktor waktu
    $trafficVolume = $empValue * 1000 * $timeFactors[$selectedTime]; // Volume lalu lintas dengan faktor waktu
    $dateTime = $currentDate . ' ' . $selectedTime;

    // Membaca data lama dari file
    $data = [];
    if (file_exists('predictions.json')) {
        $json = file_get_contents('predictions.json');
        $data = json_decode($json, true);
    }

    // Cek apakah data prediksi dengan kombinasi tanggal, lokasi, jenis kendaraan, dan jam sudah ada
    $isDuplicate = false;
    foreach ($data as $prediction) {
        if ($prediction['date'] == $dateTime && $prediction['location'] == $location && $prediction['vehicleType'] == $vehicleType) {
            $isDuplicate = true; // Jika sudah ada, tandai sebagai duplikat
            break;
        }
    }

    // Jika bukan duplikat, tambahkan prediksi baru
    if (!$isDuplicate) {
        $prediction = [
            'location' => $location,
            'vehicleType' => $vehicleType,
            'empValue' => $empValue,
            'trafficVolume' => $trafficVolume,
            'date' => $dateTime
        ];

        // Tambah prediksi baru
        $data[] = $prediction;

        // Simpan data kembali ke file
        file_put_contents('predictions.json', json_encode($data));
    }

    // Display message after prediction is done
    echo "<div class='mt-4'>";
    echo "<h2><i class='fas fa-traffic-light'></i> Hasil Prediksi:</h2>";
    echo "<p><strong>Tanggal:</strong> " . $currentDate . "</p>";
    echo "<p><strong>Lokasi:</strong> " . htmlspecialchars($location) . "</p>";
    echo "<p><strong>Jenis Kendaraan:</strong> " . htmlspecialchars($vehicleType) . "</p>";
    echo "<p><strong>Nilai emp:</strong> " . $empValue . "</p>";
    echo "<p><strong>Jam:</strong> " . htmlspecialchars($selectedTime) . "</p>";
    echo "<p><strong>Prediksi Volume Lalu Lintas:</strong> " . $trafficVolume . " kendaraan/jam</p>";
    echo "</div>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prediksi Volume Lalu Lintas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet"> <!-- Font Awesome Icons -->
    <style>
        body {
            background-color: #F9C0AB;
        }

        .navbar {
            background-color: #EED3B1;
        }

        .navbar-brand, .nav-link {
            color: #333 !important;
        }

        .navbar-toggler-icon {
            background-color: #333;
        }

        .card {
            border: 1px solid #E07B7D;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .card-body {
            background-color: white;
        }

        .btn-primary {
            background-color: #E07B7D;
            border-color: #E07B7D;
        }

        .btn-primary:hover {
            background-color: #D15D5A;
            border-color: #D15D5A;
        }

        .table {
            background-color: #F9C0AB;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #F8D1C6;
        }

        .table th {
            background-color: #E07B7D;
            color: white;
        }

        .table td {
            color: #333;
        }

        .form-label {
            font-weight: bold;
        }

        .d-grid {
            margin-top: 20px;
        }

        .fa-check-circle {
            color: #28a745;
            font-size: 30px;
        }

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        .form-select {
            background-color: #F8D1C6;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Lalu Lintas</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Prediksi Volume Lalu Lintas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="predictions.php">Data Prediksi Lama</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1 class="text-center mb-4">Prediksi Volume Lalu Lintas <i class="fas fa-traffic-light"></i></h1>
        <div class="card">
            <div class="card-body">
                <form method="post">
                    <div class="mb-3">
                        <label for="location" class="form-label">Pilih Lokasi:</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-location-dot"></i></span>
                            <select id="location" name="location" class="form-select" required>
                                <option value="Lampu Merah Simpang 4 Sipin">Lampu Merah Simpang 4 Sipin</option>
                                <option value="Lampu Merah Simpang 4 Mayang">Lampu Merah Simpang 4 Mayang</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="vehicle_type" class="form-label">Pilih Jenis Kendaraan:</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-car"></i></span>
                            <select id="vehicle_type" name="vehicle_type" class="form-select" required>
                                <option value="HV">Kendaraan Berat (HV)</option>
                                <option value="LV">Kendaraan Ringan (LV)</option>
                                <option value="MC">Sepeda Motor (MC)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="time" class="form-label">Pilih Jam Prediksi:</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-clock"></i></span>
                            <select id="time" name="time" class="form-select" required>
                                <option value="06:00">06:00</option>
                                <option value="08:00">08:00</option>
                                <option value="10:00">10:00</option>
                                <option value="12:00">12:00</option>
                                <option value="14:00">14:00</option>
                                <option value="16:00">16:00</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" name="predict" class="btn btn-primary">
                            <i class="fas fa-search"></i> Prediksi <i class="fas fa-traffic-light"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
