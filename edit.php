<?php
include 'templates/header.php';
require_once 'data/connection.php';

if(!isset($_GET['id'])) {
    header("Location: biodata.php");
    exit();
}

$id = $_GET['id'];
$sql = "SELECT * FROM peserta WHERE id = $id";
$result = $conn->query($sql);
$data = $result->fetch_assoc();

if(!$data) {
    echo "<div class='alert alert-danger'>Data tidak ditemukan!</div>";
    include 'templates/footer.php';
    exit();
}

// Pecah kembali string hobi menjadi array PHP biasa untuk dicocokkan ke dalam checkbox 
$hobi_terpilih = explode(", ", $data['hobi']);
var_dump($hobi_terpilih);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $website = $_POST['website'];
    $comment = $_POST['comment'];
    $gender = $_POST['gender'];
    $hobi = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "";

    $sql_update = "UPDATE peserta SET nama='$nama', email='$email', website='$website', 
                   comment='$comment', gender='$gender', hobi='$hobi' WHERE id=$id";

    if ($conn->query($sql_update) === TRUE) {
        echo "<script>alert('Biodata berhasil diperbarui!'); window.location='biodata.php';</script>";
    } else {
        echo "<div class='alert alert-danger mb-3'>Gagal memperbarui: " . $conn->error . "</div>";
    }
}
?>

<div class="card shadow-sm p-4">
    <h2 class="mb-4">Edit Biodata Peserta</h2>
    <form action="edit.php?id=<?= $id; ?>" method="POST">
        
        <div class="mb-3 row">
            <label class="col-sm-2 col-form-label">Nama</label>
            <div class="col-sm-10">
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']); ?>" required>
            </div>
        </div>

        <div class="mb-3 row">
            <label class="col-sm-2 col-form-label">E-mail</label>
            <div class="col-sm-10">
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data['email']); ?>" required>
            </div>
        </div>

        <div class="mb-3 row">
            <label class="col-sm-2 col-form-label">Website</label>
            <div class="col-sm-10">
                <input type="text" name="website" class="form-control" value="<?= htmlspecialchars($data['website']); ?>" required>
            </div>
        </div>

        <div class="mb-3 row">
            <label class="col-sm-2 col-form-label">Comment</label>
            <div class="col-sm-10">
                <textarea name="comment" class="form-control" rows="3"><?= htmlspecialchars($data['comment']); ?></textarea>
            </div>
        </div>

        <div class="mb-3 row">
            <label class="col-sm-2 col-form-label">Jenis Kelamin</label>
            <div class="col-sm-10 d-flex align-items-center">
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" value="laki-laki" id="lk" <?= ($data['gender'] == 'laki-laki') ? 'checked' : ''; ?> required>
                    <label class="form-check-label" for="lk">Laki-laki</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" value="perempuan" id="pr" <?= ($data['gender'] == 'perempuan') ? 'checked' : ''; ?> required>
                    <label class="form-check-label" for="pr">Perempuan</label>
                </div>
            </div>
        </div>

        <div class="mb-3 row">
            <label class="col-sm-2 col-form-label">Hobi</label>
            <div class="col-sm-10 d-flex align-items-center flex-wrap">
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="hobi[]" value="Sepakbola" id="h1" <?= in_array("Sepakbola", $hobi_terpilih) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="h1">Sepakbola</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="hobi[]" value="Tidur" id="h2" <?= in_array("Tidur", $hobi_terpilih) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="h2">Tidur</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="hobi[]" value="Makan" id="h3" <?= in_array("Makan", $hobi_terpilih) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="h3">Makan</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="hobi[]" value="Baca Buku" id="h4" <?= in_array("Baca Buku", $hobi_terpilih) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="h4">Baca Buku</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="hobi[]" value="Olahraga" id="h5" <?= in_array("Olahraga", $hobi_terpilih) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="h5">Olahraga</label>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-sm-10 offset-sm-2">
                <button type="submit" name="update" class="btn btn-warning me-2">Update Data</button>
                <a href="biodata.php" class="btn btn-secondary">Batal</a>
            </div>
        </div>
    </form>
</div>

<?php include 'templates/footer.php'; ?>