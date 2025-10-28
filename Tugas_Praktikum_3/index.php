<!DOCTYPE html>
<html>

<head>
    <title>Dashboard Bimble</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&family=Source+Code+Pro:ital,wght@0,200..900;1,200..900&display=swap"
        rel="stylesheet">
    <style>
        #data-container{
            width: 90vw;
        }
        table{
            width: 100%;
        }
        table,td,thead,tr{
            border: 2px solid black;
            padding: 5px;
            border-collapse: collapse;
        }
        a{
            text-decoration: none;
            color: black;
        }
        a:hover{
            color: brown;
        }
        thead{
            text-align: center;
            padding: 10px;
        }
        header{
            text-align: center;
        }
    </style>
</head>

<body>
    <?php
        include "connectDB.php";
        $query = mysqli_query($DB, "SELECT id, name, paket, total_fee FROM invoice");
    ?>
    <header>
        <h1>Data Pendaftaran Bimble</h1>
    </header>
    <div class="container" id="data-container">
        <table>
            <thead>
                <td><h5>ID</h5></td>
                <td><h5>Nama</h5></td>
                <td><h5>Paket Bimble</h5></td>
                <td><h5>Total Biaya</h5></td>
                <td><h5>action</h5></td>
            </thead>
            <?php
            while($data = mysqli_fetch_assoc($query)){
                echo '<tr>';
                echo '<td>'.$data['id'].'</td>';
                echo '<td>'.$data['name'].'</td>';
                echo '<td>'.$data['paket'].'</td>';
                echo '<td>Rp. '.number_format($data['total_fee'], 0, ',','.').'</td>';
                echo '<td>';
                    echo '<a class="btn btn-primary btn-sm me-1" href="tampilData.php?id='.$data['id'].'" >Detail </a>';
                    echo '<a class="btn btn-warning btn-sm me-1" href="addInvoice.php?id='.$data['id'].'">Edit </a>';
                    echo '<a class="btn btn-danger btn-sm me-1" href="deleteInvoice.php?id='.$data['id'].'">Delete</a>'; 
                echo '</td>';
                echo '</tr>';
            }
            ?>
        </table>
        <a href="addInvoice.php" class="btn btn-primary w-100 mt-2" id="add-form-btn">Add Form</a>
    </div>
</body>

</html>