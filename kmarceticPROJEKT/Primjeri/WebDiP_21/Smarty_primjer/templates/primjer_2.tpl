{config_load file="primjer.conf"}
<!DOCTYPE html>
<html>
<meta charset="utf-8">    
<title>{#pageTitle#}</title>
<body style="background:{#bodyBgColor#};">
<h2>{$Title} :: {$smarty.now|date_format:"%Y-%m-%d %H:%M:%S"}</h2>
  <select name="pr_jezik">
    {html_options values=$pj_voli_values output=$pj_voli_output}
  </select>
</body>
</html>
