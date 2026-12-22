<?php
function findLibrarianByEmail($pdo, $email)
{
    $sql = "SELECT UserID, FirstName, LastName, Email, PasswordHash
            FROM Users
            WHERE Email = :email AND Role = 'librarian' AND Status = 'active'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $email]);
    return $stmt->fetch();
}