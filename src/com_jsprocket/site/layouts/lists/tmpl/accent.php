<?php
/**
 * @package     JSprocket
 * @copyright   (C) 2026 Ewando LLC
 * @license     GNU General Public License version 2 or later
 */
\defined('_JEXEC') or die;
// Keep Bootstrap behaviour and markup identical across the visual designs.
require ($displayData['layoutPath'] ?? dirname(__DIR__)) . '/tmpl/accordion.php';
