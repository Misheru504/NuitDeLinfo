<?php
    date_default_timezone_set('Europe/Paris');
    session_start();

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    define('ROOT_PATH', __DIR__);
    define('BASE_URL', 'http://localhost/NuitDeLinfo');
    define('DEFAULT_CONTROLLER', 'Accueil');
    define('DEFAULT_ACTION', 'showPage');

    // autochargement des class
    require_once ROOT_PATH.'/autoload.php';
    
    // récupère les paramètres de l'url
    if(isset($_GET) && !empty($_GET)){
        // extrait les valeurs du tableau $_GET
        extract($_GET);
        $controller = ucfirst($controller);
    } else {
        // s'il n' en a pas alors c'est la page par défaut
        $controller = DEFAULT_CONTROLLER;
        $action = DEFAULT_ACTION;
    }

    if(ressembleAUnClientCli())
    {
        $action.='Curl';
    }

    // s'il y a des paramètres en + de controller et action :
    // ils sont stockés dans un array nommé $params
    $params = array();
    foreach($_GET as $key => $value){
        if(($key != 'controller') && ($key != 'action')){
            $params[$key] = $value;
        }
    }

    // // teste la bonne lecture des paramètres de $_GET
    // print_r($controller);
    // print_r($action);
    // foreach($params as $key => $value){
    //     print_r('<br />'.$key.' => '.$value);
    // }

    // route vers le controller et l\'action
    // vérifie que le controller requêté existe
    // sinon page d'erreur
    // idem pour l'action
    $controller .='Controller'; // la variable controller ne contenait qu'une partie du nom du fichier, on le complète
    $filename = ROOT_PATH.'/controller/'.$controller.'.php';
    //print_r('filename = '.$filename);
    if(file_exists($filename)){
        // le fichier du controller existe
        // inclut le fichier de class du controller
        require_once $filename;

        if(method_exists($controller, $action)){
            //print_r('Le controller et l\'action existe');
            // appelle la méthode correspondant à l\'action
            // si dans l\'url, en plus des paramètres controller et action, il y a d\'autres paramètres alors ils dovent être passés au contrôleur
            $controller::$action($params);
        } else {
            // la méthode correspondant à l\'action n\'existe pas
            print_r('L\'action n\'existe pas');
        }
    } else {
        // le fichier du controller n\'existe pas
        print_r('Le controller n\'existe pas');
    }

    /**
     * Indique si la requête ressemble à un client HTTP en ligne de commande plutôt qu'à un navigateur.
    */
    function ressembleAUnClientCli(): bool
    {
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

        if ($ua === '' || preg_match('#^(curl|wget|python-requests|httpie)/#i', $ua)) {
            return true;
        }

        // Les navigateurs Chromium, Firefox et Safari récents envoient Sec-Fetch-Mode
        if (!isset($_SERVER['HTTP_SEC_FETCH_MODE']) || !isset($_SERVER['HTTP_ACCEPT_LANGUAGE'])) {
            return true;
        }

        return false;
    }
?>


