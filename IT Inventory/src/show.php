<?php
//-------------------------------------------------------------------------------------------------
// IT Inventory: show.php: show devices
//    © 2025 Remus Rigo
//       v1.0.20261128
//-------------------------------------------------------------------------------------------------

// starting time for sql query
$start = microtime(true);

$showCat = $_GET['cat'] ?? '';
$catId = null;                       // null = all devices

if ($showCat !== 'all')
{
   if (!ctype_digit($showCat))       // only whole positive numbers
   {
      echo "\n<p>Invalid category.";
      return;                        // stop show.php, index.php continues with the footer
   }
   $catId = (int)$showCat;
}

if ($showCat == "all")
{
   $sql = "SELECT
         devices.id, devices.hostname,
         devices.description, devices.manufacturer, devices.model, category.name AS category_name,
         devices.inventory, devices.sn,
         ip.IPv4 as ip_id, devices.ip_isactive, devices.port, devices.ip2,
         devices.mac, devices.mac2, devices.bt, devices.phone_no, devices.IMEI1, devices.IMEI2, devices.pn, devices.fw,
         devices.custodian,
         locations.name as location1, devices.location2,
         status.name AS status_name, devices.purchased, devices.disposed,
         devices.notes
      FROM devices
      LEFT JOIN category ON devices.category_id = category.id
      LEFT JOIN ip AS ip ON devices.ip_id = ip.ID
      LEFT JOIN locations AS locations ON devices.location1 = locations.ID
      LEFT JOIN status ON devices.status_id = status.id
      ORDER BY devices.hostname ASC";
}
else
{
   // check if value is number and if it is in category range
   if ($catId !== null)
   {
      $sql = "SELECT
            devices.id, devices.hostname,
            devices.description, devices.manufacturer, devices.model, category.name AS category_name,
            devices.inventory, devices.sn,
            ip.IPv4 as ip_id, devices.ip_isactive, devices.port, devices.ip2,
            devices.mac, devices.mac2, devices.bt, devices.phone_no, devices.IMEI1, devices.IMEI2, devices.pn, devices.fw,
            devices.custodian,
            locations.name as location1, devices.location2,
            status.name AS status_name, devices.purchased, devices.disposed,
            devices.notes
         FROM devices
         LEFT JOIN category ON devices.category_id = category.id
         LEFT JOIN ip AS ip ON devices.ip_id = ip.ID
         LEFT JOIN locations AS locations ON devices.location1 = locations.ID
         LEFT JOIN status ON devices.status_id = status.id
         WHERE devices.category_id = ?
         ORDER BY devices.hostname";

      $sqlCategory = "SELECT devices.id, category.name AS category_name
         FROM devices
         LEFT JOIN category ON devices.category_id = category.id
         WHERE devices.category_id = ?
         LIMIT 1";
   }
}

// Run a query; bind the category ID if one is selected
function RunCategoryQuery($conn, $sql, $catId)
{
   if ($catId === null)
   {
      return $conn->query($sql);
   }
   $stmt = $conn->prepare($sql);
   $stmt->bind_param("i", $catId);
   $stmt->execute();
   return $stmt->get_result();
}

$conn = new mysqli("localhost", $User, $UserPsw, "itdb");
if ($conn->connect_error)
{
   die("Database connection failed: " . $conn->connect_error);
}

$result = RunCategoryQuery($conn, $sql, $catId);

// ending time for sql query
$end = microtime(true);

if ($result->num_rows > 0)
{
   if ($showCat == "all")
   {
      echo "<script>document.querySelector(\"div[name='header_title']\").innerHTML = \"IT Inventory: All devices\";</script>";
   }
   else
   {
      $resultCategory = RunCategoryQuery($conn, $sqlCategory, $catId);
      $header_row = $resultCategory->fetch_assoc();

      //echo "<script>document.querySelector(\"div[name='header_title']\").innerHTML = \"IT Inventory: ".$header_row['category_name']."\";</script>";
      $title = json_encode("IT Inventory: " . ($header_row['category_name'] ?? ''), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
      echo "<script>document.querySelector(\"div[name='header_title']\").textContent = $title;</script>";
   }

   // Header row
   echo "\n<table name='ItemsTable' id='ItemsTable' class='ItemsTable'>";
   echo "<thead>";

   echo "\n<tr>";
   echo "<th>ID</th>";
   echo "<th>{$cfgLang['HostName']}</th>";
   echo "<th>{$cfgLang['Description']}</th>";
   echo "<th>{$cfgLang['Manufacturer']}</th>";
   echo "<th>{$cfgLang['Model']}</th>";
   echo "<th>{$cfgLang['Category']}</th>";
   echo "<th>{$cfgLang['Inventory']}</th>";
   echo "<th>{$cfgLang['SN']}</th>";
   echo "<th>{$cfgLang['IP1']}</th>";
   echo "<th>{$cfgLang['Port']}</th>";
   echo "<th>{$cfgLang['IP2']}</th>";
   echo "<th>{$cfgLang['MAC']}</th>";
   echo "<th>{$cfgLang['MAC2']}</th>";
   echo "<th>{$cfgLang['BT']}</th>";
   echo "<th>{$cfgLang['PhoneNumber']}</th>";
   echo "<th>{$cfgLang['IMEI1']}</th>";
   echo "<th>{$cfgLang['IMEI2']}</th>";
   echo "<th>{$cfgLang['PN']}</th>";
   echo "<th>{$cfgLang['FW']}</th>";
   echo "<th>{$cfgLang['Custodian']}</th>";
   echo "<th>{$cfgLang['Location1']}</th>";
   echo "<th>{$cfgLang['Location2']}</th>";
   echo "<th>{$cfgLang['Status']}</th>";
   echo "<th>{$cfgLang['Purchased']}</th>";
   echo "<th>{$cfgLang['Disposed']}</th>";
   echo "<th>{$cfgLang['Notes']}</th>";
   echo "</tr>";

   // Filter row
   echo "\n<tr class='FilterRow'>";
   echo "<th><input type='text' placeholder='ID'></th>";
   echo "<th><input type='text' placeholder='HostName'></th>";
   echo "<th><input type='text' placeholder='Description'></th>";
   echo "<th><input type='text' placeholder='Manufacturer'></th>";
   echo "<th><input type='text' placeholder='Model'></th>";
   echo "<th><input type='text' placeholder='Category'></th>";
   echo "<th><input type='text' placeholder='Inventory'></th>";
   echo "<th><input type='text' placeholder='SN'></th>";
   echo "<th><input type='text' placeholder='IP'></th>";
   echo "<th><input type='text' placeholder='Port'></th>";
   echo "<th><input type='text' placeholder='IP'></th>";
   echo "<th><input type='text' placeholder='MAC'></th>";
   echo "<th><input type='text' placeholder='MAC2'></th>";
   echo "<th><input type='text' placeholder='BT'></th>";
   echo "<th><input type='text' placeholder='PhoneNumber'></th>";
   echo "<th><input type='text' placeholder='IMEI'></th>";
   echo "<th><input type='text' placeholder='IMEI'></th>";
   echo "<th><input type='text' placeholder='PN'></th>";
   echo "<th><input type='text' placeholder='FW'></th>";
   echo "<th><input type='text' placeholder='Custodian'></th>";
   echo "<th><input type='text' placeholder='Location'></th>";
   echo "<th><input type='text' placeholder='Location'></th>";
   echo "<th><input type='text' placeholder='Status'></th>";
   echo "<th><input type='text' placeholder='Purchased'></th>";
   echo "<th><input type='text' placeholder='Disposed'></th>";
   echo "<th><input type='text' placeholder='Notes'></th>";
   echo "</tr>";

   echo "</thead><tbody>";

   while ($row = $result->fetch_assoc())
   {
      // Color entire row based on status
      
      switch ($row['status_name']) {
         case "Disposed":
            echo "\n<tr style='background-color: #d3d3d3;'>";
            break;

         case "Inactive":
            echo "\n<tr style='background-color: #FFFFE0;'>";
            break;

         case "Maintenance":
            echo "\n<tr style='background-color: #FAE5FF;'>";
            break;

         case "Warehouse":
            echo "\n<tr style='background-color: #E5FFE8;'>";
            break;

         default:
            echo "\n<tr>";
      }

      if( $loggedUser=="admin" )
      {
         echo "<td><a href='index.php?updateDevice=" .htmlspecialchars($row['id']) . "' class='nolink'>" . htmlspecialchars($row['id']) . "</a></td>";
      }
      else
      {
         echo "<td>" . htmlspecialchars($row['id']) . "</td>";
      }    

      echo "<td>" . htmlspecialchars($row['hostname']) . "</td>";
      echo "<td>" . htmlspecialchars($row['description']) . "</td>";
      echo "<td>" . htmlspecialchars($row['manufacturer']) . "</td>";
      echo "<td>" . htmlspecialchars($row['model']) . "</td>";
      echo "<td>" . htmlspecialchars($row['category_name']) . "</td>";
      echo "<td>" . htmlspecialchars($row['inventory']) . "</td>";    
      echo "<td>" . htmlspecialchars($row['sn']) . "</td>";
      //echo "<td><a href='https://".$row['ip_id']."' class='nolink'>" . htmlspecialchars($row['ip_id']) . ($row['ip_isactive'] ? " <b style='color: green;'>&checkmark;</b>" : "") . "</a></td>";
      $ipText = htmlspecialchars($row['ip_id'] ?? '');
      if ($ipText !== '')
      {
         $ipActive = $row['ip_isactive'] ? " <b style='color: green;'>&checkmark;</b>" : "";
         echo "<td><a href='https://$ipText' class='nolink'>$ipText $ipActive</a></td>";
      }
      else
      {
         echo "<td></td>";
      }
      echo "<td>" . htmlspecialchars($row['port']) . "</td>";
      echo "<td>" . htmlspecialchars($row['ip2']) . "</td>";
      echo "<td>" . htmlspecialchars($row['mac']) . "</td>";
      echo "<td>" . htmlspecialchars($row['mac2']) . "</td>";
      echo "<td>" . htmlspecialchars($row['bt']) . "</td>";
      echo "<td>" . htmlspecialchars($row['phone_no']) . "</td>";
      echo "<td>" . htmlspecialchars($row['IMEI1']) . "</td>";
      echo "<td>" . htmlspecialchars($row['IMEI2']) . "</td>";
      echo "<td>" . htmlspecialchars($row['pn']) . "</td>";
      echo "<td>" . htmlspecialchars($row['fw']) . "</td>";
      echo "<td>" . htmlspecialchars($row['custodian']) . "</td>";
      echo "<td>" . htmlspecialchars($row['location1']) . "</td>";
      echo "<td>" . htmlspecialchars($row['location2']) . "</td>";
      echo "<td>" . htmlspecialchars($row['status_name']) . "</td>";
      echo "<td>" . ($row['purchased'] === null ? '' : htmlspecialchars($row['purchased'])) . "</td>";
      echo "<td>" . ($row['disposed'] === null ? '' : htmlspecialchars($row['disposed'])) . "</td>";
      echo "<td style=\"white-space: pre-line;\">" . htmlspecialchars($row['notes']) . "</td>"; // show notes as entered, with paragraphs
      echo "</tr>";
   }
   echo "</tbody></table>";

   // Hide empty columns
   echo "\n<script src='js/HideEmptyColumns.js'></script>";
   echo "<script>HideTableEmptyColumns('ItemsTable');</script>";

   // Filter by header row
   echo "<script src='js/FilterTable.js'></script>";

   // Sort by header row
   echo "<script src='js/SortTable.js'></script>";


   // Total rows and fetch time
   $totalRows = $result->num_rows;
   echo "<p style='font-size:smaller;'>".$totalRows . " record" . ($totalRows == 1 ? "" : "s") . " found in ". ($end - $start) ." seconds";
}
else
{
   echo "\n<p>No devices found.";
}
