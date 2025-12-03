<?php
include("config.php");

$hasil = mysqli_query(
						$koneksi, 
						"SELECT * 
						FROM pelanggan
						ORDER BY nama_pelanggan"
					);

if(isset($_GET["berhasil"])){
	if($_GET["berhasil"] == "tambah"){
	?>
		<script>
		alert("Berhasil tambah data.");
		</script>
	<?php
	}else if($_GET["berhasil"] == "ubah"){
	?>
		<script>
		alert("Berhasil ubah data.");
		</script>
	<?php
	}else if($_GET["berhasil"] == "hapus"){
	?>
		<script>
		alert("Berhasil hapus data.");
		</script>
	<?php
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
			<a href="edit-jadwal/tambah.php">Tambah Data</a>
			<br><br>
			<table border="1px" style="width:100%">
				<tr>
					<th>Nama </th>
					<th>No Hp</th>
					<th>Jadwal</th>
					<th>Ubah | Hapus</th>
				</tr>
				
				<?php
				while($data = mysqli_fetch_assoc($hasil)){
				?>
				
				<tr>
					<td><?php echo $data["nama_pelanggan"] ?></td>
					<td><?php echo $data["no_hp"] ?></td>
					<td><?php echo $data["jadwal"] ?></td>
					<td>
						<a style="color:orange" 
							href="edit-jadwal/ubah.php?id_pelanggan=<?php echo $data["id_pelanggan"] ?>">Ubah</a> 
						| 
						<a onClick="return konfirmasi_hapus()" style="color:red" 
							href="edit-jadwal/hapus.php?id_pelanggan=<?php echo $data["id_pelanggan"] ?>">Hapus</a>
					</td>
				</tr>
					
				<?php
				}
				?>
		
			<table>
		</div>
	</body>
	
	<script>
	function konfirmasi_hapus(){
		return confirm("Apa anda yakin?");
	}
	</script>
</html>