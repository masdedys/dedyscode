<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Boarding Pass | masdedys.github.io</title>
    <link rel="shortcut icon" href="../assets/img/logo.png" />
    <link rel="stylesheet" href="../assets/bootstrap-5.2.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="container">
        <div class="row d-flex justify-content-center align-items-center" style="height: 85vh;">
            <div class="col-md-4">
                <h3 class="text-center mb-4">Cetak Boarding Pass</h3>
                <form action="boardingPass.php" method="post">
                    <div class="input-group mb-2">
                        <div class="input-group-text"><span class=""><i class="bi bi-upc"></i></span></div>
                        <div class="form-floating">
                            <input id="code" type="text" class="form-control" name="code" placeholder="Kode Pemesanan" />
                            <label for="code">Kode Pemesanan</label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary float-end">Cetak</button>
                </form>
            </div>
        </div>
        <div class="row align-items-end">
            <div class="col-md text-dark copyright-item text-center">
                <small>&copy;2026&nbsp;<a href="https://masdedys.github.io/">masdedys.github.io</a>, All Rights Reserved</small>
            </div>
        </div>
    </div>
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="assets/bootstrap-5.2.3/js/bootstrap.bundle.min.js"></script>
</body>

</html>