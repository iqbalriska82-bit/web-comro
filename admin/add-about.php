<?php
include '../koneksi/koneksi.php';

// hhanya melihat data yang dikirim dari halaman depan
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM abouts ORDER BY ID DESC"
);

$rows = mysqli_fetch_all($query, MYSQLI_ASSOC);

// jika tombol simpan di tekan
if(isset($_POST['simpan'])){
    $nama  = $_POST['nama'];
    $email = $_POST['email'];
    $telp  = $_POST['telp'];
    $alamat = $_POST['alamat'];
    $kode_pos = $_POST['kode_pos'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $deskripsi = $_POST['deskripsi'];

    // upload file
    // $_FILES buat get value dari inputan ber tipe file
    $file ="";
    if(isset($_FILES['file'])){
        $namafile = $_FILES['file']['name'];
        $tmpfile = $_FILES['file']['tmp_name'];
        $sizefile = $_FILES['file']['size'];
        $error = $_FILES['file']['error'];

        if ($sizefile > 2 * 1024 * 1024){
            exit('ukuran file lebih dari 2mb ngotak dikit lah cok');
        }

        $extensionvalid = ['pdf', 'png', 'jpg', 'jpeg'];
        $extension = strtolower(pathinfo($namafile, PATHINFO_EXTENSION));

        // IN_ARRAY =
        if(!in_array($extension,$extensionvalid)){
            exit('extensi tidak valid');
        }
        $namafilebaru = uniqid() . "-" . time() . "-" . $extension;
        $patchupload = "uploads/";
        // move_uploaded_file()
        if (!move_uploaded_file($tmpfile, $patchupload . "/" . $namafilebaru)){
            exit('gambar gagal terupload');
        }
        $file = $namafilebaru;
    }

    $insert = mysqli_query($koneksi, "INSERT INTO abouts (nama, email, telp, tanggal_lahir, alamat, kode_pos, deskripsi, file)
    VALUES ('$nama', '$email', '$telp', '$tanggal_lahir', '$alamat', '$kode_pos', '$deskripsi', 'file')");

    header('location: about.php');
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
                        <h1 class="h3 mb-0 text-gray-800">tentang Kami</h1>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card shadow">
                                <div class="card-header">
                                    <h6 class="m-0 font-weight-bold text-primary">tentang Kami</h6>
                                </div>
                                <div class="card-body">
                                    <form action="" method="post" enctype="multipart/form-data">

                                        <div class="mb-3">
                                            <label for="">nama</label>
                                            <input type="text" class="form-control"
                                            name="nama" placeholder="masukkan nama anda">
                                        </div>

                                        <div class="mb-3">
                                            <label for="">email</label>
                                            <input type="text" class="form-control"
                                            name="email" placeholder="masukkan email anda">
                                        </div>

                                      

                                        <div class="mb-3">
                                            <label for="">telp</label>
                                            <input type="number" class="form-control"
                                            name="telp" placeholder="masukkan telp anda">
                                        </div>

                                      

                                        <div class="mb-3">
                                            <label for="">tanggal lahir</label>
                                            <input  type="date" id="form-control"
                                            name="tanggal_lahir" placeholder="masukkan tanggal lahir anda">
                                        </div>

                                        <div class="mb-3">
                                            <div class="row">
                                                <div class="col-lg-8">
                                                    <label for="">alamat</label>
                                                    <textarea name="alamat" class="form-control"></textarea>
                                                </div>

                                                <div class="col-lg-4">
                                                    <label for="">kode pos</label>
                                                    <input type="number" class="form-control"
                                                    name="kode_pos" placeholder="masukkan kode pos">
                                                </div>
                                                
                                            </div>
                                        </div>


                                        <div class="mb-3">
                                            <label for="">file</label>
                                            <input type="file" name="file">
                                        </div>

                                        <div class="mb-3">
                                            <label for="">deskripsi</label>
                                            <textarea name="deskripsi" id="" class="form-control"></textarea>
                                        </div>

                                        <div class="mb-3">
                                            <button type="submit"
                                            name="simpan" class="btn btn-primary">
                                            simpan
                                            </button>
                                            <a href="about.php" class="text-decoration"></a>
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