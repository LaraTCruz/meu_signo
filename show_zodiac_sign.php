<?php
function carregarSignos() {
    $xml = simplexml_load_file('signos.xml');
    if (!$xml) {
        die("Erro ao carregar o arquivo XML de signos.");
    }
    return $xml->signo;
}

function obterSigno($dataNascimento) {
    $data = DateTime::createFromFormat('Y-m-d', $dataNascimento);
    if (!$data) return null;

    $dia = (int)$data->format('d');
    $mes = (int)$data->format('m');

    $signos = carregarSignos();

    foreach ($signos as $signo) {
        $dataInicio = DateTime::createFromFormat('d/m', (string)$signo->dataInicio);
        $dataFim = DateTime::createFromFormat('d/m', (string)$signo->dataFim);
        $ano = 2000;
        $dataInicio->setDate($ano, $dataInicio->format('m'), $dataInicio->format('d'));
        $dataFim->setDate($ano, $dataFim->format('m'), $dataFim->format('d'));
        $dataAtual = (clone $data)->setDate($ano, $mes, $dia);

        if ($dataFim < $dataInicio) {
            if ($dataAtual >= $dataInicio || $dataAtual <= $dataFim) {
                return $signo;
            }
        } else {
            if ($dataAtual >= $dataInicio && $dataAtual <= $dataFim) {
                return $signo;
            }
        }
    }
    return null;
}

$birthdate = $_GET['birthdate'] ?? null;
$signo = $birthdate ? obterSigno($birthdate) : null;
?>

<?php include('layouts/header.php'); ?>

<body>
  <div class="container my-5">
    <div class="text-center">
      <?php if ($signo): ?>
        <h2>Seu signo é <strong><?php echo $signo->nome; ?></strong></h2>
        <p class="mt-3"><?php echo $signo->descricao; ?></p>
      <?php else: ?>
        <div class="alert alert-danger mt-4">Data inválida ou signo não encontrado.</div>
      <?php endif; ?>
      <a href="index.php" class="btn btn-secondary mt-4">Voltar</a>
    </div>
  </div>
</body>
</html>
