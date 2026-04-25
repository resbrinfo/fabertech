<?php
ob_start();
session_start();
error_reporting(E_WARNING);
?>
<?php
 ini_set('default_charset','UTF-8');
?>


<?php
    define('url', 'http://localhost/teste/ia-fabertech/');

    $paginas = array('quem-somos', 'cursos', 'detalhes', 'login', 'treinamentos', 'treinamento-detalhes', 'criar_primeiro_usuario', 'nossos_clientes', '403', '404',);

        $url = explode('/', $_GET['url']);
        $arquivo = $url[0];
        $identificador = $url[1];
?>

<?php include 'conexao.php';?>
<?php include ('includes/header.php'); ?>
<?php include ('includes/navbar.php'); ?>

<?php
                        if($arquivo != '' && in_array($arquivo, $paginas))
                        {
                            include "$arquivo.php";
                        }
                        elseif($arquivo == '')
                        {
                            include 'home.php';
                        }
                        else
                        {
                            include '404.php';
                        }
                    ?>





<?php include('includes/footer.php'); ?>
<?php ob_end_flush(); ?>



