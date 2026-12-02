<?php
session_start();
if(!isset($_SESSION['siswa'])){
	$_SESSION['siswa'] = [];
}
   
function determine_status($nilai, $hadir){
	$nilai = (int)$nilai;
	$hadir = (int)$hadir;
	if($nilai >= 70){
       if($hadir >= 75){
       	return "Lulus";
       }else{
       	if($nilai >= 85) {
       		return "Tidak Lulus Kehadiran Kurang";
       	}else{
       		return "Tidak Lulus";
       	}
       }
	}else{
		return "Tidak Lulus";
	}
}
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])){
	$nama = trim($_POST['nama'] ??'');
	$nilai = isset($_POST['nilai']) ? (int)$_POST['nilai'] : 0;
	$hadir = isset($_POST['hadir']) ? (int)$_POST['hadir'] : 0;

	$nilai = max(0, min(100, $nilai));
	$hadir = max(0, min(100, $hadir));
	if($nama !== ''){
		$_SESSION['siswa'][] = [
          'nama'   => $nama,
          'nilai'  => $nilai,
          'hadir'  => $hadir,
          'status' => determine_status($nilai, $hadir)
		];
	}
	header('location:' . $_SERVER['PHP_SELF']);
	exit;
}
if (isset($_GET['hapus'])){
	$id = (int)$_GET['hapus'];
	if (isset($_SESSION['siswa'])){
		unset($_SESSION['siswa'][$id]);
		$_SESSION['siswa'] = array_values($_SESSION['siswa']);
	}
}
$editData = null;
 if(isset($_GET['edit'])){
 	$id = (int)$_GET['edit'];
 	if (isset($_SESSION['siswa'])){
 		$editData = $_SESSION['siswa'][$id];
 		$editData['id'] = $id;
 	}else{
 		header('location:' . $_SERVER['PHP_SELF']);
 		exit;
 	}
 }

 if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])){
 	$id = isset($_POST['id']) ? (int)$_POST['id'] : -1;
 	$nama = trim($_POST['nama'] ?? '');
 	$nilai = isset($_POST['nilai']) ? (int)$_POST['nilai'] : 0;
 	$hadir = isset($_POST['hadir']) ? (int)$_POST['hadir'] : 0;

 	$nilai = max(0, min(100, $nilai));
 	$hadir = max(0, min(100, $hadir));

 	if($nama !== '' && isset($_SESSION['siswa'][$id])){
 		$_SESSION['siswa'][$id]=[
          'nama'  => $nama,
          'nilai' => $nilai,
          'hadir' => $hadir,
          'status'=> determine_status($nila, $hadir)
 		];
 	}
 	header('location:' . $_SERVER['PHP_SELF']);
 	exit;
 }
 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="../css/style2.css">
   <link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
	<title>Manajemen Siswa</title>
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
    		<h1>Data Siswa</h1>
		   <p>SMKS Al-Mahrusiyah</p>
    	</div>
	 </div>

	<div class="container my-5">
		<div class="row justify-content-center">
			<div class="col-md-9">
				<div class="card shadow-lg">
					<div class="card-header bg-primary text-white text-center">
						<h4>Manajemen Data Siswa</h4>
					</div>
					<div class="card-body">
						<form method="post" class="row g-3">
							<?php if($editData): ?>
                                 <input type="hidden" name="id" value="<?= (int)$editData['id'] ?>">
							<?php endif; ?>

							<div class="col-md-4">
								<label class="form-label">Nama Siswa</label>
								<input type="text" name="nama" class="form-control" value="<?= isset($editData['nama']) ? htmlspecialchars($editData['nama'], ENT_QUOTES) : '' ?>" required >
							</div>

							<div class="col-md-4">
								<label class="form-label">Nilai Ujian</label>
								<input type="number" name="nilai" class="form-control" min="0" max="100" value="<?= isset($editData['nilai']) ? (int)$editData['nilai'] : '' ?>" required>
							</div>

							<div class="col-md-4">
								<label class="form-label">Kehadiran (%)</label>
								<input type="number" name="hadir" class="form-control" min="0" max="100" value="<?= isset($editData['hadir']) ? (int)$editData['hadir'] : '' ?>" required>
							</div>

							<div class="col-12">
								<?php if($editData): ?>
									<div class="d-grid gap-2">
										<button type="submit" name="update" class="btn btn-warning">Update Data</button>
										<a href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" class="btn btn-secondary">Batal Edit</a>
									</div>
								<?php else: ?>
									<button type="submit" name="tambah" class="btn btn-success w-100">Tambah Siswa</button>
								<?php endif; ?>
							</div>
						</form>

						<hr>
						<?php if(!empty($_SESSION['siswa'])): ?>
							<div class="table-responsive">
								<table class="table table-bordered table-striped mt-3 text-center align-middle">
									<thead class="table-dark">
										<tr>
											<th style="width: 5%;">No</th>
										    <th style="width: 35%;">Nama Siswa</th>
										    <th style="width: 12%;">Nilai</th>
										    <th style="width: 12%;">Kehadiran</th>
										    <th style="width: 24%;">Status</th>
										    <th style="width: 12%;">Aksi</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($_SESSION['siswa'] as $i => $s): ?>
											<tr>
												<td><?= $i + 1 ?></td>
												<td class="text-start"><?= htmlspecialchars($s['nama'], ENT_QUOTES) ?></td>
												<td><?= (int)$s['nilai'] ?></td>
												<td><?= (int)$s['hadir'] ?>%</td>
												<td><?= htmlspecialchars($s['status'], ENT_QUOTES) ?></td>
												<td>
												   <a href="<?= htmlspecialchars($_SERVER['PHP_SELF']) . '?edit=' . $i ?>" class="btn btn-warning btn-sm">Edit</a>
												   <a href="<?= htmlspecialchars($_SERVER['PHP_SELF']) . '?hapus=' . $i ?>" class="btn btn-warning btn-sm" onclick="return confirm ('Yakin Hapus Data Ini')" >Hapus</a>
												</td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>
					    <?php else: ?>
					    	<div class="alert alert-info text-center mt-3">Belum Ada Data Siswa</div>
					    <?php endif; ?>
					</div>
					<div class="card-footer text-center">
						<small class="text-muted">PHP + Bootstrap | Session | Nested If |Tambah/Edit/Hapus | Tanpa Database</small>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script src="../js/bootstrap.bundle.min.js"></script>

</body>
</html>