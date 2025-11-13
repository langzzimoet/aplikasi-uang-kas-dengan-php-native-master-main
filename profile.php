<?php
require 'connection.php';
checkLogin();
$jabatan = mysqli_query($conn, "SELECT * FROM jabatan");

if (isset($_POST['btnEditProfile'])) {
	if (editUser($_POST) > 0) {
		setAlert("Your Profile has been changed", "Successfully changed", "success");
		header("Location: profile.php");
	}
}

if (isset($_POST['btnChangePassword'])) {
	if (changePassword($_POST) > 0) {
		setAlert("Your Password has been changed", "Successfully changed", "success");
		header("Location: profile.php");
	}
}

// Handle profile photo upload
if (isset($_POST['btnUploadPhoto'])) {
	$id_user = $_SESSION['id_user'];
	if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
		$file = $_FILES['profile_image'];
		$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
		$allowed = ['jpg', 'jpeg', 'png', 'gif', 'svg'];
		if (!in_array($ext, $allowed)) {
			setAlert('Upload failed', 'Format file tidak didukung. Gunakan JPG/PNG/GIF/SVG.', 'error');
			header('Location: profile.php');
			exit;
		}
		if ($file['size'] > 2 * 1024 * 1024) {
			setAlert('Upload failed', 'Ukuran file terlalu besar (max 2MB).', 'error');
			header('Location: profile.php');
			exit;
		}
		// ensure directory exists
		$uploadDir = 'assets/img/img_profiles/';
		if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
		$newName = 'user_' . $id_user . '_' . time() . '.' . $ext;
		$target = $uploadDir . $newName;

		if (move_uploaded_file($file['tmp_name'], $target)) {
			// ensure column exists
			$col = mysqli_query($conn, "SHOW COLUMNS FROM user LIKE 'foto'");
			if (mysqli_num_rows($col) == 0) {
				mysqli_query($conn, "ALTER TABLE user ADD foto varchar(255) DEFAULT NULL");
			}
			mysqli_query($conn, "UPDATE user SET foto = '$newName' WHERE id_user = '$id_user'");
			setAlert('Upload sukses', 'Foto profil berhasil diunggah.', 'success');
			header('Location: profile.php');
			exit;
		} else {
			setAlert('Upload gagal', 'Terjadi kesalahan saat mengunggah file.', 'error');
			header('Location: profile.php');
			exit;
		}
	} else {
		setAlert('Upload gagal', 'Tidak ada file yang dipilih.', 'error');
		header('Location: profile.php');
		exit;
	}
}
?>

<!DOCTYPE html>
<html>

<head>
	<?php include 'include/css.php'; ?>
	<title>Profile</title>
	<style>
		.header-custom {
			background-color: #ADD8E6;
			padding: 20px;
			text-align: right;
			border-bottom: 2px solid #87CEEB;
			margin-bottom: 20px;
		}

		.header-custom img {
			height: 60px;
			margin-right: 15px;
			vertical-align: middle;
		}

		.header-custom h1 {
			display: inline-block;
			margin: 0;
			vertical-align: middle;
			font-weight: bold;
			color: #333;
		}
	</style>
</head>


<body class="hold-transition sidebar-mini layout-fixed">
	<div class="wrapper">

		<!-- Custom Header -->
		<div class="header-custom">
			<img id="logo" src="assets/img/img_properties/kasyuk.png" alt="Logo Kasyuk">
			<h1>KASYUK</h1>
		</div>

		<?php include 'include/navbar.php'; ?>
		<?php include 'include/sidebar.php'; ?>

		<!-- Content Wrapper. Contains page content -->
		<div class="content-wrapper">
			<!-- Content Header (Page header) -->
			<div class="content-header">
				<div class="container-fluid">
					<div class="row mb-2">
						<div class="col-sm">
							<h1 class="m-0 text-dark">Profile</h1>
						</div><!-- /.col -->
					</div><!-- /.row -->
				</div><!-- /.container-fluid -->
			</div>
			<!-- /.content-header -->

			<!-- Main content -->
			<section class="content">
				<div class="container-fluid">
					<div class="card p-3">
						<div class="row">
							<div class="col-md-3 text-center">
								<?php
								$foto = isset($dataUser['foto']) && $dataUser['foto'] != '' ? 'assets/img/img_profiles/' . $dataUser['foto'] : 'assets/img/img_profiles/default-avatar.svg';
								?>
								<img src="<?= $foto; ?>" alt="Foto Profil" class="img-fluid img-thumbnail" style="max-width:160px;">
								<form method="post" enctype="multipart/form-data" class="mt-2">
									<input type="hidden" name="id_user" value="<?= $dataUser['id_user']; ?>">
									<div class="form-group">
										<input type="file" name="profile_image" accept="image/*" class="form-control-file">
									</div>
									<button type="submit" name="btnUploadPhoto" class="btn btn-sm btn-primary">Unggah Foto</button>
								</form>
							</div>
							<div class="col-md-9">
								<ul class="list-group list-group-flush">
									<li class="list-group-item">Nama Lengkap: <?= $dataUser['nama_lengkap']; ?></li>
									<li class="list-group-item">Username: <?= $dataUser['username']; ?></li>
									<li class="list-group-item">Jabatan: <?= $dataUser['nama_jabatan']; ?></li>
								</ul>
							</div>
						</div>
					</div>
					<!-- Button trigger modal -->
					<button type="button" class="btn btn-success" data-toggle="modal" data-target="#editProfileModal">
						<i class="fas fa-fw fa-edit"></i> Edit
					</button>

					<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#changePasswordModal">
						<i class="fas fa-fw fa-lock"></i> Change Password
					</button>

					<!-- Modal -->
					<div class="modal fade" id="editProfileModal" tabindex="-1" role="dialog" aria-labelledby="editProfileModalLabel" aria-hidden="true">
						<div class="modal-dialog" role="document">
							<form method="post">
								<input type="hidden" name="id_user" value="<?= $dataUser['id_user']; ?>">
								<div class="modal-content">
									<div class="modal-header">
										<h5 class="modal-title" id="editProfileModalLabel">Edit Profile</h5>
										<button type="button" class="close" data-dismiss="modal" aria-label="Close">
											<span aria-hidden="true">&times;</span>
										</button>
									</div>
									<div class="modal-body">
										<div class="form-group">
											<label for="nama_lengkap">Nama Lengkap</label>
											<input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control" required value="<?= $dataUser['nama_lengkap']; ?>">
										</div>
										<div class="form-group">
											<label for="username">Username</label>
											<input type="hidden" name="username" id="username" value="<?= $dataUser['username']; ?>">
											<input style="cursor: not-allowed;" disabled type="text" name="username" id="username" class="form-control" required value="<?= $dataUser['username']; ?>">
										</div>
										<div class="form-group">
											<label for="id_jabatan">Jabatan</label>
											<input type="hidden" name="id_jabatan" id="id_jabatan" value="<?= $dataUser['id_jabatan']; ?>">
											<input style="cursor: not-allowed;" disabled type="text" class="form-control" required value="<?= $dataUser['nama_jabatan']; ?>">
										</div>
									</div>
									<div class="modal-footer">
										<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fas fa-fw fa-times"></i> Close</button>
										<button type="submit" name="btnEditProfile" class="btn btn-primary"><i class="fas fa-fw fa-save"></i> Save</button>
									</div>
								</div>
							</form>
						</div>
					</div>
					<!-- Modal change password -->
					<div class="modal fade" id="changePasswordModal" tabindex="-1" role="dialog" aria-labelledby="changePasswordModalLabel" aria-hidden="true">
						<div class="modal-dialog" role="document">
							<form method="post">
								<input type="hidden" name="id_user" value="<?= $dataUser['id_user']; ?>">
								<div class="modal-content">
									<div class="modal-header">
										<h5 class="modal-title" id="changePasswordModalLabel">Change Password</h5>
										<button type="button" class="close" data-dismiss="modal" aria-label="Close">
											<span aria-hidden="true">&times;</span>
										</button>
									</div>
									<div class="modal-body">
										<div class="form-group">
											<label for="old_password">Old Password</label>
											<input type="password" minlength="6" name="old_password" id="old_password" class="form-control" required>
										</div>
										<div class="form-group">
											<label for="new_password">Password</label>
											<input type="password" minlength="6" name="new_password" id="new_password" class="form-control" required>
										</div>
										<div class="form-group">
											<label for="new_password_verify">Password Verify</label>
											<input type="password" minlength="6" name="new_password_verify" id="new_password_verify" class="form-control" required>
										</div>
									</div>
									<div class="modal-footer">
										<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fas fa-fw fa-times"></i> Close</button>
										<button type="submit" name="btnChangePassword" class="btn btn-primary"><i class="fas fa-fw fa-save"></i> Save</button>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</section>
			<!-- /.content -->
		</div>
		<!-- /.content-wrapper -->
		<footer class="main-footer">
			<div class="text-center">
				<strong>Hubungi Kami</strong>
				<div class="mt-2">
					<a href="mailto:" class="mr-3" title="Email">
						<i class="fas fa-envelope fa-lg"></i> <span id="email-name">your-email@example.com</span>
					</a>
					<a href="https://instagram.com/" class="ml-3" title="Instagram">
						<i class="fab fa-instagram fa-lg"></i> <span id="instagram-name">your-instagram</span>
					</a>
				</div>
			</div>
		</footer>

	</div>
</body>

</html>