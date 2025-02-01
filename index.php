<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Previsao do Tempo</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-dark">
    <?php

    include_once('api.php');
    include_once('config.php');


    $dia = 4;

    $hoje_dia = date('d/m/Y');
    $amanha_dia = date('d/m/Y', strtotime('+1 day'));
    $depois_dia = date('d/m/Y', strtotime('+2 day'));
    $depoisdepois_dia = date('d/m/Y', strtotime('+3 day'));

    $previsao = Api::get($cidade, $dia);
    $mensagem = $previsao['mensagem'];

    $dados = json_decode($previsao['dados'], true);
    $local = [];
    $local['cidade'] = $dados['location']['name'];
    $local['regiao'] = $dados['location']['region'];
    $local['pais'] = $dados['location']['country'];

    $hoje['temperatura'] = $dados['current']['temp_c'];
    $hoje['clima'] = $dados['current']['condition']['text'];
    $hoje['minima'] = $dados['forecast']['forecastday'][0]['day']['mintemp_c'];
    $hoje['maxima'] = $dados['forecast']['forecastday'][0]['day']['maxtemp_c'];
    $img = $dados['current']['condition']['icon'];

    $amanha['temperatura'] = $dados['forecast']['forecastday'][1]['day']['avgtemp_c'];
    $amanha['clima'] = $dados['forecast']['forecastday'][1]['day']['condition']['text'];
    $amanha['minima'] = $dados['forecast']['forecastday'][1]['day']['mintemp_c'];
    $amanha['maxima'] = $dados['forecast']['forecastday'][1]['day']['maxtemp_c'];
    $imgamanha = $dados['forecast']['forecastday'][1]['day']['condition']['icon'];

    $depois['temperatura'] = $dados['forecast']['forecastday'][2]['day']['avgtemp_c'];
    $depois['clima'] = $dados['forecast']['forecastday'][2]['day']['condition']['text'];
    $depois['minima'] = $dados['forecast']['forecastday'][2]['day']['mintemp_c'];
    $depois['maxima'] = $dados['forecast']['forecastday'][2]['day']['maxtemp_c'];
    $imgdepois = $dados['forecast']['forecastday'][2]['day']['condition']['icon'];

    $depoisdepois['temperatura'] = $dados['forecast']['forecastday'][3]['day']['avgtemp_c'];
    $depoisdepois['clima'] = $dados['forecast']['forecastday'][3]['day']['condition']['text'];
    $depoisdepois['minima'] = $dados['forecast']['forecastday'][3]['day']['mintemp_c'];
    $depoisdepois['maxima'] = $dados['forecast']['forecastday'][3]['day']['maxtemp_c'];
    $imgdepoisdepois = $dados['forecast']['forecastday'][3]['day']['condition']['icon'];

    ?>
    <div class="container bg-light" style="border-radius: 40px;">
        <div class="mt-3 pt-3 pb-5 pl-5 pr-5">
            <h1 class="text-center mt-5 mb-1">Previsão do Tempo <br><?php echo $local['cidade'] . " - " . $local['regiao'] . " - " . $local['pais'] ?></h1>
            <h4 class="text-center mb-5"><?= $mensagem ?></h4>
            <div class="row mt-5 mb-5">
                <div class="col-6">
                    <h2>
                        Dia: <?= $hoje_dia; ?>
                    </h2>
                </div>
                <div class="col-6">
                    <form action="" method="POST">
                        <input type="text" name="cidade" placeholder="Digite a cidade" class="form-control">
                        <button type="submit" class="form-control">Consultar Previsão do Tempo</button>
                    </form>
                </div>
            </div>
            <div class="row mt-3 ">
                <div style="border-radius: 20px;" class="col-12 border row">
                    <div class="col-5">
                        <h2>Hoje</h2>
                        <p>Temperatura: <?= $hoje['temperatura'] ?></p>
                        <p>Clima: <?= $hoje['clima'] ?></p>
                    </div>
                    <div class="col-5 pt-5">
                        <p>Mínima: <?= $hoje['minima'] ?></p>
                        <p>Máxima: <?= $hoje['maxima'] ?></p>
                    </div>
                    <div class="col-1 pt-4">
                        <?php echo "<img src='$img'>" ?>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div style="border-radius: 20px;" class="col-12 border row">
                    <div class="col-5">
                        <h2>Dia <?= $amanha_dia ?></h2>
                        <p>Temperatura: <?= $amanha['temperatura'] ?></p>
                        <p>Clima: <?= $amanha['clima'] ?></p>
                    </div>
                    <div class="col-5 pt-5">
                        <p>Mínima: <?= $amanha['minima'] ?></p>
                        <p>Máxima: <?= $amanha['maxima'] ?></p>
                    </div>
                    <div class="col-1 pt-4">
                        <?php echo "<img src='$imgamanha'> " ?>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div style="border-radius: 20px;" class="col-12 border row">
                    <div class="col-5">
                        <h2>Dia <?= $depois_dia ?></h2>
                        <p>Temperatura: <?= $depois['temperatura'] ?></p>
                        <p>Clima: <?= $depois['clima'] ?></p>
                    </div>
                    <div class="col-5 pt-5">
                        <p>Mínima: <?= $depois['minima'] ?></p>
                        <p>Máxima: <?= $depois['maxima'] ?></p>
                    </div>
                    <div class="col-1 pt-4">
                        <?php echo "<img src='$imgdepois'> " ?>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div style="border-radius: 20px;" class="col-12 border row">
                    <div class="col-5">
                        <h2>Dia <?= $depoisdepois_dia ?></h2>
                        <p>Temperatura: <?= $depoisdepois['temperatura'] ?></p>
                        <p>Clima: <?= $depoisdepois['clima'] ?></p>
                    </div>
                    <div class="col-5 pt-5">
                        <p>Mínima: <?= $depoisdepois['minima'] ?></p>
                        <p>Máxima: <?= $depoisdepois['maxima'] ?></p>
                    </div>
                    <div class="col-1 pt-4">
                        <?php echo "<img src='$imgdepoisdepois'> " ?>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>