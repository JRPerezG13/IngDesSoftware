<html>
    <head>
        <meta charset="UTF-8">
        <title>Captura de Datos</title>
        <script src="https://kit.fontawesome.com/a71707a89a.js" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="./style.css">
    </head>

    <body>
        <div class="dive">
            <h1>Captura de datos personales</h1>  
            <br>
            
            <h2>Ingresa los datos que se te piden</h2>
            <br>
            
            <p>Mi primera encuesta</p>
            <hr>
            <form action="resultados.php" method="POST">
                <label for="Name">Nombre</label>
                <input type="text" id="Name" name="nombre" value="Ingresa tu nombre"/><hr>

                <label for="Age">Edad</label>
                <input type="number" id="Age" name="edad" value=""/><hr>

                <label for="City">Ciudad donde vives</label>
                <input type="text" id="City" name="ciudad" value="Ingresa tu ciudad donde vive"/><hr>

                <label for="Birthdate">Fecha de Nacimiento</label>
                <input type="date" id="Birthdate" name="fecha_nacimiento"/><hr>

                <label for="Hobby">Pasatiempo favorito</label>
                <input type="text" id="Hobby" name="pasatiempo" value="Ingresa tu pasatiempo favorito"/><hr>

                <button type="submit">¡Ingresamos Datos!</button>
            </form>
        </div>
    </body>
</html>