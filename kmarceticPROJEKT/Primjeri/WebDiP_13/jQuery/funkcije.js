/* 
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */
function isprazniIzbornik(izbornikID)
{
    $(izbornikID).children().remove();
}

function puniIzbornikPredmetima(izbornikID)
{
    $.ajax({
        url: 'jquery_03.php',
        type: 'GET',
        dataType: 'xml',
        success: function(xml) {
            isprazniIzbornik(izbornikID);
            $(xml).find('name').each(function() {
                $(izbornikID).append('<option value="' + $(this).attr('studij') + "#" + $(this).attr('sifra') + '">' +
                        $(this).attr('studij') + " / " + $(this).text() + '</option>');
            });
        },
        error: function(error) {
            alert("Pogreška: " + error.responseText);
        }
    });
}



