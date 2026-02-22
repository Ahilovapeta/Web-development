<?php

setcookie("PzaWeb", "PzaWeb", time() - 60 * 60 * 2);
setcookie("PzaWeb_korisnik", "", time() - 60 * 60 * 2);
header("Location: index.html");
?>