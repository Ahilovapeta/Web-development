// js/kmarcetic_jquery.js

$(document).ready(function() {

    // --- Validacija forme za registraciju ---
    const $formaRegistracija = $('#forma-registracija');
    if ($formaRegistracija.length) {
        
        $formaRegistracija.on('submit', function(event) {
            let isValid = true;
            let poruka = "";

            // Resetiraj prethodne greške
            $('.error-message').remove();
            $('input').removeClass('error-input');

            // Provjera imena
            if ($('#ime').val().trim() === '') {
                isValid = false;
                $('#ime').addClass('error-input').after('<div class="error-message">Ime je obavezno.</div>');
            }
            // Provjera prezimena
            if ($('#prezime').val().trim() === '') {
                isValid = false;
                $('#prezime').addClass('error-input').after('<div class="error-message">Prezime je obavezno.</div>');
            }
            // Provjera korisničkog imena
            if ($('#korisnicko_ime').val().trim() === '') {
                isValid = false;
                $('#korisnicko_ime').addClass('error-input').after('<div class="error-message">Korisničko ime je obavezno.</div>');
            }
            // Provjera emaila
            const emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
            if (!emailRegex.test($('#email').val())) {
                isValid = false;
                $('#email').addClass('error-input').after('<div class="error-message">Unesite ispravan email.</div>');
            }
            // Provjera lozinke
            if ($('#lozinka').val().length < 6) {
                isValid = false;
                $('#lozinka').addClass('error-input').after('<div class="error-message">Lozinka mora imati barem 6 znakova.</div>');
            }
            // Provjera podudaranja lozinki
            if ($('#lozinka').val() !== $('#ponovljena_lozinka').val()) {
                isValid = false;
                $('#ponovljena_lozinka').addClass('error-input').after('<div class="error-message">Lozinke se ne podudaraju.</div>');
            }

            if (!isValid) {
                event.preventDefault(); // Zaustavi slanje forme
            }
        });

        // AJAX provjera dostupnosti korisničkog imena
        $('#korisnicko_ime').on('keyup', function() {
            const korime = $(this).val();
            const statusDiv = $('#status-korisnickog-imena');

            if (korime.length >= 3) {
                $.ajax({
                    url: '../provjera_korisnika.php', // Putanja do PHP skripte
                    method: 'POST',
                    data: { korisnicko_ime: korime },
                    success: function(response) {
                        if (response === 'zauzeto') {
                            statusDiv.text('Korisničko ime je zauzeto.').css('color', 'red');
                        } else {
                            statusDiv.text('Korisničko ime je dostupno.').css('color', 'green');
                        }
                    }
                });
            } else {
                statusDiv.text('');
            }
        });
    }

    // Dodatni CSS za poruke o greškama
    $('<style>.error-message { color: red; font-size: 0.8em; } .error-input { border: 1px solid red; }</style>').appendTo('head');

});
