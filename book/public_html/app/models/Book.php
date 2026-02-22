<?php
namespace App\Models;

use PDO;

class Book
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll($sort = 'title')
    {
        $allowed = ['title', 'author', 'category', 'year'];
        if (!in_array($sort, $allowed)) $sort = 'title';

        $sql = "SELECT books.*, authors.name as author_name, categories.name as category_name 
                FROM books 
                LEFT JOIN authors ON books.author_id = authors.id 
                LEFT JOIN categories ON books.category_id = categories.id 
                ORDER BY ";
        switch ($sort) {
            case 'author':
                $sql .= "author_name";
                break;
            case 'category':
                $sql .= "category_name";
                break;
            default:
                $sql .= "books.$sort";
        }
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT books.*, authors.name as author_name, categories.name as category_name 
                                      FROM books 
                                      LEFT JOIN authors ON books.author_id = authors.id 
                                      LEFT JOIN categories ON books.category_id = categories.id 
                                      WHERE books.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}