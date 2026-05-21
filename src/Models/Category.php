<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Category
{
	private $db;

	public function __construct()
	{
		$this->db = Database::getInstance()->getConnection();
	}

	public function getAllWithPostCount()
	{
		$sql = "SELECT c.*, 
                (SELECT COUNT(DISTINCT pc.post_id) 
                 FROM post_categories pc 
                 WHERE pc.category_id = c.id) as post_count
                FROM categories c
                HAVING post_count > 0";

		$stmt = $this->db->prepare($sql);
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	public function getRecentPostsByCategory($categoryId, $limit = 3)
	{
		$sql = "SELECT p.*, 
                (SELECT GROUP_CONCAT(c.name SEPARATOR ', ') 
                 FROM post_categories pc 
                 JOIN categories c ON pc.category_id = c.id 
                 WHERE pc.post_id = p.id) as categories
                FROM posts p
                JOIN post_categories pc ON p.id = pc.post_id
                WHERE pc.category_id = :category_id
                ORDER BY p.created_at DESC
                LIMIT :limit";

		$stmt = $this->db->prepare($sql);
		$stmt->bindParam(':category_id', $categoryId, PDO::PARAM_INT);
		$stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	public function getById($id)
	{
		$sql = "SELECT * FROM categories WHERE id = :id";
		$stmt = $this->db->prepare($sql);
		$stmt->execute([':id' => $id]);
		return $stmt->fetch(PDO::FETCH_ASSOC);
	}

	public function getPosts($categoryId, $sort = 'date', $offset = 0, $limit = 10)
	{
		$orderBy = $sort === 'views' ? 'p.views DESC' : 'p.created_at DESC';

		$sql = "SELECT p.*, 
                (SELECT GROUP_CONCAT(c.name SEPARATOR ', ') 
                 FROM post_categories pc 
                 JOIN categories c ON pc.category_id = c.id 
                 WHERE pc.post_id = p.id) as categories
                FROM posts p
                JOIN post_categories pc ON p.id = pc.post_id
                WHERE pc.category_id = :category_id
                ORDER BY $orderBy
                LIMIT :limit OFFSET :offset";

		$stmt = $this->db->prepare($sql);
		$stmt->bindParam(':category_id', $categoryId, PDO::PARAM_INT);
		$stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
		$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	public function getTotalPosts($categoryId)
	{
		$sql = "SELECT COUNT(*) as total FROM post_categories WHERE category_id = :category_id";
		$stmt = $this->db->prepare($sql);
		$stmt->execute([':category_id' => $categoryId]);
		return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
	}
}
