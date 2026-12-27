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

function addBook($pdo, $title, $author, $isbn, $year, $copies)
{
    $sql = "INSERT INTO Book (Title, Author, ISBN, YearOfPublication, NumberOfCopies)
            VALUES (:title, :author, :isbn, :year, :copies)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'title' => $title,
        'author' => $author,
        'isbn' => $isbn,
        'year' => $year,
        'copies' => $copies
    ]);
    return $pdo->lastInsertId();
}

function addBookCategory($pdo, $bookId, $categoryId)
{
    $sql = "INSERT INTO BookCategory (BookID, CategoryID)
            VALUES (:bookId, :categoryId)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['bookId' => $bookId, 'categoryId' => $categoryId]);
}

function isbnExists($pdo, $isbn)
{
    $sql = "SELECT BookID FROM Book WHERE ISBN = :isbn";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['isbn' => $isbn]);
    return $stmt->fetch();
}

function getBookById($pdo, $bookId)
{
    $sql = "SELECT BookID, Title, Author, ISBN, YearOfPublication, NumberOfCopies
            FROM Book
            WHERE BookID = :bookId";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['bookId' => $bookId]);
    return $stmt->fetch();
}

function getBookCategoryIds($pdo, $bookId)
{
    $sql = "SELECT CategoryID FROM BookCategory WHERE BookID = :bookId";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['bookId' => $bookId]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}
function updateBook($pdo, $bookId, $title, $author, $isbn, $year, $copies)
{
    $sql = "UPDATE Book
            SET Title = :title, Author = :author, ISBN = :isbn,
                YearOfPublication = :year, NumberOfCopies = :copies
            WHERE BookID = :bookId";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'title' => $title,
        'author' => $author,
        'isbn' => $isbn,
        'year' => $year,
        'copies' => $copies,
        'bookId' => $bookId
    ]);
}
function deleteBookCategories($pdo, $bookId)
{
    $sql = "DELETE FROM BookCategory WHERE BookID = :bookId";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['bookId' => $bookId]);
}

function bookHasLoans($pdo, $bookId)
{
    $sql = "SELECT LoanID FROM Loan WHERE BookID = :bookId";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['bookId' => $bookId]);
    return $stmt->fetch();
}

function deleteBook($pdo, $bookId)
{
    $sql = "DELETE FROM Book WHERE BookID = :bookId";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['bookId' => $bookId]);
}