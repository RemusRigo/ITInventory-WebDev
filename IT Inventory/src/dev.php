<?php
//-------------------------------------------------------------------------------------------------
//   IT Inventory
//      © 2025 Remus Rigo
//         v1.0.20260807
//   Add/Update device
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


if ($_SERVER['REQUEST_METHOD'] === 'GET')
{
   $pdo = new PDO("mysql:host=localhost;dbname=itdb;charset=utf8", $User, $UserPsw);
   $newDevice = null;
   $device = [];                    // empty for a new device
   if (isset($_GET['addDevice']))
   {
      $newDevice = true;
   }
   if (isset($_GET['updateDevice']))
   {
      $newDevice = false;
   }

   if ($newDevice === false)
   {
      $id = $_GET['updateDevice'] ?? null;
      $stmt = $pdo->prepare("SELECT * FROM devices WHERE id = ?");
      $stmt->execute([$id]);
      $device = $stmt->fetch();
      if (!$device)
      {
         die("Device not found");
      }
   }

   $categories = $pdo->query("SELECT * FROM category ORDER BY name")->fetchAll();
   $statuses = $pdo->query("SELECT * FROM status ORDER BY name")->fetchAll();
   $ip_list = $pdo->query("SELECT * FROM ip")->fetchAll(); // SELECT * FROM ip ORDER BY IPv4
   $locations = $pdo->query("SELECT * FROM locations ORDER BY name")->fetchAll();
   
   if (isset($_GET['addDevice']))
   {
      echo "\n<form action='src/dev.php?mode=add' method='post'>";
   }
   else if (isset($_GET['updateDevice']))
   {
      echo "\n<form action='src/dev.php?mode=update' method='post'>";
   }
   echo "\n<input type='hidden' name='csrf_token' value='" . htmlspecialchars($_SESSION['csrf_token'] ?? '') . "'>";
   echo "\n<table class='new_device'>";
   if ($newDevice === false)
   {
      echo "\n<tr><td><label>ID</label></td><td><input type='text' name='id' value='". htmlspecialchars($device['id'])."' readonly></td></tr>";
   }
   echo "\n<tr><td><label>{$cfgLang['HostName']}</label></td><td><input type='text' name='hostname' value='". ($newDevice ? "" : htmlspecialchars($device['hostname']))."'></td></tr>";
   echo "\n<tr><td><label>{$cfgLang['Description']}</label></td><td><input type='text' name='description' value='". ($newDevice ? "" : htmlspecialchars($device['description']))."'></td></tr>";
   echo "\n<tr><td><label>{$cfgLang['Manufacturer']}</label></td><td><input type='text' name='manufacturer' value='". ($newDevice ? "" : htmlspecialchars($device['manufacturer']))."'></td></tr>";
   echo "\n<tr><td><label>{$cfgLang['Model']}</label></td><td><input type='text' name='model' value='". ($newDevice ? "" : htmlspecialchars($device['model']))."'></td></tr>";
   
   // Category
   echo "\n<tr><td><label>{$cfgLang['Category']}</label></td><td>";
   echo "\n<select name='category_id' id='category'>";
   echo "\n<option value=''>-- Select category --</option>";
   foreach ($categories as $cat)
   {
      $selected = $cat['id'] == ($device['category_id'] ?? null) ? 'selected' : '';
      echo "\n<option value='". htmlspecialchars($cat['id']) . "' $selected>". htmlspecialchars($cat['name'])."</option>";
   }
   echo "\n</select>";
   echo "</td></tr>";
   
   echo "\n<tr><td><label>{$cfgLang['Inventory']}</label></td><td><input type='text' name='inventory' value='". ($newDevice ? "" : htmlspecialchars($device['inventory']))."'></td></tr>";
   echo "\n<tr><td><label>{$cfgLang['SN']}</label></td><td><input type='text' name='sn' value='". ($newDevice ? "" : htmlspecialchars($device['sn']))."'></td></tr>";
   
   // IP Address 1
   echo "\n<tr><td><label>{$cfgLang['IP1']}</label></td><td>";
   echo "\n<select name='ip_id' id='ip'>";
   echo "\n<option value=''>-- Select IP --</option>";
   foreach ($ip_list as $ip)
   {
      $selected = $ip['ID'] == ($device['ip_id'] ?? null) ? 'selected' : '';
      echo "\n<option value='". htmlspecialchars($ip['ID']) . "' $selected>". htmlspecialchars($ip['IPv4'])."</option>";
   }
   echo "\n</select>"; 
   echo "</td></tr>";
   
   // IP is active
   echo "\n<tr><td><label>{$cfgLang['IPActive']}</label></td><td><input type='hidden' name='ip_isactive' value='0'>";
   if ($newDevice === true)
   {
      echo "\n<input type='checkbox' name='ip_isactive' value='1'>";
   }
   if ($newDevice === false)
   {
      echo "\n<input type='checkbox' name='ip_isactive' value='1'";
      if ($device['ip_isactive']) echo " checked";
      echo ">";
   }
   echo "</td></tr>";

   echo "\n<tr><td><label>{$cfgLang['Port']}</label></td><td><input type='text' name='port' value='". ($newDevice ? "" : htmlspecialchars($device['port']))."'></td></tr>";
   // IP Address 2
   echo "\n<tr><td><label>{$cfgLang['IP2']}</label></td><td><input type='text' name='ip2' value='". ($newDevice ? "" : htmlspecialchars($device['ip2']))."'></td></tr>";

   echo "\n<tr><td><label>{$cfgLang['MAC']}</label></td><td><input type='text' name='mac' value='". ($newDevice ? "" : htmlspecialchars($device['mac']))."'></td></tr>";
   echo "\n<tr><td><label>{$cfgLang['MAC2']}</label></td><td><input type='text' name='mac2' value='". ($newDevice ? "" : htmlspecialchars($device['mac2']))."'></td></tr>";
   echo "\n<tr><td><label>{$cfgLang['BT']}</label></td><td><input type='text' name='bt' value='". ($newDevice ? "" : htmlspecialchars($device['bt']))."'></td></tr>";
   echo "\n<tr><td><label>{$cfgLang['PhoneNumber']}</label></td><td><input type='text' name='phone_no' value='". ($newDevice ? "" : htmlspecialchars($device['phone_no']))."'></td></tr>";
   echo "\n<tr><td><label>{$cfgLang['IMEI1']}</label></td><td><input type='text' name='IMEI1' value='". ($newDevice ? "" : htmlspecialchars($device['IMEI1']))."'></td></tr>";
   echo "\n<tr><td><label>{$cfgLang['IMEI2']}</label></td><td><input type='text' name='IMEI2' value='". ($newDevice ? "" : htmlspecialchars($device['IMEI2']))."'></td></tr>";
   echo "\n<tr><td><label>{$cfgLang['PN']}</label></td><td><input type='text' name='pn' value='". ($newDevice ? "" : htmlspecialchars($device['pn']))."'></td></tr>";
   echo "\n<tr><td><label>{$cfgLang['FW']}</label></td><td><input type='text' name='fw' value='". ($newDevice ? "" : htmlspecialchars($device['fw']))."'></td></tr>";
   echo "\n<tr><td><label>{$cfgLang['Custodian']}</label></td><td><input type='text' name='custodian' value='". ($newDevice ? "" : htmlspecialchars($device['custodian']))."'></td></tr>";
   
   // Location 1
      echo "<tr><td><label>{$cfgLang['Location1']}</label></td><td>";
   echo "\n<select name='location1' id='location1'>";
   echo "\n<option value=''>-- Select location1 --</option>";
   foreach ($locations as $location)
   {
      $selected = $location['id'] == ($device['location1'] ?? null) ? 'selected' : '';
      echo "\n<option value='". htmlspecialchars($location['id']) . "' $selected>". htmlspecialchars($location['name'])."</option>";
   }
   echo "\n</select>";
   echo "</td></tr>";
   
   
   echo "\n<tr><td><label>{$cfgLang['Location2']}</label></td><td><input type='text' name='location2' value='". ($newDevice ? "" : htmlspecialchars($device['location2']))."'></td></tr>";

   // Status
   echo "\n<tr><td><label>{$cfgLang['Status']}</label></td><td>";
   echo "\n<select name='status_id' id='status'>";
   echo "\n<option value=''>-- Select status --</option>";
   foreach ($statuses as $status)
   {
      $selected = $status['id'] == ($device['status_id'] ?? null) ? 'selected' : '';
      echo "\n<option value='". htmlspecialchars($status['id']) . "' $selected>". htmlspecialchars($status['name'])."</option>";
   }
   echo "\n</select>";
   echo "</td></tr>";
   echo "\n<tr><td><label>{$cfgLang['Purchased']}</label></td><td><input type='date' name='purchased' value='". ($newDevice ? "" : htmlspecialchars($device['purchased']))."'></td></tr>";
   echo "\n<tr><td><label>{$cfgLang['Disposed']}</label></td><td><input type='date' name='disposed' value='". ($newDevice ? "" : htmlspecialchars($device['disposed']))."'></td></tr>";
// echo "\n<tr><td><label>{$cfgLang['Notes']}</label></td><td><textarea name='notes' rows='4' value='". ($newDevice ? "" : htmlspecialchars($device['notes']))."'></textarea></td></tr>";
   echo "\n<tr><td><label>{$cfgLang['Notes']}</label></td><td><textarea name='notes' rows='4'>". ($newDevice ? "" : htmlspecialchars($device['notes']))."</textarea></td></tr>";
   echo "</table>";

   if (isset($_GET['addDevice']))
   {
      echo "<p><button type='submit'>Add Device</button>";
   }
   else if (isset($_GET['updateDevice']))
   {
      echo "<p><button type='submit'>Update Device</button>";
   }

   echo "</form>";
}

//-------------------------------------------------------------------------------------------------
function AddDevice($User, $UserPsw)
{
   $conn = new mysqli("localhost", $User, $UserPsw, "itdb");

   if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
   }

   // Insert NULL is value is empty
   function EmptyToNull($val)
   {
      return ($val === '' ? null : $val);
   }

   // Read form data
   $hostname     = EmptyToNull($_POST['hostname']);
   $description  = EmptyToNull($_POST['description']);
   $manufacturer = EmptyToNull($_POST['manufacturer']);
   $model        = EmptyToNull($_POST['model']);
   $category     = EmptyToNull($_POST['category_id']);
   $inventory    = EmptyToNull($_POST['inventory']);
   $sn           = EmptyToNull($_POST['sn']);
   $ip           = EmptyToNull($_POST['ip_id']);
   $ip_isactive  = $_POST['ip_isactive'];
   $port         = EmptyToNull($_POST['port']);
   $ip2          = EmptyToNull($_POST['ip2']);
   $mac          = EmptyToNull($_POST['mac']);
   $mac2         = EmptyToNull($_POST['mac2']);
   $bt           = EmptyToNull($_POST['bt']);
   $phone_no     = EmptyToNull($_POST['phone_no']);
   $IMEI1        = EmptyToNull($_POST['IMEI1']);
   $IMEI2        = EmptyToNull($_POST['IMEI2']);
   $pn           = EmptyToNull($_POST['pn']);
   $fw           = EmptyToNull($_POST['fw']);
   $custodian    = EmptyToNull($_POST['custodian']);
   $location1    = EmptyToNull($_POST['location1']);
   $location2    = EmptyToNull($_POST['location2']);
   $purchased    = EmptyToNull($_POST['purchased']);
   $status       = EmptyToNull($_POST['status_id']);
   $disposed     = EmptyToNull($_POST['disposed']);
   $notes        = $_POST['notes'];

   // SQL statement
   $stmt = $conn->prepare("INSERT INTO devices (
      hostname, description,
      manufacturer, model, category_id, inventory, sn,
      ip_id, ip_isactive, port, ip2, mac, mac2, bt, phone_no, IMEI1, IMEI2, pn, fw,
      custodian, location1, location2,
      status_id, purchased, disposed,
      notes)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
   ");

   $stmt->bind_param("ssssssssssssssssssssssssss",
      $hostname,
      $description,
      $manufacturer, $model, $category, $inventory, $sn,
      $ip, $ip_isactive, $port, $ip2, $mac, $mac2, $bt, $phone_no, $IMEI1, $IMEI2, $pn, $fw,
      $custodian, $location1, $location2,
      $status, $purchased, $disposed,
      $notes);

   if ($stmt->execute())
   {
      echo "Device added successfully.";
   }
   else
   {
      echo "Error: " . $stmt->error;
   }

   $stmt = null;
   $conn->close();
   
   echo "<script>
   history.go(-2);
   window.addEventListener('pageshow', function() {
      location.reload(true);
   });
   </script>";

}

//-------------------------------------------------------------------------------------------------
function UpdateDevice($User, $UserPsw)
{
   $pdo = new PDO("mysql:host=localhost;dbname=itdb;charset=utf8", $User, $UserPsw);

   // Insert NULL is value is empty
   function EmptyToNull($val)
   {
      return ($val === '' ? null : $val);
   }

   // Read form data
   $id           = EmptyToNull($_POST['id']);
   $hostname     = EmptyToNull($_POST['hostname']);
   $description  = EmptyToNull($_POST['description']);
   $manufacturer = EmptyToNull($_POST['manufacturer']);
   $model        = EmptyToNull($_POST['model']);
   $category_id  = EmptyToNull($_POST['category_id']);
   $inventory    = EmptyToNull($_POST['inventory']);
   $sn           = EmptyToNull($_POST['sn']);
   $ip_id        = EmptyToNull($_POST['ip_id']);
   $port         = EmptyToNull($_POST['port']);
   $ip_isactive  = $_POST['ip_isactive'];
   $ip2          = EmptyToNull($_POST['ip2']);
   $phone_no     = EmptyToNull($_POST['phone_no']);
   $IMEI1        = EmptyToNull($_POST['IMEI1']);
   $IMEI2        = EmptyToNull($_POST['IMEI2']);
   $mac          = EmptyToNull($_POST['mac']);
   $mac2         = EmptyToNull($_POST['mac2']);
   $bt           = EmptyToNull($_POST['bt']);
   $pn           = EmptyToNull($_POST['pn']);
   $fw           = EmptyToNull($_POST['fw']);
   $custodian    = EmptyToNull($_POST['custodian']);
   $location1    = EmptyToNull($_POST['location1']);
   $location2    = EmptyToNull($_POST['location2']);
   $status_id    = EmptyToNull($_POST['status_id']);
   $purchased    = EmptyToNull($_POST['purchased']);
   $disposed     = EmptyToNull($_POST['disposed']);
   $notes        = $_POST['notes'];

   $sql = "UPDATE devices SET
      hostname = ?, description = ?,
      manufacturer = ?, model = ?, category_id = ?, inventory = ?, sn = ?,
      ip_id = ?, ip_isactive = ?, port = ?, ip2 = ?, phone_no = ?, IMEI1 = ?, IMEI2 = ?, mac = ?, mac2 = ?, bt = ?, pn = ?, fw = ?,
      custodian = ?, location1 = ?, location2 = ?, status_id = ?,
      purchased = ?, disposed = ?, notes = ?
      WHERE id = ?";

   $stmt = $pdo->prepare($sql);
   
   $stmt->execute([$hostname, $description, $manufacturer, $model, $category_id, $inventory, $sn, $ip_id, $ip_isactive, $port, $ip2, $phone_no, $IMEI1, $IMEI2, $mac, $mac2, $bt, $pn, $fw,
      $custodian, $location1, $location2, $status_id, $purchased, $disposed, $notes, $id]);

   $stmt = null;

   echo "<script>
   history.go(-2);
   window.addEventListener('pageshow', function() {
      location.reload(true);
   });
   </script>";

}

//-------------------------------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
   // Reject forms that were not sent from our own pages
   if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? ''))
   {
      http_response_code(403);
      die('Invalid request. Reload the page and try again.');
   }

   // Load config file
   $configPath = __DIR__ . '/../json/config.json';
   $config = json_decode(file_get_contents($configPath), true);
   $User = $config['User'] ?? 'root';
   $UserPsw = $config['UserPsw'] ?? '';

   if (isset($_GET['mode']))
   {
      if ($_GET['mode'] === 'add')
      {
         AddDevice($User, $UserPsw);
      }

      if ($_GET['mode'] === 'update')
      {
         UpdateDevice($User, $UserPsw);
      }
   }
}

?>