<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Cashier | masdedys.github.io</title>
    <link rel="shortcut icon" href="../../assets/img/logo.png" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous" />
    <!-- Bootstrap icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css" />
    <!-- <link rel="stylesheet" href="../../assets/css/style.css"> -->
    <style>
        #area-cetak h1, #area-cetak p {
            display: none;  
        }
        .product-icons {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
        }

        .product-icons a {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            margin: 0.3rem;
            /* border: 1px solid #fff; */
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            background-color: brown;
        }

        .product-icons a:hover {
            background-color: white;
            color: brown;
        }

        .card h5 {
            font-size: 14px;
        }

        .card span {
            font-size: 14px;
        }
        .card-img-top{
            width: 7rem;
            height: 7rem;
        }
        /* CSS Khusus untuk Cetak */
        @media print {
            body * {
                visibility: hidden;
                /* Sembunyikan semua */
            }

            #area-cetak,
            #area-cetak *,
            #area-cetak h1,
            #area-cetak p {
                visibility: visible;
                /* Tampilkan area cetak saja */
            }

            #area-cetak {
                position: absolute;
                left: 0;
                top: 0;
            }

            .no-print,
            #area-cetak table .hide {
                display: none;
                /* Sembunyikan tombol cetak saat diprint */
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center align-content-center py-5">
            <div class="col-md text-center">
                <h1>Kedai Mas Dedys</h1>
                <p>Hangat dicangkir, Hangat dihati.</p>
            </div>
        </div>
        <div class="row d-flex justify-content-center align-items-center">
            <div class=" col-md order-first order-md-last">
                <div id="area-cetak">
                    <h1>Kedai Mas Dedys</h1>
                    <p>Hangat dicangkir, Hangat dihati.</p>
                    <?php
                    require_once "cart.php";
                    ?>
                    <br>
                    <a href="#"><button onclick="window.print()" class="btn btn-primary no-print"><i class="bi bi-printer"></i> Print</button></a>
                </div>
                <div class="my-3">
                    <a href="logout.php"><button class="btn btn-primary no-print"> <i class="bi bi-arrow-clockwise"></i> Refresh Cart</button></a>
                </div>
            </div>
            <div class="col-md order-last order-md-first">
                <div class="row justify-content-center">
                    <?php
                    include "koneksi.php";
                    $tampil = "select*from tbl_produk order by id_produk";
                    $hasil = mysqli_query($koneksi, $tampil);
                    while ($data = mysqli_fetch_array($hasil)) {
                        echo "
                        <div class=\"card col-sm-3 m-1\">
                            <img src=\"menu/$data[foto]\" class=\"card-img-top mx-auto\" alt=\"\">
                                <div class=\"card-body\">
                                    <h5 class=\"card-title\">$data[title]</h5>
                                    <span>"; ?><?php echo "Rp " . number_format("$data[harga]", 2, ",", "."); ?> <?php echo "</span><br>
                                    <div class=\"product-icons\">
                                        <a type=\"button\" data-id=\"$data[id_produk]\" id=\"getDetail\" class=\"btn\" data-bs-toggle=\"modal\" data-bs-target=\"#exampleModal\" alt=\"Beli\" title=\"Detail\"><i class=\"bi bi-eye\"></i></a>
                                        <a href=\"index.php?action=add&id=$data[id_produk]\" class=\"btn\" title=\"Masukkan Keranjang\"><i class=\"bi bi-cart4\"></i></a>
                                    </div>
                                </div>
                        </div>";
                        } ?>
                </div>
            </div>
        </div>
        <hr>
        <div class="row justify-content-center align-content-center py-3">
          <div class="col-6">
            <div class="copyright text-dark text-center">&copy;2026&nbsp;<a href="https://masdedys.github.io/" class="text-dark link-info text-decoration-none">masdedys.github.io</a>, All Rights Reserved</div>
          </div>
		</div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="pro_name"></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="detail"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script>
        $(document).ready(function() {
            $(document).on('click', '#getDetail', function(e) {
                e.preventDefault();
                var proid = $(this).data('id');
                //   $('#employee-detail').hide();
                //  $('#employee_data-loader').show();  
                $.ajax({
                        url: 'modal.php',
                        type: 'POST',
                        data: 'proid=' + proid,
                        dataType: 'json',
                        cache: false
                    })
                    .done(function(data) {
                        //console.log(data.title); 
                        //   $('#employee-detail').hide();
                        //   $('#employee-detail').show();
                        $('#pro_name').html(data.title);
                        $('#detail').html(data.detail);
                        //   $('#employee_data-loader').hide();
                    })
                    .fail(function() {
                        //   $('#employee-detail').html('Coba lagi yah...');
                        //   $('#employee_data-loader').hide();
                    });
            });
        });
    </script>
</body>

</html>