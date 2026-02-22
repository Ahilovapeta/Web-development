<?php /* Smarty version 2.6.16, created on 2011-04-04 09:26:45
         compiled from primjer_4.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('function', 'config_load', 'primjer_4.tpl', 1, false),array('function', 'html_table', 'primjer_4.tpl', 6, false),array('modifier', 'date_format', 'primjer_4.tpl', 5, false),)), $this); ?>
<?php echo smarty_function_config_load(array('file' => "primjer.conf"), $this);?>

<!DOCTYPE html>
<html>
<title><?php echo $this->_config[0]['vars']['pageTitle']; ?>
</title>
<body bgcolor="<?php echo $this->_config[0]['vars']['bodyBgColor']; ?>
">
<h2><?php echo $this->_tpl_vars['Title']; ?>
 :: <?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp, "%d-%m-%Y %H:%M:%S") : smarty_modifier_date_format($_tmp, "%d-%m-%Y %H:%M:%S")); ?>
</h2>
<?php echo smarty_function_html_table(array('loop' => $this->_tpl_vars['polaznici'],'cols' => 3), $this);?>

</body>
</html>