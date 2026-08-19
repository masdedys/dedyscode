<?php
include_once("koneksi.php");
if($_REQUEST['proid']) {
	$sql = "SELECT * FROM tbl_produk WHERE id_produk='".$_REQUEST['proid']."'";
	$resultset = mysqli_query($koneksi, $sql) or die("database error:". mysqli_error($koneksi));	
	$data = array();
	while( $rows = mysqli_fetch_assoc($resultset) ) {
		$data = $rows;
	}
	echo json_encode($data);
} 
?>