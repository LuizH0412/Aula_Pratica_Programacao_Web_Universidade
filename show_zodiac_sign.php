<?php include('layouts/header.php'); ?>

<?php

$data_nascimento = $_POST['data_nascimento'];
$dia = date("d", strtotime($data_nascimento));
$mes = date("m", strtotime($data_nascimento));

$signos = simplexml_load_file("signos.xml");

$signo_encontrado = null;

foreach ($signos->signo as $signo) {

    list($diaInicio, $mesInicio) = explode("/", $signo->dataInicio);
    list($diaFim, $mesFim) = explode("/", $signo->dataFim);

    $dataUser = $mes * 100 + $dia;
    $dataInicio = $mesInicio * 100 + $diaInicio;
    $dataFim = $mesFim * 100 + $diaFim;

    if ($dataInicio <= $dataFim) {
        if ($dataUser >= $dataInicio && $dataUser <= $dataFim) {
            $signo_encontrado = $signo;
            break;
        }
    } else {
        if ($dataUser >= $dataInicio || $dataUser <= $dataFim) {
            $signo_encontrado = $signo;
            break;
        }
    }
}
?>

<h1>Resultado</h1>

<?php if ($signo_encontrado): ?>

    <h2><?= $signo_encontrado->signoNome ?></h2>
    <p><?= $signo_encontrado->descricao ?></p>

<?php else: ?>

    <p>Signo não encontrado.</p>

<?php endif; ?>

<a href="index.php" class="btn btn-secondary">Voltar</a>

</body>
</html>