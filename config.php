<?php

// Configure WEATHERAPI_KEY no ambiente do servidor.
// Nunca armazene chaves reais diretamente no repositório.
define('API_KEY', getenv('WEATHERAPI_KEY') ?: '');

?>
