<html>
    <head>
        <meta charset="UTF-8">
        <title>¡Resultados de datos!</title>
        <script src="https://kit.fontawesome.com/a71707a89a.js" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="./style.css"/>
    </head>

    <body>
        <div class="dive2">
            <h1>Resultados</h1>
            <img src="https://media.tenor.com/RXhAcOaJuiwAAAAM/mr-bean-thumbs-up.gif">
            <?php
            $nombre = $_POST['nombre'] ?? '';

            echo '<p><b>Nombre: </b>'.$nombre.'</p>';

            $edad = $_POST['edad'];
            echo '<p><b>Edad: </b>'.$edad.'</p>';

            $ciudad = $_POST['ciudad'];
            echo '<p><b>Ciudad: </b>'.$ciudad.'</p>';

            $fecha_nacimiento = $_POST['fecha_nacimiento'];
            echo '<p><b>Fecha de Nacimiento: </b>'.$fecha_nacimiento.'</p>';

            $pasatiempo = $_POST['pasatiempo'];
            echo '<p><b>Pasatiempo: </b>'.$pasatiempo.'</p>';
            ?>

            <h2>¡Bien Hecho!</h2>

            <div id="popUpOverlay"></div>
            <div id="popUpBox">
            <div id="box">
                <i class="fas fa-question-circle fa-5x"></i>
                <h1>¿Volver a ingresar datos?</h1>
                <div id="closeModal"></div>
            </div>
            </div>
            <button onclick="Alert.render()" class="btn">¡Volver a Ingresar!</button>
            <script src="./app.js"></script>
        </div>
    </body>
</html>