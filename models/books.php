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