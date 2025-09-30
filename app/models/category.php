<?php
namespace App\models\category;
use \PDO;

function findAll(PDO $conn): array {
   $sql = "SELECT *
            FROM categories
            ORDER BY created_at DESC";

    return $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
