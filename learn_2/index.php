<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>CRUD (Creat, Read, Update, Delete.)</title>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<h2 class="judul">KONSEP CRUD (CREAT, READ, UPDATE, DELETE.)</h2>

	<div class="container">
		<div class="table">
			<h2>Tambah Buku.</h2>
			<form method="post">
				<input type="hidden" name="action" value="create">

				<label for="book_id">ID BUKU *</label>
				<input type="number" name="book_id">

				<label for="book_title">JUDUL BUKU *</label>
				<input type="text" name="book_title" >

				<label for="author">AUTHOR *</label>
				<input type="text" name="author" >

				<label for="description">DESKRIPSI *</label>
				<textarea name="description" placeholder="Masukkan deskripsi buku..."></textarea>

				<button type="submit">Tambah</button>
			</form>
			<?php if (!empty($message_create)) echo "<p class='message'>$message_create</p>"; ?>
		</div>


		<div class="table">
			<h2>Update Buku.</h2>
			<form method="post">
				<input type="hidden" name="action" value="update">

				<label for="book_id">ID BUKU *</label>
				<input type="number" name="book_id">

				<label for="book_title">JUDUL BUKU *</label>
				<input type="text" name="book_title" >

				<label for="author">AUTHOR *</label>
				<input type="text" name="author" >

				<label for="description">DESKRIPSI *</label>
				<textarea name="description" placeholder="Masukkan deskripsi buku..."></textarea>

				<button type="submit">Perbarui</button>
			</form>
			<?php if (!empty($message_update)) echo "<p class='message'>$message_update</p>"; ?>
		</div>


		<div class="table">
			<h2>Hapus Buku.</h2>
			<form method="post">
				<input type="hidden" name="action" value="delete">

				<label>ID Buku yang dihapus *</label>
				<input type="number" name="book_id">

				<button type="submit">Hapus</button>
			</form>
			<?php if (!empty($message_delete)) echo "<p class='message'>$message_delete</p>"; ?>
		</div>


		<div class="table">
			<h2>Lihat Semua Buku.</h2>
		    <form method="post">
				<input type="hidden" name="action" value="read">

				<button type="submit">Lihat Semua Buku</button>
			</form>
		</div>

		<div class="output">
			<?php require 'learn_database.php' ?>
		</div>
    </div>

</body>
</html>