<?php
include("../config.php");

$id_pemasok_barang = $_GET["id_pemasok_barang"];

$hasil = mysqli_query(
	$koneksi,
	"DELETE FROM pelanggan
	WHERE id_pelanggan = '$id_pelanggan'"
);

if($hasil){
?>
	<script>
	window.location.href = "../jadwal-booking.php?berhasil=hapus";
	</script>
<?php
}else{
	echo "ada yang salah " . $koneksi->error;
}
?>