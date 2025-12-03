<?php
include("../config.php");

if(isset($_GET["id_pelanggan"])){
	$id_pemasok_barang = $_GET["id_pelanggan"];
	$hasil = mysqli_query(
		$koneksi, 
		"SELECT * 
		FROM pelanggan
		WHERE id_pelanggan = '$id_pelanggan'"
	);	
	
	$data = mysqli_fetch_assoc($hasil);
}

if(isset($_GET["ubah"])){	
	$id_pemasok_barang = $_GET["id_pelanggan"];
	$nama_pemasok_barang = $_GET["nama_pelanggan"];
	$alamat_pemasok_barang = $_GET["no_hp"];
	$no_kontak_pemasok_barang = $_GET["jadwal"];
	
	$hasil = mysqli_query(
		$koneksi,
		"UPDATE jadwal-booking
		
		SET nama_pelanggan = '$nama_pelanggan', 
			no_hp = '$no_hp', 
			jadwal = '$jadwal'
		
		WHERE id_pelanggan = '$id_pelanggan'"
	);
	
	if($hasil){
	?>
		<script>
		window.location.href = "../jadwal-booking.php?berhasil=ubah";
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
			<h1>Data Master - Tambah Jadwal Booking</h1>
			<form method="get" action="">
				<input type="hidden" name="id_pelanggan" value="<?php echo $data["id_pelanggan"]?>">
			
				Nama
				<br>
				<input value="<?php echo $data["nama_pelanggan"]?>" type="text" name="nama_pelanggan" required>
				<br><br>
				
				No Hp
				<br>
				<input value="<?php echo $data["no_hp"]?>" type="text" name="no_hp" required>
				<br><br>
				
				Jadwal
				<br>
				<input value="<?php echo $data["jadwal"]?>" type="text" name="jadwal" required>
				<br><br>
				
				<input type="submit" value="Ubah" name="ubah">
			</form>
		</div>
	</body>
</html>