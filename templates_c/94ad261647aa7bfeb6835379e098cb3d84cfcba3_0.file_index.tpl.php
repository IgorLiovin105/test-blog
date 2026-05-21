<?php
/* Smarty version 5.8.0, created on 2026-05-21 07:16:21
  from 'file:index.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a0eb145006f32_92216891',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '94ad261647aa7bfeb6835379e098cb3d84cfcba3' => 
    array (
      0 => 'index.tpl',
      1 => 1779347778,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6a0eb145006f32_92216891 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/var/www/html/templates';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_16437552286a0eb144e49913_34530853', "content");
$_smarty_tpl->getInheritance()->endChild($_smarty_tpl, "layout.tpl", $_smarty_current_dir);
}
/* {block "content"} */
class Block_16437552286a0eb144e49913_34530853 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/var/www/html/templates';
?>

	<h1 class="mb-4">Categories</h1>

	<div class="row">
		<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('categories'), 'category');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('category')->value) {
$foreach0DoElse = false;
?>
			<div class="col-lg-4 col-md-6 mb-4">
				<div class="card h-100">
					<div class="card-body">
						<h3 class="card-title"><?php echo $_smarty_tpl->getValue('category')['name'];?>
</h3>
						<p class="card-text"><?php echo $_smarty_tpl->getValue('category')['description'];?>
</p>
						<p class="text-muted">Posts: <?php echo $_smarty_tpl->getValue('category')['post_count'];?>
</p>

						<h5>Recent Posts:</h5>
						<ul class="list-unstyled">
							<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('category')['recent_posts'], 'post');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('post')->value) {
$foreach1DoElse = false;
?>
								<li>
									<a href="/post/<?php echo $_smarty_tpl->getValue('post')['id'];?>
"><?php echo $_smarty_tpl->getValue('post')['title'];?>
</a>
									<small class="text-muted">(<?php echo $_smarty_tpl->getSmarty()->getModifierCallback('date_format')($_smarty_tpl->getValue('post')['created_at'],"%Y-%m-%d");?>
)</small>
								</li>
							<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
						</ul>

						<a href="/category/<?php echo $_smarty_tpl->getValue('category')['id'];?>
" class="btn btn-primary">All Articles →</a>
					</div>
				</div>
			</div>
		<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
	</div>
<?php
}
}
/* {/block "content"} */
}
