<html>
<body>
 
<?php
 
$bd = mysqli_connect("localhost", "root", "", "empresa") or die ("Erro ao conectar");
 
$nome =          $_POST["nome"];
$email =         $_POST["email"];
$telefone =      $_POST["telefone"];
$senha =         $_POST["senha"];
 
$sql = "INSERT INTO usuarios (nome, email, fone, senha)
        VALUES ('$nome', '$email', '$telefone', '$senha')";
 
if (mysqli_query($bd, $sql)) {
    echo "Registrado com sucesso<br>";
}   else {
    echo "Não registrado<br>";
}
 
$arquivo = $_FILES['arquivo']['name'];
$destino = 'c:/xampp/htdocs/imagens/img/' . $arquivo;
$arquivo_tmp = $_FILES['arquivo']['tmp_name'];
move_uploaded_file( $arquivo_tmp, $destino);
echo "arquivo <b><i>$arquivo</i></b> movido para a pasta <b>img/</b><br>";
echo "<img src = img/$arquivo width=25% heigth=25%>";
 
?>
 
</body>
</html>