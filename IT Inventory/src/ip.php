<?php
//-------------------------------------------------------------------------------------------------
// IT Inventory: ip.php: add IP range form
//    © 2025 Remus Rigo
//       v1.0.20261128
//-------------------------------------------------------------------------------------------------

// Allow access only to the logged-in admin
if (session_status() === PHP_SESSION_NONE)
{
   session_start();
}

if (($_SESSION['username'] ?? '') !== 'admin')
{
   http_response_code(403);
   die('Access denied');
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') // Send form data ---------------------------------------
{
   echo "<form action='src/ip.php' method='post'>
      <input type='hidden' name='csrf_token' value='" . htmlspecialchars($_SESSION['csrf_token'] ?? '') . "'>
      <table class='new_ip'>
         <tr>
            <td><input type='text' name='octet1' placeholder='192' required> -</td>
            <td><input type='text' name='octet2' placeholder='168' required> -</td>
            <td><input type='text' name='octet3' placeholder='0' required> -</td>
            <td><input type='text' name='octet4from' placeholder='1' required> :</td>
            <td><input type='text' name='octet4to' placeholder='255' required></td>
         </tr>
      </table>
      <p><button type='submit'>Insert IP Range</button>
      </form>";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') // Receive form data -----------------------------------
{
   // Reject forms that were not sent from our own pages
   if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? ''))
   {
      http_response_code(403);
      die('Invalid request. Reload the page and try again.');
   }

   // Read form data
   $octet1 = $_POST['octet1'];
   $octet2 = $_POST['octet2'];
   $octet3 = $_POST['octet3'];
   $octet4from = $_POST['octet4from'];
   $octet4to = $_POST['octet4to'];

   $pdo = new PDO("mysql:host=localhost;dbname=itdb", $User, $UserPsw);
   $stmt = $pdo->prepare("INSERT INTO ip (IPv4) VALUES (:ip)");

   for ($i = $octet4from; $i <= $octet4to; $i++)
   {
      $ip = "$octet1.$octet2.$octet3.$i";
      $stmt->execute(['ip' => $ip]);
   }

   echo "<script>history.back();</script>";
}

?>