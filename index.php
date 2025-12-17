<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
    <title> Registro Alumnos </title>
</head>
<body>
    <div class="contenedor-form">
        <h2>Registro De Alumnos</h2>
        <a class="pepe" href="inicio.php">Ya Tengo Cuenta</a>

        <form action="form_regiatro.php" method="post">
            <div class="grupocontrol">
                <label for="nombre">Nombre(s)</label>
                <input type="text" id="nombre" name="nombre">
            </div>

            <div class="grupocontrol">
                <label for="apellido">Apellidos</label>
                <input type="text" name="apellido" id="apellido">
            </div>
            
            <div class="grupocontrol">
                <label for="fech_nac">Fecha De Nacimiento</label>
                <input type="date" name="fech_nac" id="fech_nac">
            </div>

            <div class="grupocontrol">
                <label>Género</label>
                <div>

                
        
                   <select name="genero" id="genero">
                    <option value="">Seleccionar</option>
                    <option value="Femenino">Femenino</option>
                    <option value="Masculino">Masculino</option>
                    <option value="Otro">Otro</option>
                </select>

                </div>
            </div>

            <div class="grupocontrol">
                <label for="direccion">Direccion</label>
                <textarea name="direccion" id="direccion" rows="3"></textarea>
            </div>

            <div class="grupocontrol">
                <label for="correo">Correo Electronico</label>
                <input type="text" name="correo" id="correo">
            </div>
                        <div class="grupocontrol">
                <label>Especialidad</label>
                <div>

                
        
                   <select name="especialidad" id="especialidad">
                    <option value="">Seleccionar</option>
                    <option value="Programacion">Programacion</option>
                    <option value="Mantenimiento de computo">Mantenimiento de computo</option>
                    <option value="Mecanica Industrial">Mecanica Industrial</option>
                    <option value="logistica">logistica</option>
                    <option value="Electricidad">Electricidad</option>
                </select>
<div class=grupocontrol>
    <label for="turno">Turno</label>
    <div>
        <label for="turno">Matutino</label>
        <input type="radio" id="turno" name="turno" value="Matutino" required>
    
        <label for="turno">Vespertino</label>
        <input type="radio" id="turno" name="turno" value="Vespertino" required>

    </div>


</div>
                </div>
            </div>
            <div class="grupocontrol">
              <label for="usuario">Usuario:</label>
               <input type="text" id="usuario" name="usuario">
            </div>
             <div class="grupocontrol">
                 <label for="contrasena">Contraseña</label>
                 <input type="password" id="contrasena" name="contrasena">
             </div>

             <button type="submit" name="submit" class="btnSubmit">Registrar</button>
             
             
        </form>
    </div>
</body>
</html>