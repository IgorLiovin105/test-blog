{extends file="layout.tpl"}

{block name="content"}
	<h1>{$category.name}</h1>
	<p class="lead">{$category.description}</p>

	<div class="mb-3">
		<label>Sort by:</label>
		<a href="?sort=date&page=1" class="btn btn-sm {if $sort == 'date'}btn-primary{else}btn-outline-secondary{/if}">Date</a>
		<a href="?sort=views&page=1" class="btn btn-sm {if $sort == 'views'}btn-primary{else}btn-outline-secondary{/if}">Views</a>
	</div>

	{if empty($posts)}
		<p>No posts found.</p>
	{else}
		<div class="row">
			{foreach $posts as $post}
				<div class="col-lg-4 col-md-6 mb-4">
					<div class="card h-100">
						{if $post.image}
							<img src="{$post.image}" class="card-img-top" alt="{$post.title}">
						{/if}
						<div class="card-body">
							<h5 class="card-title">{$post.title}</h5>
							<p class="card-text">{$post.description}</p>
							<p class="text-muted">
								Views: {$post.views} |
								Date: {$post.created_at|date_format:"%Y-%m-%d"}
							</p>
							<a href="/post/{$post.id}" class="btn btn-primary">Read More</a>
						</div>
					</div>
				</div>
			{/foreach}
		</div>

		{if $total_pages > 1}
			<nav>
				<ul class="pagination">
					{for $i=1 to $total_pages}
						<li class="page-item {if $i == $current_page}active{/if}">
							<a class="page-link" href="?page={$i}&sort={$sort}">{$i}</a>
						</li>
					{/for}
				</ul>
			</nav>
		{/if}
	{/if}
{/block}