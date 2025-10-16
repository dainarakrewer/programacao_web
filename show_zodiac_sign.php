<?php include(__DIR__ . '/layouts/header.php'); ?>

<body class="bg-light">
<div class="container py-5">
    <header class="mb-4">
        <h1 class="h3 mb-1">Resultado</h1>
    </header>

<?php
$data = isset($_POST['data_nascimento']) ? DateTimeImmutable::createFromFormat('Y-m-d', $_POST['data_nascimento']) : null;
if (!$data) { echo '<div class="alert alert-danger">Data inválida.</div><a href="index.php" class="btn btn-secondary mt-2">Voltar</a></div></body></html>'; exit; }

$signos = simplexml_load_file("signos.xml");
if (!$signos) { echo '<div class="alert alert-danger">signos.xml não encontrado.</div><a href="index.php" class="btn btn-secondary mt-2">Voltar</a></div></body></html>'; exit; }

function ddmm($s, $ano){ return DateTimeImmutable::createFromFormat('d/m/Y', trim($s)."/$ano")->setTime(0,0,0); }
function dentro($n, $i, $f){ return ($i <= $f) ? ($n >= $i && $n <= $f) : ($n >= $i || $n <= $f); }

$ano = (int)$data->format('Y');
$encontrado = null;

foreach ($signos->signo as $s) {
    $i = ddmm((string)$s->dataInicio, $ano);
    $f = ddmm((string)$s->dataFim, $ano);
    if ($i && $f && dentro($data, $i, $f)) {
        $encontrado = [
            'nome' => (string)$s->signoNome,
            'descricao' => (string)$s->descricao,
            'inicio' => $i->format('d/m'),
            'fim' => $f->format('d/m')
        ];
        break;
    }
}
?>

<?php if ($encontrado): ?>
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="h4 mb-2"><?php echo htmlspecialchars($encontrado['nome'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <p class="text-muted mb-1">Período: <?php echo $encontrado['inicio'] . ' – ' . $encontrado['fim']; ?></p>
            <hr>
            <p class="mb-0"><?php echo nl2br(htmlspecialchars($encontrado['descricao'], ENT_QUOTES, 'UTF-8')); ?></p>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-warning">Não foi possível determinar o signo para a data informada.</div>
<?php endif; ?>

    <a href="index.php" class="btn btn-secondary mt-3">Voltar</a>
</div>
</body>
</html>
