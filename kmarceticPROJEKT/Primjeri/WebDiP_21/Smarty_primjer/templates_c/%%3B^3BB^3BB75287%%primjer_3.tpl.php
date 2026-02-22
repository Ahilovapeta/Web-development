<?php /* Smarty version 2.6.16, created on 2011-04-04 11:50:03
         compiled from primjer_3.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('function', 'config_load', 'primjer_3.tpl', 1, false),array('function', 'html_options', 'primjer_3.tpl', 9, false),array('modifier', 'date_format', 'primjer_3.tpl', 5, false),)), $this); ?>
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
<table border="<?php echo $this->_config[0]['vars']['tableBorderSize']; ?>
" bgcolor="<?php echo $this->_config[0]['vars']['tableBgColor']; ?>
">
<tr bgcolor="<?php echo $this->_config[0]['vars']['rowBgColor']; ?>
"><td>
  <select name="polaznici">
    <?php echo smarty_function_html_options(array('options' => $this->_tpl_vars['polaznici']), $this);?>

  </select></td>
</tr>
<tr bgcolor="<?php echo $this->_config[0]['vars']['rowBgColor']; ?>
"><td>
  <select name="pica">
    <?php echo smarty_function_html_options(array('options' => $this->_tpl_vars['pica']), $this);?>

  </select></td>
</tr>
<tr bgcolor="<?php echo $this->_config[0]['vars']['rowBgColor']; ?>
"><td>
  <select name="hrana">
    <?php echo smarty_function_html_options(array('options' => $this->_tpl_vars['hrana']), $this);?>

  </select></td>
</tr>
</table>
</body>
</html>