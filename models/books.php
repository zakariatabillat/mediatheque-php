<?php
function getAllBooks($pdo)
{
    $sql = "SELECT BookID, Title, Author, ISBN, YearOfPublication, NumberOfCopies
            FROM Book
            ORDER BY Title";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}
function searchBooks($pdo, $search)
{
    $sql = "SELECT BookID, Title, Author, ISBN, YearOfPublication, NumberOfCopies
            FROM Book
            WHERE Title LIKE :title OR Author LIKE :author
            ORDER BY Title";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'title' => '%' . $search . '%',
        'author' => '%' . $search . '%'
    ]);
    return $stmt->fetchAll();
}
