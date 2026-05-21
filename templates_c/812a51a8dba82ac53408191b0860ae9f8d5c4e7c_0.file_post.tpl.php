<?php
/* Smarty version 5.8.0, created on 2026-05-21 07:17:22
  from 'file:post.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a0eb182e08361_78428787',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '812a51a8dba82ac53408191b0860ae9f8d5c4e7c' => 
    array (
      0 => 'post.tpl',
      1 => 1779347837,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6a0eb182e08361_78428787 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/var/www/html/templates';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_10959775786a0eb182dae351_00796215', "content");
$_smarty_tpl->getInheritance()->endChild($_smarty_tpl, "layout.tpl", $_smarty_current_dir);
}
/* {block "content"} */
class Block_10959775786a0eb182dae351_00796215 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/var/www/html/templates';
?>

	<article class="mb-5">
		<h1><?php echo $_smarty_tpl->getValue('post')['title'];?>
</h1>
		<p class="text-muted">
			Views: <?php echo $_smarty_tpl->getValue('post')['views'];?>
 |
			Published: <?php echo $_smarty_tpl->getSmarty()->getModifierCallback('date_format')($_smarty_tpl->getValue('post')['created_at'],"%Y-%m-%d");?>
 |
			Categories: <?php echo $_smarty_tpl->getValue('post')['category_names'];?>

		</p>

		<?php if ($_smarty_tpl->getValue('post')['image']) {?>
			<img src="<?php echo $_smarty_tpl->getValue('post')['image'];?>
" class="img-fluid mb-4" alt="<?php echo $_smarty_tpl->getValue('post')['title'];?>
">
		<?php }?>

		<div class="post-content">
			<h5><?php echo $_smarty_tpl->getValue('post')['description'];?>
</h5>
			<p><?php echo $_smarty_tpl->getValue('post')['content'];?>
</p>
		</div>
	</article>

	<?php if ($_smarty_tpl->getValue('similar_posts')) {?>
		<h3 class="mb-4">Similar Posts</h3>
		<div class="row">
			<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('similar_posts'), 'similar');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('similar')->value) {
$foreach0DoElse = false;
?>
				<div class="col-lg-4 col-md-4 mb-3">
					<div class="card h-100">
						<div class="card-body">
							<h5 class="card-title"><?php echo $_smarty_tpl->getValue('similar')['title'];?>
</h5>
							<p class="card-text small"><?php echo $_smarty_tpl->getSmarty()->getModifierCallback('truncate')($_smarty_tpl->getValue('similar')['description'],100);?>
</p>
							<a href="/post/<?php echo $_smarty_tpl->getValue('similar')['id'];?>
" class="btn btn-sm btn-outline-primary">Read</a>
						</div>
					</div>
				</div>
			<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
		</div>
	<?php }?>

	<a href="javascript:history.back()" class="btn btn-secondary">← Back</a>
<?php
}
}
/* {/block "content"} */
}
