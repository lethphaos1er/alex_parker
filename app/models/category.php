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