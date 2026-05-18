<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<title>Đăng ký - ABC Shop</title>
	
	<link href="../inc/css/app.css" rel="stylesheet">
	<script src="../inc/js/app.js"></script>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>

<body>
	<main class="d-flex w-100">
		<div class="container d-flex flex-column">
			<div class="row vh-100">
				<div class="col-sm-10 col-md-8 col-lg-6 col-xl-5 mx-auto d-table h-100">
					<div class="d-table-cell align-middle">

						<div class="text-center mt-4">
							<h1 class="h2">Đăng ký tài khoản</h1>
							<p class="lead">
								Vui lòng nhập thông tin để tạo tài khoản
							</p>
						</div>

						<div class="card">
							<div class="card-body">
								
								<?php 
								if(isset($tb) && $tb != ""){
									echo '<div class="alert alert-danger text-center">'.$tb.'</div>';
								}
								if(isset($thanhcong) && $thanhcong){
									echo '<div class="alert alert-success text-center">Đăng ký thành công! Vui lòng <a href="index.php">đăng nhập</a></div>';
								}
								?>
								<div class="m-sm-3">
									<form action="index.php" method="post">
										<div class="mb-3">
											<label class="form-label">Họ tên</label>
											<input class="form-control form-control-lg" type="text" name="txthoten" placeholder="Nhập họ tên" required />
										</div>
										<div class="mb-3">
											<label class="form-label">Email</label>
											<input class="form-control form-control-lg" type="email" name="txtemail" placeholder="Nhập email" required />
										</div>
										<div class="mb-3">
											<label class="form-label">Số điện thoại</label>
											<input class="form-control form-control-lg" type="tel" name="txtsodienthoai" placeholder="Nhập số điện thoại" required />
										</div>
										<div class="mb-3">
											<label class="form-label">Mật khẩu</label>
											<input class="form-control form-control-lg" type="password" name="txtmatkhau" placeholder="Nhập mật khẩu" required />
										</div>
										<div class="mb-3">
											<label class="form-label">Xác nhận mật khẩu</label>
											<input class="form-control form-control-lg" type="password" name="txtmatkhau2" placeholder="Nhập lại mật khẩu" required />
										</div>
										<div class="d-grid gap-2 my-3">
											<input type="hidden" name="action" value="xlxldangky">
											<input type="submit" class="btn btn-lg btn-primary" value="Đăng ký">
										</div>

										<div class="d-grid gap-2 my-3">
											<a href="index.php" class="btn btn-lg btn-secondary">Quay lại đăng nhập</a>
										</div>
									</form>
								</div>
							</div>
						</div>
						</div>
				</div>
			</div>
		</div>
	</main>
</body>
</html>
