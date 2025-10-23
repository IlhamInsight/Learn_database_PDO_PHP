<?php 

$hostname = 'localhost';
$db = 'learn_pdo';
$user = 'root';
$pass = '';


try {
	$koneksi = new PDO("mysql:host={$hostname};dbname={$db}", $user, $pass);
	$koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $exception) {
	die("Koneksi ini bermasalah". $exception->getMessage());
}


// PESAN ERROR
$message_create = "";
$message_update = "";
$message_delete = "";


// CREATE DATABASE
if (isset($_POST['action']) && $_POST['action'] === "create") {
	$book_id = $_POST['book_id'];
	$book_title = $_POST['book_title'];
	$author = $_POST['author'];
	$description = $_POST['description'];

	$cek = $koneksi->prepare("SELECT count(*) FROM books WHERE book_id = :book_id");
	$cek->execute([':book_id' => $book_id]);
	$exists = $cek->fetchColumn();


	if (empty($_POST['book_id'])) {
		$message_create = "ID Buku tidak boleh kosong!";
	} elseif ($exists > 0) {
		$message_create = "❌ Gagal menambahkan! ID buku [$book_id] sudah ada.";
	} else {
		$sql = "INSERT INTO books (book_id, book_title, author, description) VALUES (:book_id, :book_title, :author, :description)";

		$stmt = $koneksi->prepare($sql);
		$stmt->execute([
			':book_id' => $book_id,
			':book_title' => $book_title,
			':author' => $author,
			':description' => $description
		]);
		$message_create = "✅ Buku dengan ID [$book_id] berhasil ditambahkan !";
	}
}

// READ DATABASE
if (isset($_POST['action']) && $_POST['action'] === "read") {
	$stmt = $koneksi->prepare("SELECT * FROM books");
	$stmt->execute();
	$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

	if (count($data) > 0) {
        echo "<h3 class='daftar'>📚 Daftar Buku</h3>";
        echo "<table class='tables'>
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Author</th>
                    <th>Deskripsi</th>
                </tr>";
        foreach ($data as $row) {
            echo "<tr>
                    <td>{$row['book_id']}</td>
                    <td>{$row['book_title']}</td>
                    <td>{$row['author']}</td>
                    <td>{$row['description']}</td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Belum ada data buku.</p>";
    }

}

// UPDATE DATABASE
if (isset($_POST['action']) && $_POST['action'] === "update") {
	$book_id = $_POST['book_id'];
	$book_title = $_POST['book_title'];
	$author = $_POST['author'];
	$description = $_POST['description'];

	$sql = "UPDATE books 
				SET book_title = :book_title, author = :author, description = :description
				WHERE book_id = :book_id";

	$stmt = $koneksi->prepare($sql);
	$stmt->execute([
		':book_id' => $book_id,
		':book_title' => $book_title,
		':author' => $author,
		':description' => $description
	]);

	if ($stmt->rowCount() > 0) {
		$message_update = "✅ Buku dengan ID [$book_id] Berhasil Diperbarui!";
	} else {
		$message_update = "⚠️ Gagal memperbarui buku dengan ID [$book_id] tidak ditemukan.";
	}
}

// DELETE DATABASE
if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $book_id = $_POST['book_id'];

    $sql = "DELETE FROM books WHERE book_id = :book_id";

    $stmt = $koneksi->prepare($sql);
    $stmt->execute([':book_id' => $book_id]);

    if ($stmt->rowCount() > 0) {
		$message_delete = "🗑️ Buku dengan ID [$book_id] Berhasil Dihapus!";
	} else {
		$message_delete = "⚠️ Gagal menghapus buku dengan ID [$book_id] tidak ditemukan.";
	}
}


 ?>