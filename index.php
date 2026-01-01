<?php 

declare(strict_types=1);

use Core\Route;
use Exceptions\AppException;
use Exceptions\ConfigurationException;

$config = require_once 'config/configuration.php';

require_once('vendor/autoload.php');
//require_once('src/Utils/debug.php');

try {
  (new Route($config))->dispatch();
}
  catch (ConfigurationException $e) {
    echo $e->getMessage();
  } catch (AppException $e) {
    echo $e->getMessage();
  } catch (Throwable $e) {
    echo 'An error occurred in the operation of the application.';
}