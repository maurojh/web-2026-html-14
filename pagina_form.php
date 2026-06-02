<?php
if(isset($_GET['numero'])) {
    echo "Recebido: " . $_GET['numero'];
} else {
    echo "O dado não foi recebido.";
}
?>