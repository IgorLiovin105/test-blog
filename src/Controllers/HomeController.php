<?php

namespace App\Controllers;

use App\Models\Category;
use Smarty\Smarty;

class HomeController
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

	public function index()
	{
		$categories = $this->categoryModel->getAllWithPostCount();

		foreach ($categories as &$category) {
			$category['recent_posts'] = $this->categoryModel->getRecentPostsByCategory($category['id'], 3);
		}

		$this->smarty->assign('categories', $categories);
		$this->smarty->display('index.tpl');
	}
}
