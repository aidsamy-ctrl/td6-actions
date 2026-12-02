<?php

/**
 * Script de test de la classe MesDates
 *
 * PHP version 8
 *
 * @category Test
 * @package  UPJV
 * @author   Etudiant <etudiant@etud.u-picardie.fr>
 * @license  https://opensource.org/licenses/MIT MIT License
 * @link     https://www.u-picardie.fr
 */

require_once "../src/MesDates.php";

$objDate = new \UPJV\MesDates();
echo $objDate->demain();
