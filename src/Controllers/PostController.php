<?php

namespace App\Controllers;

use App\Models\Post;
use Smarty\Smarty;

class PostController
{
	private $smarty;
	private $postModel;

	public function __construct()
	{
		$this->smarty = new Smarty();
		$this->smarty->setTemplateDir(__DIR__ . '/../../templates');
		$this->smarty->setCompileDir(__DIR__ . '/../../templates_c');
		$this->postModel = new Post();
	}

	public function show($id)
	{
		$post = $this->postModel->getById($id);
		if (!$post) {
			http_response_code(404);
			echo "Post not found";
			return;
		}

		$similarPosts = $this->postModel->getSimilarPosts($id, $post['category_ids'], 3);

		$this->smarty->assign('post', $post);
		$this->smarty->assign('similar_posts', $similarPosts);
		$this->smarty->display('post.tpl');
	}
}
