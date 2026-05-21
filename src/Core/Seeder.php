<?php

namespace App\Core;

use Faker\Factory;

class Seeder
{
	public static function run()
	{
		$db = Database::getInstance()->getConnection();
		$faker = Factory::create();

		$db->exec("SET FOREIGN_KEY_CHECKS = 0");
		$db->exec("TRUNCATE TABLE post_categories");
		$db->exec("TRUNCATE TABLE posts");
		$db->exec("TRUNCATE TABLE categories");
		$db->exec("SET FOREIGN_KEY_CHECKS = 1");

		for ($i = 0; $i < 5; $i++) {
			$stmt = $db->prepare("INSERT INTO categories (name, description) VALUES (:name, :description)");
			$stmt->execute([
				':name' => $faker->unique()->word,
				':description' => $faker->sentence
			]);
			$categories[] = $db->lastInsertId();
		}

		for ($i = 0; $i < 30; $i++) {
			$stmt = $db->prepare("INSERT INTO posts (title, description, content, image, views, created_at) 
                                  VALUES (:title, :description, :content, :image, :views, NOW())");
			$stmt->execute([
				':title' => $faker->sentence(6),
				':description' => $faker->paragraph(2),
				':content' => $faker->paragraphs(5, true),
				':image' => 'https://picsum.photos/id/' . ($i + 1) . '/800/400',
				':views' => $faker->numberBetween(0, 1000)
			]);
			$postId = $db->lastInsertId();

			$numCategories = rand(1, 3);
			$randomKeys = array_rand($categories, $numCategories);
			$randomKeys = is_array($randomKeys) ? $randomKeys : [$randomKeys];

			foreach ($randomKeys as $key) {
				$categoryId = $categories[$key];
				$stmt = $db->prepare("INSERT INTO post_categories (post_id, category_id) VALUES (:post_id, :category_id)");
				$stmt->execute([
					':post_id' => $postId,
					':category_id' => $categoryId
				]);
			}
		}

		echo "Database seeded successfully!\n";
		echo "Created 5 categories and 30 posts\n";
	}
}
