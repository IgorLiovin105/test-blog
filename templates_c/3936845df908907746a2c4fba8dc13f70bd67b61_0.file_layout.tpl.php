<?php
/* Smarty version 5.8.0, created on 2026-05-21 06:08:21
  from 'file:layout.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a0ea1552848d0_55121620',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3936845df908907746a2c4fba8dc13f70bd67b61' => 
    array (
      0 => 'layout.tpl',
      1 => 1779339460,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6a0ea1552848d0_55121620 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/var/www/html/templates';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, false);
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo (($tmp = $_smarty_tpl->getValue('title') ?? null)===null||$tmp==='' ? 'My Blog' ?? null : $tmp);?>
</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="/css/style.css" rel="stylesheet">
</head>

<body>
	<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
		<div class="container">
			<a class="navbar-brand" href="/">My Blog</a>
		</div>
	</nav>

	<div class="container mt-4">
		<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_9352769336a0ea155284134_24482241', "content");
?>

	</div>

	<footer class="bg-dark text-white text-center py-3 mt-5">
		<p>&copy; 2024 My Blog. All rights reserved.</p>
	</footer>

	<?php echo '<script'; ?>
 src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"><?php echo '</script'; ?>
>
</body>

</html><?php }
/* {block "content"} */
class Block_9352769336a0ea155284134_24482241 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = '/var/www/html/templates';
?>
Default content<?php
}
}
/* {/block "content"} */
}
