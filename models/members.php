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

function getActiveMemberById($pdo, $memberId)
{
    $sql = "SELECT UserID
            FROM Users
            WHERE UserID = :memberId AND Role = 'member' AND Status = 'active'";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['memberId' => $memberId]);
    return $stmt->fetch();
}