<?php
// Baca data dari file
$data = [];
if (file_exists('predictions.json')) {
    $json = file_get_contents('predictions.json');
    $data = json_decode($json, true);
}

// Kelompokkan data berdasarkan lokasi dan tanggal
$groupedData = [];
foreach ($data as $index => $prediction) {
    $key = $prediction['location'] . '|' . $prediction['date']; // Menggunakan lokasi dan tanggal sebagai key
    if (!isset($groupedData[$key])) {
        $groupedData[$key] = [];
    }
    $groupedData[$key][$prediction['vehicleType']] = $prediction;
}

// Menangani form pengeditan
$editPrediction = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Edit prediksi
    if (isset($_POST['edit_prediction'])) {
        $editKey = $_POST['edit_key']; // Ambil key yang diteruskan untuk edit
        $newLocation = $_POST['location'];
        $newVehicleType = $_POST['vehicle_type'];
        $newTrafficVolume = $_POST['traffic_volume'];

        // Update data
        foreach ($data as $index => $prediction) {
            $key = $prediction['location'] . '|' . $prediction['date'];
            if ($key == $editKey) {
                $data[$index]['location'] = $newLocation;
                $data[$index]['vehicleType'] = $newVehicleType;
                $data[$index]['trafficVolume'] = $newTrafficVolume;
                break;
            }
        }
        file_put_contents('predictions.json', json_encode(array_values($data)));
        header("Location: predictions.php");
        exit();
    }

    // Hapus prediksi
    if (isset($_POST['delete_key'])) {
        $deleteKey = $_POST['delete_key']; // Ambil key yang diteruskan untuk hapus
        // Hapus data berdasarkan key
        $data = array_filter($data, function ($prediction) use ($deleteKey) {
            $key = $prediction['location'] . '|' . $prediction['date'];
            return $key !== $deleteKey;
        });
        file_put_contents('predictions.json', json_encode(array_values($data)));
        header("Location: predictions.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Prediksi Lama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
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

        .action-btn {
            display: flex;
            justify-content: space-between;
        }

        .fa-trash-alt {
            color: red;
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
                        <a class="nav-link" href="index.php">Prediksi Volume Lalu Lintas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="predictions.php">Data Prediksi Lama</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h1 class="text-center mb-4">Data Prediksi Volume Lalu Lintas Lama <i class="fas fa-history"></i></h1>
        <div class="card">
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>Volume Lalu Lintas (LV)</th>
                            <th>Volume Lalu Lintas (MC)</th>
                            <th>Volume Lalu Lintas (HV)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($groupedData as $key => $predictions): ?>
                            <?php 
                                $keyParts = explode('|', $key);
                                $location = $keyParts[0]; 
                                $date = $keyParts[1];

                                $lvTraffic = isset($predictions['LV']) ? $predictions['LV']['trafficVolume'] : '-';
                                $mcTraffic = isset($predictions['MC']) ? $predictions['MC']['trafficVolume'] : '-';
                                $hvTraffic = isset($predictions['HV']) ? $predictions['HV']['trafficVolume'] : '-';
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($date) ?></td>
                                <td><?= htmlspecialchars($location) ?></td>
                                <td><?= htmlspecialchars($lvTraffic) ?></td>
                                <td><?= htmlspecialchars($mcTraffic) ?></td>
                                <td><?= htmlspecialchars($hvTraffic) ?></td>
                                <td class="action-btn">
                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="edit_key" value="<?= htmlspecialchars($key) ?>">
                                        <button type="submit" name="edit_prediction" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                    </form>
                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="delete_key" value="<?= htmlspecialchars($key) ?>">
                                        <button type="submit" name="delete_prediction" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash-alt"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
