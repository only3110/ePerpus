<?php
// functions.php
require_once __DIR__ . '/config.php';

// ambil metadata buku via Open Library API berdasarkan ISBN
function fetch_book_by_isbn($isbn) {
    $isbn = preg_replace('/[^0-9Xx]/', '', $isbn);
    if (!$isbn) return null;

    // Open Library API: https://openlibrary.org/api/books?bibkeys=ISBN:0451526538&format=json&jscmd=data
    $url = "https://openlibrary.org/api/books?bibkeys=ISBN:" . urlencode($isbn) . "&format=json&jscmd=data";
    // server-side request
    $resp = @file_get_contents($url);
    if (!$resp) return null;
    $data = json_decode($resp, true);
    $key = "ISBN:$isbn";
    if (!isset($data[$key])) return null;
    $d = $data[$key];

    $title = $d['title'] ?? '';
    $authors = [];
    if (!empty($d['authors'])) {
        foreach ($d['authors'] as $a) $authors[] = $a['name'];
    }
    $cover = $d['cover']['medium'] ?? ($d['cover']['large'] ?? ($d['cover']['small'] ?? null));
    $publishers = [];
    if (!empty($d['publishers'])) {
        foreach ($d['publishers'] as $p) $publishers[] = is_array($p) ? ($p['name'] ?? '') : $p;
    }
    $publish_date = $d['publish_date'] ?? null;

    return [
        'isbn' => $isbn,
        'title' => $title,
        'authors' => implode(', ', $authors),
        'publisher' => implode(', ', $publishers),
        'year' => $publish_date,
        'cover_url' => $cover
    ];
}

// tambah buku ke DB (return id)
function add_book_to_db($pdo, $book) {
    $sql = "INSERT INTO books (isbn, title, authors, publisher, year, cover_url, copies_total, copies_available)
            VALUES (:isbn, :title, :authors, :publisher, :year, :cover_url, :copies_total, :copies_available)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':isbn' => $book['isbn'] ?? null,
        ':title' => $book['title'],
        ':authors' => $book['authors'] ?? null,
        ':publisher' => $book['publisher'] ?? null,
        ':year' => $book['year'] ?? null,
        ':cover_url' => $book['cover_url'] ?? null,
        ':copies_total' => $book['copies_total'] ?? 1,
        ':copies_available' => $book['copies_available'] ?? ($book['copies_total'] ?? 1)
    ]);
    return $pdo->lastInsertId();
}

function delete_book_by_id($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM books WHERE id = ?");
    return $stmt->execute([$id]);
}