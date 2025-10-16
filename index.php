<?php include(__DIR__ . '/layouts/header.php'); ?>

<body class="bg-light">
    <div class="container py-5">
        <header class="mb-4">
            <h1 class="h3 mb-1">Qual é o seu signo?</h1>
        </header>

        <form id="signo-form" method="POST" action="show_zodiac_sign.php" novalidate class="needs-validation">
            <div class="mb-3">
                <label for="dataNascimento" class="form-label">Data de Nascimento</label>
                <input type="date" class="form-control" id="dataNascimento" name="data_nascimento" required">
            </div>

            <button type="submit" class="btn btn-primary">Ver meu signo</button>
        </form>
    </div>

</body>

</html>