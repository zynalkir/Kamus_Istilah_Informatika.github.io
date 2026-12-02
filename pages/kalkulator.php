<?php
    $hasil = "";
    if ($_SERVER['REQUEST_METHOD'] == "POST") {
    	$angka1 = isset($_POST['angka1']) ? $_POST['angka1'] : null;
    	$angka2 = isset($_POST['angka2']) ? $_POST['angka2'] : null;
    	$operasi = isset($_POST['operasi']) ? $_POST['operasi'] : null;

    	if (is_numeric($angka1) && is_numeric($angka2)) {
    		switch($operasi) {
    			case "tambah":
    				$hasil = $angka1 + $angka2;
    				break;
    			case 'kurang':
    				$hasil = $angka1 - $angka2;
    				break;
    			case 'kali':
    				$hasil = $angka1 * $angka2;
    				break;
    			case 'bagi':
    				$hasil = $angka2 != 0 ? $angka1 / $angka2 : "Tidak Bisa Di Bagi 0" ;
    				break;
    		}
    	}else{
    		$hasil = "Input Harus Angka";
    	}
    }

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="../css/style2.css">
    <link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
	<title>kalkulator</title>
</head>
<body>
	 <nav class="navbar navbar-expand-sm navbar-dark bg-dark">
      <div class="container-fluid">
         <a class="navbar-brand" href="javascript:void(0)">Zayyin Asrol Kirom</a>
         <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
            <span class="navbar-toggler-icon"></span>
         </button>
         <div class="collapse navbar-collapse" id="#mynavbar">
            <ul class="navbar-nav me-auto">
               <li class="nav-item">
                  <a class="nav-link" href="../pages/beranda.html">Beranda</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link" href="../pages/about.html">About</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link" href="../pages/kontak.html">Kontak</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link" href="../pages/kalkulator.php">Kalkulator</a>
               </li>
               <li class="nav-item">
                  <a class="nav-link" href="../pages/Manajemen_siswa.php">Manajemen Siswa</a>
               </li>
            </ul>
            <form class="d-flex">
               <input class="form-control me-2" type="text" placeholder="Search">
               <button class="btn btn-primary" type="button">Search</button>
            </form>
         </div>
      </div>
    </nav>
    <div class="p-5 bg-primary text-white rounded bg-virus">
    	<div class="content-virus text-center">
    		<h1>Kalkulator</h1>
		   <p>Kalkulator Kami Yang Bisa Kalian Pakai</p>
    	</div>
	 </div>

	 <div class="container my-5">
	 	<div class="row justify-content-center">
	 		<div class="col-md-6">
	 			<div class="card shadow">
	 				<div class="card-header bg-primary text-white text-center">
	 					<h4>Kalkulator Sederhana</h4>
	 				</div>
	 				<div class="card-body">
	 					<form method="POST">
	 						<div class="mb-3">
	 							<label for="angka1" class="form-label">Angka 1</label>
	 							<input type="text" name="angka1" id="angka1" class="form-control" required>
	 						</div>

	 						<div class="mb-3">
	 							<label for="angka2" class="form-label">Angka 2</label>
	 							<input type="text" name="angka2" id="angka2" class="form-control" required>
	 						</div>

	 						<div class="mb-3">  
	 							<label for="operasi" class="form-label">pilih operasi</label>
	 							<select class="form-select" name="operasi" required>
	 								<option value="tambah">Tambah (+)</option>
	 								<option value="kurang">Kurang (-)</option>
	 								<option value="kali">Kali (x)</option>
	 								<option value="bagi">Bagi (/)</option>
	 							</select>
	 						</div>
	 						<button type="submit" class="btn btn-primary w-10">Hitung</button>
	 					</form>
	 				</div>
	 				<?php if($hasil !==""): ?>
	 					<div class="card-footer text-center">
	 						<h5>Hasil :<span class="text-primary"><?= $hasil ?></span></h5>
	 					</div>
	 				<?php endif; ?>
	 			</div>
	 		</div>
	 	</div>
	 </div>

	 <script src="../js/bootstrap.bundle.min.js"></script>

</body>
</html>