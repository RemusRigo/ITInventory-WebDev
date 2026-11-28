<?php
//-------------------------------------------------------------------------------------------------
//   IT Inventory: header.php: main page header
//      © 2025 Remus Rigo
//         v1.1.20261005
//-------------------------------------------------------------------------------------------------

$configPath = __DIR__ . '/../json/config.json';

echo "<!DOCTYPE html>";
echo "<html lang='en'>";
echo "\n<head>";
echo "\n<title name=''>IT Inventory</title>";
echo "\n<meta charset='UTF-8'>";

if (empty($_SESSION['user_id']))
{
   echo "\n<link rel='stylesheet' href='css/Login.css'>";
   echo "\n<link rel='stylesheet' href='css/Markdown.css'>";
}

echo "\n<link rel='stylesheet' href='css/Main.css'>";
echo "\n<link rel='stylesheet' href='css/Menu.css'>";

if (isset($_GET['cat']))
{
//   echo "\n<script src='js/HideEmptyColumns.js'></script>";
}

if (isset($_GET['list']))
{
   //
}

echo "\n<link rel='stylesheet' href='css/ItemsTable.css'>";
echo "\n<link rel='stylesheet' href='css/EditDevice.css'>";

echo "\n</head>\n<body>";

// Load config file
$configPath = __DIR__ . '/../json/config.json';
$config = json_decode(file_get_contents($configPath), true);

// get settings (if missing load defaults)
$langCode = $_SESSION['language'] ?? $config['language'] ?? 'en';
if (!in_array($langCode, ['en', 'ro'], true))
{
   $langCode = 'en';
}
$User = $config['User'] ?? 'root';
$UserPsw = $config['UserPsw'] ?? '';

// Get language data
$langFile = "json/lng/{$langCode}.json";
if (file_exists($langFile))
{
   $cfgLang = json_decode(file_get_contents($langFile), true);
}
else
{
   $cfgLang = []; // fallback if file missing
}

?>