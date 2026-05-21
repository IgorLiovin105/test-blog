<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Post
{
	private $db;

	public function __construct()
	{
		$this->db = Database::getInstance()->getConnection();
	}

	public function getById($id)
	{
		$this->incrementViews($id);

		$sql = "SELECT p.*, 
                (SELECT GROUP_CONCAT(c.id) FROM post_categories pc 
                 JOIN categories c ON pc.category_id = c.id 
                 WHERE pc.post_id = p.id) as category_ids,
                (SELECT GROUP_CONCAT(c.name) FROM post_categories pc 
                 JOIN categories c ON pc.category_id = c.id 
                 WHERE pc.post_id = p.id) as category_names
                FROM posts p
                WHERE p.id = :id";

		$stmt = $this->db->prepare($sql);
		$stmt->execute([':id' => $id]);
		return $stmt->fetch(PDO::FETCH_ASSOC);
	}

	private function incrementViews($id)
	{
		$sql = "UPDATE posts SET views = views + 1 WHERE id = :id";
		$stmt = $this->db->prepare($sql);
		$stmt->execute([':id' => $id]);
	}

	public function getSimilarPosts($postId, $categoryIds, $limit = 3)
	{
		if (empty($categoryIds)) {
			return [];
		}

		if (is_string($categoryIds)) {
			$categoryIds = explode(',', $categoryIds);
		}

		$safeCategoryIds = [];
		foreach ($categoryIds as $catId) {
			$safeCategoryIds[] = (int)$catId;
		}

		if (empty($safeCategoryIds)) {
			return [];
		}

		$inList = implode(',', $safeCategoryIds);

		$sql = "SELECT DISTINCT p.*, 
            (SELECT GROUP_CONCAT(c.name) FROM post_categories pc 
             JOIN categories c ON pc.category_id = c.id 
             WHERE pc.post_id = p.id) as categories
            FROM posts p
            JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id IN ($inList)
            AND p.id != $postId
            GROUP BY p.id
            ORDER BY p.views DESC, p.created_at DESC
            LIMIT " . (int)$limit;

		$stmt = $this->db->prepare($sql);
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	public function getAll($limit = 10, $offset = 0)
	{
		$sql = "SELECT p.*, 
                (SELECT GROUP_CONCAT(c.name) FROM post_categories pc 
                 JOIN categories c ON pc.category_id = c.id 
                 WHERE pc.post_id = p.id) as categories
                FROM posts p
                ORDER BY p.created_at DESC
                LIMIT :limit OFFSET :offset";

		$stmt = $this->db->prepare($sql);
		$stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
		$stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
}
