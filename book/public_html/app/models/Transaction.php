<?php
namespace App\Models;

use PDO;

class Transaction
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function create($userId, $bookId, $type, $duration, $amount)
    {
        $start = null;
        $end = null;
        if ($type === 'rent') {
            $start = date('Y-m-d');
            switch ($duration) {
                case '2weeks':
                    $end = date('Y-m-d', strtotime('+14 days'));
                    break;
                case 'month':
                    $end = date('Y-m-d', strtotime('+1 month'));
                    break;
                case '3months':
                    $end = date('Y-m-d', strtotime('+3 months'));
                    break;
                default:
                    throw new \Exception('Invalid duration');
            }
        }
        $stmt = $this->pdo->prepare("INSERT INTO transactions (user_id, book_id, type, rent_duration, start_date, end_date, amount, status) 
                                      VALUES (?, ?, ?, ?, ?, ?, ?, 'active')");
        return $stmt->execute([$userId, $bookId, $type, $duration, $start, $end, $amount]);
    }
}