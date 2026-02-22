<?xml version="1.0"?>
<xsl:stylesheet version="1.0" 
  xmlns:xsl="http://www.w3.org/1999/XSL/Transform">

    <xsl:template match="teski_atomi">
      <html>
        <head>
          <title>Heavy atoms</title>
        </head>
        <body>
          <h1>Heavy atoms</h1>
          <table border="1">
            <th>Element</th>
            <th>Symbol</th>
            <th>Atomic Weight</th>
            <xsl:apply-templates>
              <xsl:sort select="@name"/>
            </xsl:apply-templates>
          </table>
        </body>
      </html>
    </xsl:template>

    <xsl:template match="atom">
      <tr>
        <td><xsl:value-of select="@name"/></td>
        <td><xsl:value-of select="@symbol"/></td>
        <td><xsl:value-of select="@atomic_weight"/></td>
      </tr>
    </xsl:template>

</xsl:stylesheet>
