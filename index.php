<?php

  $dossierpublic = "public";
  

  include_once "include/header.php";
  include_once "include/navbar.php";
  include_once "include/sidebar.php";
  
  
  require_once "traitement/requette.php";


  $page = isset($_GET['page']) ? $_GET['page'] : "accuielle";
  
  
  if (file_exists("pages/$page.php")) {
      include_once "pages/$page.php";
  } else {
      include_once "pages/error404.php";
  }


  include_once "include/footer.php";
?>