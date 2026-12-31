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