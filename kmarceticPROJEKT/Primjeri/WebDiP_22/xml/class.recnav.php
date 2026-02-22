<?php

  // Default number of records
  define("DEFAULT_NUM_RECS", 10);
  define("DEFAULT_TEMPLATE_HEADER", "<table width='100%' cellspacing='0' cellpadding='0' border='0'><tr><td width='10%' height='21' bgcolor='black' align='center'><font color='white' face='verdana' size='1'><b>Zemlja</b></font></td><td width='80%' height='21' bgcolor='black'><font color='white' face='verdana' size='1'><b>Kontinent</b></font></td></tr>");
  define("DEFAULT_TEMPLATE", "<tr><td width='10%' height='21' align='center'><font face='verdana' size='1' color='darkblue'><b><| row0 |></b></font></td><td width='80%' height='21'><font face='verdana' size='1' color='black'><| row1 |></font></td></tr>");
  define("DEFAULT_TEMPLATE_FOOTER", "</table>");

  class RecNav
  {
    function RecNav(&$LinkIdentifier, $Query, $Template=DEFAULT_TEMPLATE, $TemplateHeader=DEFAULT_TEMPLATE_HEADER, $TemplateFooter=DEFAULT_TEMPLATE_FOOTER, $RecsPerPage=DEFAULT_NUM_RECS)
    {
      // Validate constructor parameters
      if(!@mysql_query("SELECT 1", $LinkIdentifier))
      { die("MYSQL link identifier is invalid"); }
      else
      {
        $this->__linkId = $LinkIdentifier;
      }

      if(!ereg("^SELECT", $Query))
        { die("Invalid query: query must start with 'SELECT'"); }

      else
        { $this->__query = $Query; }

      if($Template == "")
        { $this->__template = DEFAULT_TEMPLATE; }
      else
        { $this->__template = $Template; }

      if($TemplateHeader == "")
        { $this->__templateHeader = DEFAULT_TEMPLATE_HEADER; }
      else
        { $this->__templateHeader = $TemplateHeader; }

      if($TemplateFooter == "")
        { $this->__templateFooter = DEFAULT_TEMPLATE_FOOTER; }
      else
        { $this->__templateFooter = $TemplateFooter; }

      if(!is_numeric($RecsPerPage) || $RecsPerPage < 1)
        { $this->__recsPerPage = DEFAULT_NUM_RECS; }
      else
        { $this->__recsPerPage = $RecsPerPage; }
    }

    function ShowRecs($Page=1)
    {
      // Using the classes variables and the $Page variable,
      // the ShowRecs function will query the database and
      // return the records based on the $__template variable.

      $finalOutput = $this->__templateHeader;

      if($Page <= 1)
        {
          $Page = 1;
          $query = $this->__query . " LIMIT 0, " . $this->__recsPerPage;
        }
      else
        { $query = $this->__query . " LIMIT " . (($Page-1) * $this->__recsPerPage) . ", " . $this->__recsPerPage; }

      $result = mysql_query($query);
      $hasRecords = mysql_num_rows($result) == 0 ? false : true;

      if($hasRecords)
      {
        // At least one records returned from the query
        while($row = mysql_fetch_row($result))
        {
          $newRow = $this->__template;

          for($i = 0; $i < mysql_num_fields($result); $i++)
           { $newRow = str_replace("<| row" . $i . " |>", $row[$i], $newRow); }

          $finalOutput .= $newRow;
        }
      }
      else
      {
        // No records returned from the query
        $newRow = $this->__template;
        $newRow = str_replace("<| row0 |>", "No records found", $newRow);

        // Replace all template tags with &nbsp;
        $newRow = ereg_replace("<| row[0-9] |>", "&nbsp;", $newRow);

        $finalOutput .= $newRow;
      }

      $finalOutput .= $this->__templateFooter;

      // Build the recordset paging links
      $numTotalRecs = mysql_num_rows(mysql_query($this->__query));
      $numPages = ceil($numTotalRecs / $this->__recsPerPage);
      $nav = "";

      // Can we have a link to the previous page?
      if($Page > 1)
        $nav .= "<a href='" . $_SERVER["SCRIPT_NAME"] . "?page=" . ($Page-1) . "'>&lt;&lt; Prev</a> |";

      for($i = 1; $i < $numPages+1; $i++)
      {
        if($Page == $i)
        {
          // Bold the page and dont make it a link
          $nav .= " <b>$i</b> |";
        }
        else
        {
          // Link the page
          $nav .= " <a href='" . $_SERVER["SCRIPT_NAME"] . "?page=$i'>$i</a> |";
        }
      }

      // Can we have a link to the next page?
      if($Page < $numPages)
        $nav .= " <a href='" . $_SERVER["SCRIPT_NAME"] . "?page=" . ($Page+1) . "'>Next &gt;&gt;</a>";

      // Strip the trailing pipe if there is one
//      $nav = ereg_replace("|$", "", $nav);

      $finalOutput .= "<div align='right'><font face='verdana' size='1'><br>Pages: $nav</font></div>";

      return $finalOutput;
    }

    public $__linkId;
    public $__dbType;
    public $__query;
    public $__template;
    public $__templateHeader;
    public $__templateFooter;
    public $__recsPerPage;

  }
?>