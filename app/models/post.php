<?php
namespace App\models\post;
use \PDO;

function findAll(PDO $conn): array {
    $sql = "SELECT * 
            FROM posts 
            ORDER BY created_at DESC";
            
    $rs = $conn->prepare($sql);
    $rs->execute();

    return $rs->fetchAll(PDO::FETCH_ASSOC);
}

function findOneById(PDO $conn, int $id): array {
    $sql = "SELECT *
            FROM posts
            WHERE id = :id";

    $rs = $conn->prepare($sql);
    $rs->bindValue(':id', $id, PDO::PARAM_INT);
    $rs->execute();

    return $rs->fetch(PDO::FETCH_ASSOC);
}

function create(PDO $conn, array $data): bool {
    $sql = "INSERT INTO posts (title, text, image, quote, category_id) 
            VALUES (:title, :text, :image, :quote, :category_id)";
    $rs = $conn->prepare($sql);

    $rs->bindValue(':title', $data['title'], PDO::PARAM_STR);
    $rs->bindValue(':text', $data['text'], PDO::PARAM_STR);
    $rs->bindValue(':image', $data['image'], PDO::PARAM_STR);
    $rs->bindValue(':quote', $data['quote'], PDO::PARAM_STR);
    $rs->bindValue(':category_id', $data['category_id'], PDO::PARAM_INT);
    return $rs->execute();
}

function deletePostHasCategoriesByPostId(PDO $conn, int $id): bool {
    $sql = "DELETE FROM post_has_categories
            WHERE post_id = :id";

    $rs = $conn->prepare($sql);
    $rs->bindValue(':id', $id, PDO::PARAM_INT);
    return $rs->execute();
}

function deleteOneById(PDO $conn, int $id): bool {
    $sql = "DELETE FROM posts
            WHERE id = :id";

    $rs = $conn->prepare($sql);
    $rs->bindValue(':id', $id, PDO::PARAM_INT);
    return $rs->execute();
}

function update(PDO $conn, int $id, array $data): bool {
    $sql = "UPDATE posts 
            SET title = :title, text = :text, image = :image, quote = :quote, category_id = :category_id
            WHERE id = :id";
    $rs = $conn->prepare($sql);

    $rs->bindValue(':title', $data['title'], PDO::PARAM_STR);
    $rs->bindValue(':text', $data['text'], PDO::PARAM_STR);
    $rs->bindValue(':image', $data['image'], PDO::PARAM_STR);
    $rs->bindValue(':quote', $data['quote'], PDO::PARAM_STR);
    $rs->bindValue(':category_id', $data['category_id'], PDO::PARAM_INT);
    $rs->bindValue(':id', $id, PDO::PARAM_INT);
    return $rs->execute();
}

function findOneByIdAndUpdate(PDO $conn, int $id, array $data): array {
    $sql = "SELECT * 
            FROM posts 
            WHERE id = :id";
            
    $rs = $conn->prepare($sql);
    $rs->bindValue(':id', $id, PDO::PARAM_INT);
    $rs->execute();

    return $rs->fetch(PDO::FETCH_ASSOC);
}