{extends file="layout.tpl"}

{block name="content"}
	<h1 class="mb-4">Categories</h1>

	<div class="row">
		{foreach $categories as $category}
			<div class="col-md-6 mb-4">
				<div class="card h-100">
					<div class="card-body">
						<h3 class="card-title">{$category.name}</h3>
						<p class="card-text">{$category.description}</p>
						<p class="text-muted">Posts: {$category.post_count}</p>

						<h5>Recent Posts:</h5>
						<ul class="list-unstyled">
							{foreach $category.recent_posts as $post}
								<li>
									<a href="/post/{$post.id}">{$post.title}</a>
									<small class="text-muted">({$post.created_at|date_format:"%Y-%m-%d"})</small>
								</li>
							{/foreach}
						</ul>

						<a href="/category/{$category.id}" class="btn btn-primary">All Articles →</a>
					</div>
				</div>
			</div>
		{/foreach}
	</div>
{/block}