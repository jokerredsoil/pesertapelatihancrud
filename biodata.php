<?php
include 'templates/header.php';
require_once 'data/connection.php'; // Menghubungkan ke database cobacoba

// --- 1. PROSES SIMPAN DATA (CREATE) ---
if (isset($_POST['input'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $website = $_POST['website'];
    $comment = $_POST['comment'];
    $gender = $_POST['gender'];
    
    // Satukan checkbox hobi menjadi string dipisah koma
    $hobi = isset($_POST['hobi']) ? $_POST['hobi'] : [];
    $hobi_string = implode(", ", $hobi);

    // Query untuk menyimpan ke tabel peserta
    $sql_insert = "INSERT INTO peserta (nama, email, website, comment, gender, hobi) 
                   VALUES ('$nama', '$email', '$website', '$comment', '$gender', '$hobi_string')";

    if ($conn->query($sql_insert) === TRUE) {
        echo "<div class='alert alert-success alert-dismissible fade show shadow-sm' role='alert'>
                <strong>Sukses!</strong> Biodata baru berhasil disimpan.
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}

// --- 2. PROSES AMBIL SEMUA DATA DARI DATABASE (READ ALL) ---
// Mengambil seluruh data dari tabel peserta, diurutkan dari yang terbaru (ID terbesar)
$sql_select = "SELECT * FROM peserta ORDER BY id DESC";
$result_all = $conn->query($sql_select);
?>

<main class="container" style="max-width: 800px;">
    <div class="card shadow-sm border-0 mb-5 biodata">
        <div class="card-header bg-primary text-white py-3">
            <h4 class="card-title mb-0 fw-bold">Form Input Biodata</h4>
        </div>
        <div class="card-body p-4">
            <form action="biodata.php" method="POST">
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama</label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">E-mail</label>
                    <input type="email" name="email" class="form-control" placeholder="nama@domain.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Website</label>
                    <input type="text" name="website" class="form-control" placeholder="https://website.com" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Comment</label>
                    <textarea name="comment" class="form-control" rows="3" placeholder="Tulis komentar..."></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label d-block fw-semibold">Jenis Kelamin</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" value="laki-laki" id="gender_lk" required>
                        <label class="form-check-label" for="gender_lk">Laki-laki</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" value="perempuan" id="gender_pr" required>
                        <label class="form-check-label" for="gender_pr">Perempuan</label>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label d-block fw-semibold">Hobi</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="hobi[]" value="Sepakbola" id="h_sepakbola">
                        <label class="form-check-label" for="h_sepakbola">Sepakbola</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="hobi[]" value="Tidur" id="h_tidur">
                        <label class="form-check-label" for="h_tidur">Tidur</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="hobi[]" value="Makan" id="h_makan">
                        <label class="form-check-label" for="h_makan">Makan</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="hobi[]" value="Baca Buku" id="h_baca">
                        <label class="form-check-label" for="h_baca">Baca Buku</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" name="hobi[]" value="Olahraga" id="h_olahraga">
                        <label class="form-check-label" for="h_olahraga">Olahraga</label>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" name="input" class="btn btn-primary px-4 fw-semibold">Submit Data</button>
                    <a href="index.php" class="btn btn-outline-danger btn-sm">Logout</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0 hasil">
        <div class="card-header bg-dark text-white py-3">
            <h5 class="card-title mb-0 fw-bold">Daftar Seluruh Biodata Peserta</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3" style="width: 50px;">No</th>
                            <th>Biodata Lengkap</th>
                            <th>Gender</th>
                            <th>Hobi</th>
                            <th class="text-center pe-3" style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result_all && $result_all->num_rows > 0) {
                            $no = 1;
                            while($row = $result_all->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td class='ps-3'>" . $no++ . "</td>";
                                echo "<td>
                                        <h6 class='fw-bold text-primary mb-1'>" . htmlspecialchars($row['nama']) . "</h6>
                                        <small class='text-muted d-block'>📧 " . htmlspecialchars($row['email']) . "</small>
                                        <small class='text-muted d-block'>🌐 " . htmlspecialchars($row['website']) . "</small>
                                        <small class='text-secondary d-block fst-italic mt-1'>💬 \"" . htmlspecialchars($row['comment']) . "\"</small>
                                      </td>";
                                echo "<td><span class='badge bg-secondary'>" . ucfirst($row['gender']) . "</span></td>";
                                echo "<td><small>" . (!empty($row['hobi']) ? htmlspecialchars($row['hobi']) : '-') . "</small></td>";
                                echo "<td class='text-center pe-3'>
                                        <div class='btn-group btn-group-sm'>
                                            <a href='edit.php?id=" . $row['id'] . "' class='btn btn-warning text-white'>Edit</a>
                                            <a href='data/hapus.php?id=" . $row['id'] . "' class='btn btn-danger' onclick='return confirm(\"Yakin ingin menghapus data ini?\")'>Hapus</a>
                                        </div>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center py-4 text-muted'>Belum ada data di database.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php
$conn->close();
include 'templates/footer.php';
?>