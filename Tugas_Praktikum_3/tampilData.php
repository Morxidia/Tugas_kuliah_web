<!DOCTYPE html>
<html>

<head>
    <title>Bimble Babarsari</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&family=Source+Code+Pro:ital,wght@0,200..900;1,200..900&display=swap"
        rel="stylesheet">
</head>

<body id="body">
    <?php
    // echo(var_dump($_POST));
    $nama = NULL;
    $email = NULL;
    $paketBimble = NULL;
    $loct = NULL;
    $userNote = NULL;
    $paymentMethod = NULL;
    $paketPrice = NULL;
    $loctPrice = NULL;
    $addPlansTotal = NULL;
    $tax = NULL;
    $paymentFee = NULL;
    $totalBill = NULL;
    $addPlans = NULL;
    if (!empty($_GET)) {
        include "connectDB.php";
        $id = $_GET["id"];
        $query = mysqli_query($DB, "SELECT * FROM invoice where id = '$id'");
        $data = mysqli_fetch_assoc($query);
        $nama = $data["name"];
        $email = $data["email"];
        $paketBimble = $data["paket"];
        $addPlans = explode(',', $data["additional_facilities"]);
        $loct = $data["location"];
        $paymentMethod = $data["payment_method"];
        $userNote = $data["notes"];
        $paketPrice = $data["package_cost"];
        $loctPrice = $data["location_cost"];
        $addPlansTotal = $data["facilities_cost"];
        $tax = $data["taxes"];
        $paymentFee = $data["service_fee"];
        $totalBill = $data["total_fee"];
    } else {
        $nama = $_POST["nama-user"];
        $email = $_POST["email-user"];
        $paketBimble = $_POST["class-option"] ?? "undefined";
        $loct = $_POST["class-location"]??'';
        $addPlans = $_POST["additional-plan"]??[];
        $userNote = $_POST["user-note"]??'';
        $paymentMethod = $_POST["payment-method"]??'';
        $addPlansTotal = 0;
        $paketPrice = 0;
        $loctPrice = 0;
        $paymentBill = 0;

        foreach ($addPlans as $plan) {
            switch ($plan) {
                case 'Modul Cetak Lengkap':
                    $addPlansTotal += 50000;
                    break;
                case 'Modul PDF':
                    $addPlansTotal += 25000;
                    break;
                case 'Video Rekaman Kelas':
                    $addPlansTotal += 75000;
                    break;
                case 'Grup Diskusi Telegram':
                    $addPlansTotal += 40000;
                    break;
            }
        }

        switch ($paketBimble) {
            case 'Paket Intensif SBMPTN':
                $paketPrice = 500000;
                break;
            case 'Paket Reguler':
                $paketPrice = 750000;
                break;
            case 'Paket Supercamp SBMPTN':
                $paketPrice = 1000000;
                break;
        }

        switch ($loct) {
            case 'Jakarta Pusat':
                $loctPrice = 100000;
                break;
            case 'Yogyakarta':
                $loctPrice = 80000;
                break;
            case 'Aceh':
                $loctPrice = 120000;
                break;
            case 'Surabaya':
                $loctPrice = 150000;
                break;
            case 'Makassar':
                $loctPrice = 115000;
                break;
        }
        switch ($paymentMethod) {
            case 'Transfer Bank':
                $paymentBill = 3000;
                break;
            case 'E-Wallet ':
                $paymentBill = 2000;
                break;
            default:
                $paymentBill = 0;
                break;
        }
        $pretax = $addPlansTotal + $paketPrice + $loctPrice;
        $tax = $pretax * 0.1;
        $totalBill = $pretax + $tax + $paymentBill;

        // add to database
        include "connectDB.php";

        $addPlansParse = implode(',',$addPlans,);
        if (isset($_POST["id"])) {
            $id = $_POST["id"];
            if (mysqli_query(
                    $DB,
                    "UPDATE invoice SET name = '$nama', email = '$email', paket = '$paketBimble',
                                                   additional_facilities = '$addPlansParse', location = '$loct', 
                                                   payment_method = '$paymentMethod', notes = '$userNote', package_cost = '$paketPrice',
                                                   location_cost = '$loctPrice', facilities_cost = '$addPlansTotal',
                                                   taxes = '$tax', service_fee = '$paymentBill', total_fee = '$totalBill'
                                                WHERE id = '$id'"
                ))
            {} 
            else {
                die("gagal Input");
            }
        }
        else if (!empty($_POST)) {
            if (mysqli_query(
                    $DB,
                    "INSERT INTO invoice (id, name, email, paket, additional_facilities, location, 
                                                payment_method, notes, package_cost, location_cost, facilities_cost,
                                                taxes, service_fee, total_fee)
                            VALUES(DEFAULT,'$nama','$email','$paketBimble', '$addPlansParse', '$loct',
                                            '$paymentMethod', '$userNote', '$paketPrice', '$loctPrice', '$addPlansTotal', '$tax', 
                                            '$paymentBill','$totalBill' )"
                ))
            {} 
            else {
                die("gagal Input");
            }
        }



    }
    ?>
    <div id="user-data-display" class="w-75">
        <h1 class="text-center">Data Pendaftaran</h1>
        <div id="result-container">
            <div class="container">
                <div class="row row-cols-2">
                    <div class="col">Nama</div>
                    <div class="col">
                        <?php echo $nama ?>
                    </div>
                </div>
                <div class="row row-cols-2">
                    <div class="col">Email</div>
                    <div class="col">
                        <?php
                        echo $email;
                        ?>
                    </div>
                </div>
                <div class="row row-cols-2">
                    <div class="col">Paket Bimble</div>
                    <div class="col">
                        <?php
                        echo $paketBimble;
                        ?>
                    </div>
                </div>
                <div class="row row-cols-2">
                    <div class="col">Lokasi Belajar</div>
                    <div class="col">
                        <?php
                        echo $loct;
                        ?>
                    </div>
                </div>
                <div class="row row-cols-2">
                    <div class="col">Fasilitas Tambahan</div>
                    <div class="col">
                        <ul>
                            <?php
                            foreach ($addPlans as $plan) {
                                echo "<li>$plan</li>";
                            }
                            ?>
                        </ul>
                    </div>
                </div>
                <div class="row row-cols-2">
                    <div class="col">Pajak</div>
                    <div class="col">
                        <?php
                        echo "10%";
                        ?>
                    </div>
                </div>
                <div class="row row-cols-2">
                    <div class="col">Catatan</div>
                    <div class="col">
                        <?php
                        if ($userNote === "") {
                            echo "-";
                        } else {
                            echo $userNote;
                        }
                        ?>
                    </div>
                </div>
                <div class="row row-cols-2">
                    <div class="col">Metode Pembayaran</div>
                    <div class="col">
                        <?php
                        echo $paymentMethod;
                        ?>
                    </div>
                </div>
                <?php
                if ($paketBimble != "undefined") {
                    echo "
                    <div class='row'>
                        <div class='col-md-6'>
                        <p>Total Price</p>
                    </div>
                    <div class='col-md-6'>
                        <div class='row'>
                            <div class='col-sm-6'>
                                <p>Paket</p>
                            </div>
                            <div class='col-sm-6'>
                                <p>$paketPrice</p>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-sm-6'>
                                <p>Lokasi Belajar</p>
                            </div>
                            <div class='col-sm-6'>
                                <p>$loctPrice</p>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-sm-6'>
                                <p>Fasilitas Tambahan</p>
                            </div>
                            <div class='col-sm-6'>
                                <p>$addPlansTotal</p>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-sm-6'>
                                <p>Pajak</p>
                            </div>
                            <div class='col-sm-6'>
                                <p>$tax</p>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-sm-6'>
                                <p>payment fee</p>
                            </div>
                            <div class='col-sm-6'>
                                <p>$paymentFee</p>
                            </div>
                        </div>
                        <div class='row'>
                            <div class='col-sm-6'>
                                <strong>Total Bill</strong>
                            </div>
                            <div class='col-sm-6'>
                                <h5>$totalBill</h5>
                            </div>
                        </div>
                        </div>
                    </div>";
                }
                ?>
            </div>
        </div>
        <div class="text-center">
            <a class="btn btn-primary w-50 mt-3" id="back-dasboard" href="index.php">Kembali ke Dashboard</a>
        </div>
    </div>
</body>
<script>
</script>

</html>