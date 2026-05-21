{extends file="layout.tpl"}

{block name="content"}
	<article class="mb-5">
		<h1>{$post.title}</h1>
		<p class="text-muted">
			Views: {$post.views} |
			Published: {$post.created_at|date_format:"%Y-%m-%d"} |
			Categories: {$post.category_names}
		</p>

		{if $post.image}
			<img src="{$post.image}" class="img-fluid mb-4" alt="{$post.title}">
		{/if}

		<div class="post-content">
			<h5>{$post.description}</h5>
			<p>{$post.content}</p>
		</div>
	</article>

	{if $similar_posts}
		<h3 class="mb-4">Similar Posts</h3>
		<div class="row">
			{foreach $similar_posts as $similar}
				<div class="col-lg-4 col-md-4 mb-3">
					<div class="card h-100">
						<div class="card-body">
							<h5 class="card-title">{$similar.title}</h5>
							<p class="card-text small">{$similar.description|truncate:100}</p>
							<a href="/post/{$similar.id}" class="btn btn-sm btn-outline-primary">Read</a>
						</div>
					</div>
				</div>
			{/foreach}
		</div>
	{/if}

	<a href="javascript:history.back()" class="btn btn-secondary">← Back</a>
{/block}