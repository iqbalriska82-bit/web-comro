<?php
include '../koneksi/koneksi.php';

// hhanya melihat data yang dikirim dari halaman depan
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM settings ORDER BY ID DESC"
);
$rows = mysqli_fetch_assoc($query);


// jika tombol simpan di tekan
if (isset($_POST['simpan'])) {
    $email      = $_POST['email'];
    $telp        = $_POST['telp'];
    $alamat     = $_POST['alamat'];
    $deskripsi  = $_POST['deskripsi'];

    // ada tidak id terbaru di dalam table settings
    $query = mysqli_query(
        $koneksi,
        "SELECT id FROM settings LIMIT 1"
    );
    // num rows : total data di dalam table
    if (mysqli_num_rows($query) > 0) {
        // update
        $data = mysqli_fetch_assoc($query);
        $id = $data["id"];
        $update = mysqli_query($koneksi,
            "UPDATE settings SET
    email='$email', telp='$telp',
    alamat='$alamat', deskripsi='$deskripsi' WHERE id= '$id'");
    } else {
        //insert
    $insert = mysqli_query($koneksi, "INSERT INTO
    settings (email, telp, alamat, deskripsi)
    VALUES ('$email','telp','alamat','deskripsi')");
    }
    header("location:pengaturan.php");
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Dashboard - Web Compro</title>

    <?php include '_inc/css.php' ?>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include '_inc/sidebar.php'; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php include '_inc/nav.php' ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800"> Pengaturan Umum</h1>

                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card shadow">
                                <div class="card-header">
                                    <h6 class="m-0 font-weight-bold text-primary">Kontak Kami</h6>
                                </div>
                                <div class="card-body">
                                    <form action="" method="post">
                                        <div class="mb-3">
                                            <label for="" class="form-label">
                                                logo
                                            </label>
                                            <input type="file" name="logo">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">Email</label>
                                            <input type="email"
                                                class="form-control"
                                                name="email" 
                                                placeholder="ex: email@gmail.com"
                                                value="<?php echo isset($rows['email']) ? $rows['email']:'' ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">telp</label>
                                            <input type="number"
                                                class="form-control"
                                                name="telp" placeholder="Masukkan no telp anda"
                                                 value="<?php echo isset($rows['telp']) ? $rows['telp']:'' ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">alamat</label>
                                            <textarea name="alamat" id="" class="form-control"><?php echo isset($rows['alamat']) ? $rows['alamat']:'' ?></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="" class="form-label">deskripsi</label>
                                            <textarea name="deskripsi" id="" class="form-control"><?php echo isset($rows['deskripsi']) ? $rows['deskripsi']:'' ?></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <button class="btn btn-primary" type="submit" name="simpan">simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php include '_inc/footer.php' ?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <?php include '_inc/js.php' ?>

</body>

</html>