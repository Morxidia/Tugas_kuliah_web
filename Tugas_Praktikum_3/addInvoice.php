<!DOCTYPE html>
<html>

<head>
    <title>Bimble Babarsari</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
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
        $id = $_GET["id"]??0;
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
        $totalBill = NULL;
        $addPlans = [];
        $userNote = NULL;
        if($id !== 0){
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
        }
    ?>
    <form action="./tampilData.php" method="POST" id="form-container" class="w-75">
        <div class="text-center">
            <h2>Bimble Babarsari</h2>
        </div>
        <?php
            if($id !== 0){
                echo '<div style="display:none">
                        <input type="text" name="id" id="username-input" class="w-50 p-2" placeholder="Username" value="'.$id.'">
                      </div>';
            }
        ?>
        
        <div class="d-block mb-3">
            <label for="" class="d-block">Nama:</label>
            <input type="text" name="nama-user" id="username-input" class="w-50 p-2" placeholder="Username" value="<?= $nama?? ""?>" required>
        </div>
        <div class="d-block mb-3">
            <label for="" class="d-block">Email:</label>
            <input type="email" name="email-user" id="email-input" class="w-50 p-2" placeholder="Foo@gmail.com"
                value="<?= $email?? ""?>" required>
        </div>
        <div class="d-block mb-3">
            <span>Paket Bimbingan</span>
            <label for="class-intensif" class="usr-plan d-block">
                <input type="radio" name="class-option" id="class-intensif" value="Paket Intensif SBMPTN"
                    <?= $paketBimble === "Paket Intensif SBMPTN"? "checked" : ""?>>
                <span>Paket Intensif SBMPTN</span>
            </label>
            <label for="class-regular" class="usr-plan d-block">
                <input type="radio" name="class-option" id="class-regular" value="Paket Reguler" 
                    <?= $paketBimble === "Paket Reguler"? "checked" : ($id !== 0? "" : "checked") ;?>>
                <span>Paket Reguler</span>
            </label>
            <label for="class-supercamp" class="usr-plan d-block">
                <input type="radio" name="class-option" id="class-supercamp" value="Paket Supercamp SBMPTN"
                    <?= $paketBimble === "Paket Supercamp SBMPTN"? "checked" : "";?>>
                <span>Paket Supercamp SBMPTN</span>
            </label>
        </div>
        <div class="d-block mb-3">
            <span>Fasilitas Tambahan</span>
            <label for="modul-cetak-lengkap" class="d-block">
                <input type="checkbox" name="additional-plan[]" class="add-plan" id="modul-cetak-lengkap" value="Modul Cetak Lengkap" 
                <?= in_array("Modul Cetak Lengkap", $addPlans)? "checked" : "";?>>
                <span>Modul Cetak Lenkap</span>
            </label>
            <label for="modul-pdf" class="d-block">
                <input type="checkbox" name="additional-plan[]" class="add-plan" id="modul-pdf" value="Modul PDF"
                    <?= in_array("Modul PDF", $addPlans)? "checked" : "";?>>
                <span>Modul PDF</span>
            </label>
            <label for="video-kelas" class="d-block">
                <input type="checkbox" name="additional-plan[]" class="add-plan" id="video-kelas"
                    value="Video Rekaman Kelas"
                    <?= in_array("Video Rekaman Kelas", $addPlans)? "checked" : "";?>>
                <span>Video Rekaman Kelas</span>
            </label>
            <label for="group-tele" class="d-block">
                <input type="checkbox" name="additional-plan[]" class="add-plan" id="group-tele"
                    value="Grup Diskusi Telegram"
                    <?= in_array("Grup Diskusi Telegram", $addPlans)? "checked" : "";?>>
                <span>Grup diskusi Telegram</span>
            </label>
        </div>
        <label for="" class="d-block mt-3">
            Pilih Lokasi Cabang:
            <select name="class-location" id="class-location" autocomplete="off" required>
                <option value="Jakarta Pusat" <?= $loct === "Jakarta Pusat"? "selected":"";?>>Jakarta Pusat</option>
                <option value="Surabaya" <?= $loct === "Surabaya"? "selected":"";?>>Surabaya</option>
                <option value="Yogyakarta" <?= $loct === "Yogyakarta"? "selected": ($id !== 0? "":"selected");?>>Yogyakarta</option>
                <option value="Makassar" <?= $loct === "Makassar"? "selected":"";?>>Makasar</option>
                <option value="Aceh" <?= $loct === "Aceh"? "selected":"";?>>Aceh</option>
            </select>
        </label>
        <label for="" class="d-block mt-3" required>
            Metode Pembayaran:
            <select name="payment-method" id="payment-method" autocomplete="off">
                <option value="Transfer Bank" <?= $paymentMethod === "Transfer Bank"? "selected":"";?>>Transfer Bank +3000</option>
                <option value="Tunai" <?= $paymentMethod === "Tunai"? "selected":($id !== 0? "":"selected");?>>Tunai</option>
                <option value="Transfer E-money" <?= $paymentMethod === "Transfer E-money"? "selected":"";?>>E-Wallet +2000</option>
            </select>
        </label>
        <label for="" class="d-block mt-3">
            <span class="d-block">Note:</span>
            <textarea name="user-note" id="note-input" rows="3" cols="30"><?= $userNote?? "";?></textarea>
        </label>
        <div class="d-flex justify-content-center gap-5 mt-3 mb-3">
            <button type="reset" class="btn btn-danger w-25 d-inline" id="reset-btn">Reset</button>
            <?php
                if($id !== 0){
                    echo '<button type="submit" class="btn btn-primary w-25" id="update-btn">Update</button>';
                }
                else{
                    echo '<button type="submit" class="btn btn-primary w-25" id="submit-btn">Submit</button>';
                }
            ?>
        </div>
        <div class="text-center">
            <a class="btn btn-dark w-75" id="back-dasboard" href="index.php">Kembali ke Dashboard</a>
        </div>
    </form>
</body>
<script src="./script.js">
</script>


</html>