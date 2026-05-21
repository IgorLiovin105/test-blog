<?php
/* Smarty version 5.8.0, created on 2026-05-21 07:17:20
  from 'file:category.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a0eb18095cf31_67535070',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b2aa1c9bdd138663c92c2bc19d93a4fa2339d489' => 
    array (
      0 => 'category.tpl',
      1 => 1779347826,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6a0eb18095cf31_67535070 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/var/www/html/templates';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_9209392976a0eb1807eb183_12563814', "content");
$_smarty_tpl->getInheritance()->endChild($_smarty_tpl, "layout.tpl", $_smarty_current_dir);
}
/* {block "content"} */
class Block_9209392976a0eb1807eb183_12563814 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/var/www/html/templates';
?>

	<h1><?php echo $_smarty_tpl->getValue('category')['name'];?>
</h1>
	<p class="lead"><?php echo $_smarty_tpl->getValue('category')['description'];?>
</p>

	<div class="mb-3">
		<label>Sort by:</label>
		<a href="?sort=date&page=1" class="btn btn-sm <?php if ($_smarty_tpl->getValue('sort') == 'date') {?>btn-primary<?php } else { ?>btn-outline-secondary<?php }?>">Date</a>
		<a href="?sort=views&page=1" class="btn btn-sm <?php if ($_smarty_tpl->getValue('sort') == 'views') {?>btn-primary<?php } else { ?>btn-outline-secondary<?php }?>">Views</a>
	</div>

	<?php if (( !$_smarty_tpl->hasVariable('posts') || empty($_smarty_tpl->getValue('posts')))) {?>
		<p>No posts found.</p>
	<?php } else { ?>
		<div class="row">
			<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('posts'), 'post');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('post')->value) {
$foreach0DoElse = false;
?>
				<div class="col-lg-4 col-md-6 mb-4">
					<div class="card h-100">
						<?php if ($_smarty_tpl->getValue('post')['image']) {?>
							<img src="<?php echo $_smarty_tpl->getValue('post')['image'];?>
" class="card-img-top" alt="<?php echo $_smarty_tpl->getValue('post')['title'];?>
">
						<?php }?>
						<div class="card-body">
							<h5 class="card-title"><?php echo $_smarty_tpl->getValue('post')['title'];?>
</h5>
							<p class="card-text"><?php echo $_smarty_tpl->getValue('post')['description'];?>
</p>
							<p class="text-muted">
								Views: <?php echo $_smarty_tpl->getValue('post')['views'];?>
 |
								Date: <?php echo $_smarty_tpl->getSmarty()->getModifierCallback('date_format')($_smarty_tpl->getValue('post')['created_at'],"%Y-%m-%d");?>

							</p>
							<a href="/post/<?php echo $_smarty_tpl->getValue('post')['id'];?>
" class="btn btn-primary">Read More</a>
						</div>
					</div>
				</div>
			<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
		</div>

		<?php if ($_smarty_tpl->getValue('total_pages') > 1) {?>
			<nav>
				<ul class="pagination">
					<?php
$_smarty_tpl->assign('i', null);$_smarty_tpl->tpl_vars['i']->step = 1;$_smarty_tpl->tpl_vars['i']->total = (int) ceil(($_smarty_tpl->tpl_vars['i']->step > 0 ? $_smarty_tpl->getValue('total_pages')+1 - (1) : 1-($_smarty_tpl->getValue('total_pages'))+1)/abs($_smarty_tpl->tpl_vars['i']->step));
if ($_smarty_tpl->tpl_vars['i']->total > 0) {
for ($_smarty_tpl->tpl_vars['i']->value = 1, $_smarty_tpl->tpl_vars['i']->iteration = 1;$_smarty_tpl->tpl_vars['i']->iteration <= $_smarty_tpl->tpl_vars['i']->total;$_smarty_tpl->tpl_vars['i']->value += $_smarty_tpl->tpl_vars['i']->step, $_smarty_tpl->tpl_vars['i']->iteration++) {
$_smarty_tpl->tpl_vars['i']->first = $_smarty_tpl->tpl_vars['i']->iteration === 1;$_smarty_tpl->tpl_vars['i']->last = $_smarty_tpl->tpl_vars['i']->iteration === $_smarty_tpl->tpl_vars['i']->total;?>
						<li class="page-item <?php if ($_smarty_tpl->getValue('i') == $_smarty_tpl->getValue('current_page')) {?>active<?php }?>">
							<a class="page-link" href="?page=<?php echo $_smarty_tpl->getValue('i');?>
&sort=<?php echo $_smarty_tpl->getValue('sort');?>
"><?php echo $_smarty_tpl->getValue('i');?>
</a>
						</li>
					<?php }
}
?>
				</ul>
			</nav>
		<?php }?>
	<?php }
}
}
/* {/block "content"} */
}
