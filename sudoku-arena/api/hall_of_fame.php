<?php
/**
 * Punto de entrada unificado para Sudoku Arena.
 * Delega siempre en la API canónica central (/api/hall_of_fame.php) para garantizar
 * una única fuente de verdad (api/data/hall_of_fame.json) sin desincronizaciones.
 */
require_once dirname(__DIR__, 2) . '/api/hall_of_fame.php';
