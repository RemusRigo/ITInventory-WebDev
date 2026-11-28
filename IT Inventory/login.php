<?php
//-------------------------------------------------------------------------------------------------
//   IT Inventory
//      © 2025 Remus Rigo
//         v1.0.20260902
//-------------------------------------------------------------------------------------------------

// Load config file
$configPath = __DIR__ . '/json/config.json';
$config = json_decode(file_get_contents($configPath), true);
$User = $config['User'] ?? 'root';
$UserPsw = $config['UserPsw'] ?? '';

session_start();

// Reject forms that were not sent from our own pages
if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? ''))
{
   http_response_code(403);
   die('Invalid request. Reload the page and try again.');
}

$pdo = new PDO("mysql:host=localhost;dbname=itdb;charset=utf8", $User, $UserPsw);
$username = $_POST['username'];
$password = $_POST['password'];
$stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password']))
{
   session_regenerate_id(true);                         // new session ID, delete the old one
   $_SESSION['user_id'] = $user['id'];
   $_SESSION['username'] = $user['username'];
   $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // new form token for this login

   header("Location: index.php");
   exit;
}
else
{
   echo "Invalid username or password";
}

?>
