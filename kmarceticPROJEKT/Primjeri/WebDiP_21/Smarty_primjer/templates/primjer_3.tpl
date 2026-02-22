{config_load file="primjer.conf"}
<!DOCTYPE html>
<html>
<meta charset="utf-8">    
<title>{#pageTitle#}</title>
<body style="background:{#bodyBgColor#};">
<h2>{$Title} :: {$smarty.now|date_format:"%Y-%m-%d %H:%M:%S"}</h2>
<table style="border:{#tableBorderSize#};background={#tableBgColor#};">
<tr style="background:{#rowBgColor#};"><td>
  <select name="polaznici">
    {html_options options=$polaznici}
  </select></td>
</tr>
<tr style="background:{#rowBgColor#};"><td>
  <select name="pica">
    {html_options options=$pica}
  </select></td>
</tr>
<tr style="background:{#rowBgColor#};"><td>
  <select name="hrana">
    {html_options options=$hrana}
  </select></td>
</tr>
</table>
</body>
</html>
