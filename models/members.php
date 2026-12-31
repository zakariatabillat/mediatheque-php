<?php
function getActiveMembers($pdo)
{
    $sql = "SELECT UserID, FirstName, LastName
            FROM Users
            WHERE Role = 'member' AND Status = 'active'
            ORDER BY LastName, FirstName";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}