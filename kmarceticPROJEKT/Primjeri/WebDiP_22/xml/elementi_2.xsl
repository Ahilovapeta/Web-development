<?xml version="1.0"?>
<xsl:stylesheet version="1.0" 
  xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

    <xsl:template match="PERIODIC_TABLE">
      <html>
        <head>
          <title>Atomic Number vs. Atomic Weight</title>
        </head>
        <body>
          <h1>Atomic Number vs. Atomic Weight</h1>
		  Stilska datoteka: <a href="elementi_2.php?xsl=elementi_2_1.xsl">elementi_2_1.xsl</a><br/><br/>		  
          <table border="1">
            <th>Atomic Number</th>
            <th>Element</th>
            <th>Atomic Weight</th>
            <xsl:apply-templates>
              <xsl:sort data-type="number" select="ATOMIC_NUMBER"/>
            </xsl:apply-templates>
          </table>
        </body>
      </html>
    </xsl:template>

    <xsl:template match="ATOM">
      <xsl:variable name="position"><xsl:value-of select="position()"/></xsl:variable>
      <xsl:variable name="style">
      <xsl:choose>
        <xsl:when test="$position mod 2 = 0">
          #e0e0e0
        </xsl:when>
        <xsl:otherwise>
          #ffffff
        </xsl:otherwise>
      </xsl:choose>
      </xsl:variable>

      <tr style="BACKGROUND-COLOR: {$style};">
        <td align="center"><xsl:value-of select="ATOMIC_NUMBER"/></td>
        <td><xsl:value-of select="NAME"/></td>
        <td><xsl:value-of select="ATOMIC_WEIGHT"/></td>
      </tr>
    </xsl:template>

</xsl:stylesheet>
