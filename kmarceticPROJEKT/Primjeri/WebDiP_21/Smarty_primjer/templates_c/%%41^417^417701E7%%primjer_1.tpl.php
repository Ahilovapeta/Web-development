<?php /* Smarty version 2.6.16, created on 2009-05-11 13:44:39
         compiled from primjer_1.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('function', 'config_load', 'primjer_1.tpl', 1, false),array('modifier', 'date_format', 'primjer_1.tpl', 5, false),)), $this); ?>
<?php echo smarty_function_config_load(array('file' => "primjer.conf"), $this);?>

<!DOCTYPE html>
<html>
<title><?php echo $this->_config[0]['vars']['pageTitle']; ?>
</title>
<body bgcolor="<?php echo $this->_config[0]['vars']['bodyBgColor']; ?>
">
<h2><?php echo $this->_tpl_vars['Title']; ?>
 :: <?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp, "%Y-%m-%d %H:%M:%S") : smarty_modifier_date_format($_tmp, "%Y-%m-%d %H:%M:%S")); ?>
</h2>
<table border="<?php echo $this->_config[0]['vars']['tableBorderSize']; ?>
" bgcolor="<?php echo $this->_config[0]['vars']['tableBgColor']; ?>
">
<tr bgcolor="<?php echo $this->_config[0]['vars']['rowBgColor']; ?>
"><td>
<?php unset($this->_sections['i']);
$this->_sections['i']['name'] = 'i';
$this->_sections['i']['loop'] = is_array($_loop=$this->_tpl_vars['pj_voli_values']) ? count($_loop) : max(0, (int)$_loop); unset($_loop);
$this->_sections['i']['show'] = true;
$this->_sections['i']['max'] = $this->_sections['i']['loop'];
$this->_sections['i']['step'] = 1;
$this->_sections['i']['start'] = $this->_sections['i']['step'] > 0 ? 0 : $this->_sections['i']['loop']-1;
if ($this->_sections['i']['show']) {
    $this->_sections['i']['total'] = $this->_sections['i']['loop'];
    if ($this->_sections['i']['total'] == 0)
        $this->_sections['i']['show'] = false;
} else
    $this->_sections['i']['total'] = 0;
if ($this->_sections['i']['show']):

            for ($this->_sections['i']['index'] = $this->_sections['i']['start'], $this->_sections['i']['iteration'] = 1;
                 $this->_sections['i']['iteration'] <= $this->_sections['i']['total'];
                 $this->_sections['i']['index'] += $this->_sections['i']['step'], $this->_sections['i']['iteration']++):
$this->_sections['i']['rownum'] = $this->_sections['i']['iteration'];
$this->_sections['i']['index_prev'] = $this->_sections['i']['index'] - $this->_sections['i']['step'];
$this->_sections['i']['index_next'] = $this->_sections['i']['index'] + $this->_sections['i']['step'];
$this->_sections['i']['first']      = ($this->_sections['i']['iteration'] == 1);
$this->_sections['i']['last']       = ($this->_sections['i']['iteration'] == $this->_sections['i']['total']);
?>
	<?php echo $this->_tpl_vars['pj_voli_values'][$this->_sections['i']['index']]; ?>
/<?php echo $this->_tpl_vars['pj_voli_output'][$this->_sections['i']['index']]; ?>
<br>
<?php endfor; endif; ?>
</td>
</tr>
</table>
</body>
</html>