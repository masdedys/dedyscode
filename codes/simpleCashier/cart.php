<?php
ob_start();
//memulai session
session_start();
//menginclude file koneksi.php
require_once "koneksi.php";
$pesan = "";
//handler untuk aksi shopping cart
if (isset($_GET['action'])) {
    if (isset($_GET['id'])) {
        //cek variabel id
        $id = (int)$_GET['id'];
    } else {
        $id = 0;
    }
    $action = $_GET['action'];

    switch ($_GET['action']) {
        case 'add':
            if (!empty($_SESSION['basket'][$id])) {
                $pesan = "barang sudah ada dikeranjang";
            } else {
                $_SESSION['basket'][$id] = 1;
            }
            break;
        case 'update':
            $produk = $_POST['produk'];
            foreach ($produk as $key => $val) {
                if (!empty($_SESSION['basket'][$key])) {
                    $_SESSION['basket'][$key] = $val;
                }
                //jika barang memang ada, baru di update
            }
            break;
        case 'delete':
            if (!empty($_SESSION['basket'][$id])) {
                unset($_SESSION['basket'][$id]);
            } else {
                $pesan = "barang yang dimaksud tidak ada";
            }
            break;
    }
}
//menampilkan isi shopping cart
if (!empty($_SESSION['basket'])) {
    $basket = $_SESSION['basket'];
?>
    <form action="?action=update" method="POST" >
        <h3><i class="bi bi-cart4"></i></h3>
        <cent>
            <table border="1" class="table table-striped">
                <tr>
                    <th>No.</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th class="hide">Aksi</th>
                </tr>
                <?php
                require_once "koneksi.php";
                $no_urut = 0;
                $total = 0;
                $total_harga = 0;
                foreach ($basket as $key => $val) {
                    //menuliskan tabel
                    $no_urut++;
                    $query = "select*from tbl_produk where id_produk='$key'";
                    $hasil = mysqli_query($koneksi, $query);
                    if ($hasil) {
                        $data = mysqli_fetch_array($hasil);
                        $total += $val; //jumlah barang
                        $total_harga += ($val * $data['harga']); //total harga
                ?>
                        <tr>
                            <td><?php echo $no_urut ?></td>
                            <td><?php echo $data['title'] ?></td>
                            <td><?php echo "Rp " . number_format("$data[harga]", 2, ",", "."); ?></td>
                            <td><input type="text" name="produk[<?php echo $key ?>]" value="<?php echo $val ?>" id="" class="form-control"></td>
                            <td><a href="?action=delete&id=<?php echo $key ?>" class="no-print" title="Delete"><i class="bi bi-trash-fill"></i></a></td>
                        </tr>
                <?php }
                } 
                ?>
                <tr>
                    <td colspan="2" align="center"><button type="submit" class="btn btn-success rounded-circle no-print" title="Refresh"><i class="bi bi-arrow-clockwise"></i></button></td>
                    <td><strong>Total</strong></td>
                    <td><?php echo "Rp " . number_format("$total_harga", 2, ",", ".");  ?></td>
                </tr>
            </table>
    </form>
<?php
    echo 'ada <strong>' . $total . '</strong> barang di keranjang<br/>';
} else {
    echo "<div class=\"text-center p-3\">
            <i class=\"bi bi-cart-dash fs-1\"></i><br>
            <strong>Keranjang kosong</strong><br/>
    </div>";
}
//echo '<strong>' . $this->pesan . '</strong>'; //menampilkan pesan kalau ada
?></center>