<?php
    
    echo "Memory usage berfore: " . memory_get_usage() . " bytes/n";
    echo '<pre>';
    session_start();
    require_once '../includes/db_connection.php';    
?>
    <div>$_SESSION</div>
<?php
    print_r($_SESSION);
    print_r($_POST);
    print_r($_GET);
    print_R($_FILES);
    echo '<pre>';

    echo "Memory usage after: " . memory_get_usage() . " bytes/n";

?>