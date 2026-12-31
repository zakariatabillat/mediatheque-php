<?php
function getActiveLoans($pdo)
{
    $sql = "SELECT Loan.LoanID, Loan.ReleaseDate, Loan.ScheduledReturnDate,
                   Users.FirstName, Users.LastName, Book.Title
            FROM Loan
            INNER JOIN Users ON Loan.MemberID = Users.UserID
            INNER JOIN Book ON Loan.BookID = Book.BookID
            WHERE Loan.ActualReturnDate IS NULL
            ORDER BY Loan.ScheduledReturnDate";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function countActiveLoans($pdo, $bookId)
{
    $sql = "SELECT COUNT(*)
            FROM Loan
            WHERE BookID = :bookId AND ActualReturnDate IS NULL";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['bookId' => $bookId]);
    return $stmt->fetchColumn();
}

function addLoan($pdo, $bookId, $memberId, $librarianId)
{
    $sql = "INSERT INTO Loan (BookID, MemberID, LibrarianID, ScheduledReturnDate)
            VALUES (:bookId, :memberId, :librarianId, DATEADD(day, 14, CAST(GETDATE() AS DATE)))";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'bookId' => $bookId,
        'memberId' => $memberId,
        'librarianId' => $librarianId
    ]);
}

function returnLoan($pdo, $loanId)
{
    $sql = "UPDATE Loan
            SET ActualReturnDate = CAST(GETDATE() AS DATE)
            WHERE LoanID = :loanId AND ActualReturnDate IS NULL";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['loanId' => $loanId]);
}