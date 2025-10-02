<?php
namespace App\models\post;
use \PDO;

function findAll(PDO $conn, int $limit = 10): array {
    $sql = "SELECT * FROM posts ORDER BY created_at DESC LIMIT :lim";
    $rs = $conn->prepare($sql);
    $rs->bindValue(':lim', $limit, PDO::PARAM_INT);
    $rs->execute();
    return $rs->fetchAll(PDO::FETCH_ASSOC);
}

function findOneById(PDO $conn, int $id): array {
    $rs = $conn->prepare("SELECT * FROM posts WHERE id = :id");
    $rs->bindValue(':id', $id, PDO::PARAM_INT);
    $rs->execute();
    return $rs->fetch(PDO::FETCH_ASSOC) ?: [];
}

function create(PDO $conn, array $data): bool {
    $sql = "INSERT INTO posts (title, text, image, quote, category_id, created_at)
            VALUES (:title, :text, :image, :quote, :category_id, NOW())";
    $rs = $conn->prepare($sql);
    $rs->bindValue(':title', $data['title']);
    $rs->bindValue(':text', $data['text']);
    $rs->bindValue(':image', $data['image']);
    $rs->bindValue(':quote', $data['quote']);
    $rs->bindValue(':category_id', $data['category_id'], PDO::PARAM_INT);
    return $rs->execute();
}

function update(PDO $conn, int $id, array $data): bool {
    $sql = "UPDATE posts
            SET title = :title, text = :text, image = :image, quote = :quote, category_id = :category_id
            WHERE id = :id";
    $rs = $conn->prepare($sql);
    $rs->bindValue(':title', $data['title']);
    $rs->bindValue(':text', $data['text']);
    $rs->bindValue(':image', $data['image']);
    $rs->bindValue(':quote', $data['quote']);
    $rs->bindValue(':category_id', $data['category_id'], PDO::PARAM_INT);
    $rs->bindValue(':id', $id, PDO::PARAM_INT);
    return $rs->execute();
}

function delete(PDO $conn, int $id): bool {
    $rs = $conn->prepare("DELETE FROM posts WHERE id = :id");
    $rs->bindValue(':id', $id, PDO::PARAM_INT);
    return $rs->execute();
}

// Récupère un post avec le nom de sa catégorie dans la clé 'name'
function findOneByIdWithCategory(PDO $conn, int $id): array {
    $sql = "SELECT p.*, c.name
            FROM posts p
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE p.id = :id";
    $rs = $conn->prepare($sql);
    $rs->bindValue(':id', $id, PDO::PARAM_INT);
    $rs->execute();
    return $rs->fetch(PDO::FETCH_ASSOC) ?: [];
}
//function pour les paginations
function countAll(PDO $conn): int{
  $sql = 'SELECT COUNT(*) AS total FROM posts';
  $rs = $conn->query($sql);
  $row = $rs->fetch(PDO::FETCH_ASSOC);
  return (int)$row['total'];
}