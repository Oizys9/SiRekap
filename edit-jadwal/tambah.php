<?php
include("../config.php");

if(isset($_GET["tambah"])){
	$nama_pemasok_barang = $_GET["nama_pelanggan"];
	$alamat_pemasok_barang = $_GET["no_hp"];
	$no_kontak_pemasok_barang = $_GET["jadwal"];
	
	$hasil = mysqli_query(
		$koneksi,
		"INSERT INTO pelanggan
		(nama_pelanggan, no_hp, jadwal)
		
		VALUE 
		('$nama_pelanggan', '$no_hp', '$jadwal')
		"
	);
	
	if($hasil){
	?>
		<script>
		window.location.href = "../jadwal-booking.php?berhasil=tambah";
		</script>
	<?php
	}else{
		echo "ada yang salah " . $koneksi->error;
	}
}
?>

<html>
	<head>
	
	</head>
	
	<body>
		<div style="margin:auto; width:600px;
					height:auto; 
					border:solid brown 5px;
					border-radius:10px;
					padding:5px
		">
			<h1>Data Master - Jadwal Booking</h1>
			<form method="get" action="">
				Nama
				<br>
				<input type="text" name="nama_pelanggan" required>
				<br><br>
				
				No_Hp
				<br>
				<input type="text" name="no_hp" required>
				<br><br>
				
				Jadwal
				<br>
				<input type="text" name="jadwal" required>
				<br><br>
				
				<input type="submit" value="Tambah" name="tambah">
			</form>
		</div>
	</body>
</html>