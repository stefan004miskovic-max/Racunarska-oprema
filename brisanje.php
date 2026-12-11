<?php
require_once 'config.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id && $id > 0) {
    $oprema->obrisiOpremu($id);
    header('Location: index.php?poruka=' . urlencode('Stavka je obrisana iz evidencije.'));
    exit;
}

header('Location: index.php');
exit;
