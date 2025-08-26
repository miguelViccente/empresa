<html>
<body>
    <?php   

    $bd = mysqli_connect("localhost", "root", "", "empresa") or die ("Erro ao conectar");


        $email = $_POST["email"];
        $senha = $_POST["senha"];
    

    $sql_consulta = "SELECT * FROM usuarios WHERE email='$email' AND senha='$senha'";
    $resultado = mysqli_query($bd, $sql_consulta);

    if (mysqli_num_rows($resultado) > 0) {
        while ($usuario = mysqli_fetch_assoc($resultado)) {
            echo "Nome: " . $usuario['nome'] . "<br>";
            echo "E-mail: " . $usuario['email'] . "<br>";
            echo "Senha: " . $usuario['senha'] . "<br>";
            echo "<img src='img/" . $usuario['foto'] . "' width='25%' height='25%'><br>";
        }
    } else {
        echo "Usuario não encontrado ou login/senha incorreta.";
    }

    ?>
</body>
</html>