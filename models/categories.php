<?php
function getAllCategories($pdo)
{
    $sql = "SELECT CategoryID, Label
            FROM Category
            ORDER BY Label";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}