<?php
session_start();
if (isset($_GET['aksi']) && $_GET['aksi'] == 'login') {
    include 'asset/conn/config.php';

    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    $stmt = $con->prepare("SELECT * FROM akun WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $cek = $result->num_rows;

    if ($cek > 0) {
        $data = $result->fetch_assoc();
        if ($data['level'] == 'Admin') {
            $_SESSION['username'] = $data['username'];
            header("Location: admin/index.php");
            exit();
        } elseif ($data['level'] == 'Pengguna') {
            $_SESSION['username'] = $data['username'];
            header("Location: pengguna/index.php");
            exit();
        }
    } else {
        header("Location: index.php?pesan=gagal");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PENERAPAN METODE SMART</title>
    <link rel="stylesheet" type="text/css" href="asset/css/cosmo.min.css">

    <style type="text/css">
        .kotak {
            margin-top: 100px;
            padding-left: 300px;
        }

        .kotak .input-group {
            margin-left: 50%;
        }
    </style>
</head>
<body>
<?php
if (isset($_GET['pesan']) && $_GET['pesan'] == 'gagal') {
    echo "<div style='margin-bottom: -1px;' class='alert alert-danger' role='alert'>Maaf Login Anda Gagal</div>";
}
?>
    <div class="container">
        <form action="index.php?aksi=login" method="post">
            <div class="col-md-7 col-offset-3 kotak">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="username" required class="form-control">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="*****" required class="form-control">
                </div>

                <div class="form-group">
                    <input type="submit" value="MASUK" class="btn btn-primary btn-block">
                </div>
            </div>
        </form>
    </div>
</body>
</html>
