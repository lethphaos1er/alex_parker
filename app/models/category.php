<?php
namespace App\models\category;
use \PDO;

function findAll(PDO $conn): array {
   $sql = "SELECT *
            FROM categories
            ORDER BY created_at DESC";

    $rs = $conn->prepare($sql);
    $rs->execute();

    return $rs->fetchAll(PDO::FETCH_ASSOC);
}
function findOneById(PDO $conn, int $id): array {
    $sql = "SELECT *
            FROM categories
            WHERE id = :id";

    $rs = $conn->prepare($sql);
    $rs->bindValue(':id', $id, PDO::PARAM_INT);
    $rs->execute();

    return $rs->fetch(PDO::FETCH_ASSOC);
}