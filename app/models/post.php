<?php
namespace App\models\post;
use \PDO;
function findAll(PDO $conn): array {
    $sql = "SELECT * 
            FROM posts 
            ORDER BY created_at DESC";

    return $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}