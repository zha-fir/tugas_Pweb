<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Wisata Daerah</title>
    <!-- Custom fonts for this template-->
    <link href="public/sb-admin-2/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <!-- Custom styles for this template-->
    <link href="public/sb-admin-2/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-success">

    <div class="container">
        <!-- Outer Row -->
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-7 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row -->
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Buat Akun Baru</h1>
                                <p class="mb-4">Isi data di bawah untuk membuat akun sistem wisata daerah.</p>
                            </div>

                            <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?= $error; ?></div>
                            <?php endif; ?>

                            <?php if (!empty($success)): ?>
                            <div class="alert alert-success"><?= $success; ?></div>
                            <?php endif; ?>

                            <form class="user" method="POST" action="">
                                <div class="form-group">
                                    <input type="text" name="nama" class="form-control form-control-user"
                                        placeholder="Nama Lengkap" required>
                                </div>
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control form-control-user"
                                        placeholder="Alamat Email" required>
                                </div>
                                <div class="form-group">
                                    <input type="password" name="password" class="form-control form-control-user"
                                        placeholder="Kata Sandi" required>
                                </div>
                                <button type="submit" class="btn btn-success btn-user btn-block">
                                    Daftar Akun
                                </button>
                            </form>

                            <hr>
                            <div class="text-center">
                                <a class="small" href="index.php?page=login">Sudah punya akun? Login di sini</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="public/sb-admin-2/vendor/jquery/jquery.min.js"></script>
    <script src="public/sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="public/sb-admin-2/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="public/sb-admin-2/js/sb-admin-2.min.js"></script>

</body>

</html>