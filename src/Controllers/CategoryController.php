<?php

namespace App\Controllers;

use App\Models\Category;
use Smarty\Smarty;

class CategoryController
{
	private $smarty;
	private $categoryModel;

	public function __construct()
	{
		$this->smarty = new Smarty();
		$this->smarty->setTemplateDir(__DIR__ . '/../../templates');
		$this->smarty->setCompileDir(__DIR__ . '/../../templates_c');
		$this->categoryModel = new Category();
	}

	public function show($id)
	{
		$page = $_GET['page'] ?? 1;
		$sort = $_GET['sort'] ?? 'date';
		$perPage = 5;
		$offset = ($page - 1) * $perPage;

		$category = $this->categoryModel->getById($id);
		if (!$category) {
			http_response_code(404);
			echo "Category not found";
			return;
		}

		$totalPosts = $this->categoryModel->getTotalPosts($id);
		$totalPages = ceil($totalPosts / $perPage);

		$posts = $this->categoryModel->getPosts($id, $sort, $offset, $perPage);

		$this->smarty->assign('category', $category);
		$this->smarty->assign('posts', $posts);
		$this->smarty->assign('current_page', $page);
		$this->smarty->assign('total_pages', $totalPages);
		$this->smarty->assign('sort', $sort);
		$this->smarty->assign('category_id', $id);

		$this->smarty->display('category.tpl');
	}
}
