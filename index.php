<?php
function calcular_escala() {
    $diametroTierraEscala = 0.01; // 1 cm convertido a metros
    $diametroTierraReal = 6.37e6; // dato dado por el profesor
    return $diametroTierraEscala / $diametroTierraReal;
}

function calcular_diametro_sol() {
    $diametroSolReal = 1.3927e9; // metros
    $escala = calcular_escala();
    return $diametroSolReal * $escala;
}

function calcular_distancia_tierra_sol() {
    $distanciaReal = 1.496e11; // metros
    $escala = calcular_escala();
    return $distanciaReal * $escala;
}

$escala = calcular_escala();
$diametroSolEscala = calcular_diametro_sol();
$distanciaTierraSolEscala = calcular_distancia_tierra_sol();
?>

<!DOCTYPE html>
<html lang="es-mx">
<head>
    <meta charset="UTF-8">
    <title>Práctica 9 - Problema de Energía Solar</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f2f4f8;
            color: #222;
        }

        header {
            background: #1b355f;
            color: white;
            padding: 20px;
            text-align: center;
        }

        nav {
            background: #10213f;
            padding: 10px;
            text-align: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 15px;
            font-weight: bold;
        }

        #contenedor {
            width: 90%;
            margin: 25px auto;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-areas:
                "problema problema problema problema"
                "datos datos formulas formulas"
                "calculos calculos resultado resultado";
            gap: 15px;
        }

        section {
            padding: 18px;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,0.15);
        }

        .problema {
            grid-area: problema;
            background: #dbeafe;
        }

        .datos {
            grid-area: datos;
            background: #fef3c7;
        }

        .formulas {
            grid-area: formulas;
            background: #dcfce7;
        }

        .calculos {
            grid-area: calculos;
            background: #ede9fe;
        }

        .resultado {
            grid-area: resultado;
            background: #bbf7d0;
        }

        h2 {
            margin-top: 0;
            color: #1b355f;
        }

        .res {
            font-size: 1.4em;
            font-weight: bold;
            color: #065f46;
        }

        footer {
            background: #1b355f;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 25px;
        }

        @media(max-width: 800px) {
            #contenedor {
                grid-template-columns: 1fr;
                grid-template-areas:
                    "problema"
                    "datos"
                    "formulas"
                    "calculos"
                    "resultado";
            }
        }
    </style>
</head>

<body>

<header>
    <h1>phpStem 2025</h1>
    <p>Práctica 9 - Migración de JavaScript a PHP</p>
</header>

<nav>
    <a href="index.php">Inicio</a>
    <a href="#">Problema Energía Solar</a>
</nav>

<main id="contenedor">

    <section class="problema">
        <h2>Problema</h2>
        <p>
            Suponer que la Tierra es una esfera de 1 cm de diámetro.
            Recordar que su diámetro medio es 6.37 x 10<sup>6</sup> m.
        </p>
        <p>
            Usando la escala anterior, calcular:
        </p>
        <p>
            a) El diámetro del Sol. <br>
            b) La distancia entre la Tierra y el Sol.
        </p>
    </section>

    <section class="datos">
        <h2>Datos</h2>
        <p>Diámetro de la Tierra a escala = 1 cm = 0.01 m</p>
        <p>Diámetro real de la Tierra = 6.37 x 10<sup>6</sup> m</p>
        <p>Diámetro real del Sol = 1.3927 x 10<sup>9</sup> m</p>
        <p>Distancia Tierra-Sol = 1.496 x 10<sup>11</sup> m</p>
    </section>

    <section class="formulas">
        <h2>Fórmulas</h2>
        <p>Escala = Diámetro de la Tierra a escala / Diámetro real de la Tierra</p>
        <p>Magnitud a escala = Magnitud real x Escala</p>
    </section>

    <section class="calculos">
        <h2>Solución</h2>
        <p>
            Primero se calcula la escala:
        </p>
        <p>
            Escala = 0.01 / 6.37 x 10<sup>6</sup>
        </p>
        <p>
            Escala = <?php echo $escala; ?>
        </p>
        <p>
            Después se multiplica el diámetro real del Sol y la distancia real
            Tierra-Sol por la escala obtenida.
        </p>
    </section>

    <section class="resultado">
        <h2>Resultado</h2>

        <p>a) El diámetro del Sol a escala es:</p>
        <p class="res">
            <?php echo number_format($diametroSolEscala, 2); ?> m
        </p>
        <p>
            Equivale aproximadamente a
            <?php echo number_format($diametroSolEscala * 100, 2); ?> cm.
        </p>

        <hr>

        <p>b) La distancia entre la Tierra y el Sol a escala es:</p>
        <p class="res">
            <?php echo number_format($distanciaTierraSolEscala, 2); ?> m
        </p>
    </section>

</main>

<footer>
    Creative Commons versión 3.0 SciSoft 2025
</footer>

</body>
</html>