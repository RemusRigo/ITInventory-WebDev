<?php
//-------------------------------------------------------------------------------------------------
//   IT Inventory: list locations / devices / IP's
//      © 2026 Remus Rigo
//         v1.1.20261128
//-------------------------------------------------------------------------------------------------

// starting time for sql query
$start = microtime(true);

$conn = new mysqli("localhost", $User, $UserPsw, "itdb");
if ($conn->connect_error)
{
   die("Database connection failed: " . $conn->connect_error);
}

$list=htmlspecialchars($_GET['list']);

// accept only known lists
if ($list !== "location" && $list !== "ip")
{
   echo "\n<p>Unknown list.";
   return;                           // stop list.php, index.php continues with the footer
}

//-------------------------------------------------------------------------------------------------
// Query locations

if ($list == "location")
{ 
   if (!isset($_GET['id']))   // all locations ----------------------------------------------------
   {
      // Show all locations
      $sql = "SELECT id, name
         FROM locations
         ORDER BY name";

      $stmt = $conn->prepare($sql);
      $stmt->execute();
      $result = $stmt->get_result();
   }

   if (isset($_GET['id']))   // all devices on location -------------------------------------------
   {
      $sql = "SELECT d.id, d.hostname, d.description, c.name AS category_name, l.name AS location_name, ip.IPv4, d.ip2, d.port
        FROM devices d
        LEFT JOIN category c ON d.category_id = c.id
        LEFT JOIN locations l ON l.id = d.location1
        LEFT JOIN ip ip ON ip.id = d.ip_id
        WHERE d.location1 = ?
        ORDER BY d.id";

      $id=$_GET['id'];
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("i", $id);
      $stmt->execute();
      $result = $stmt->get_result();
   }
}

//-------------------------------------------------------------------------------------------------
// Query IP's
if ($list == "ip")
{
   $sql = "SELECT d.id, d.hostname, d.description, i.IPv4
      FROM devices d
      JOIN ip i ON i.ID = d.ip_id
      ORDER BY i.IPv4, d.hostname";

   $stmt = $conn->prepare($sql);
   $stmt->execute();
   $result = $stmt->get_result();
}

//-------------------------------------------------------------------------------------------------

// ending time for sql query
$end = microtime(true);

if ($result->num_rows > 0)
{
   // Display locations ---------------------------------------------------------------------------
   if ($list == "location") 
   {

      // Display only locations -------------------------------------------------------------------
      if (!isset($_GET['id']))
      {
         // Header row
         echo "\n<table name='ItemsTable' id='ItemsTable' class='ItemsTable'>";
         echo "<thead>";
         echo "\n<tr>";
         echo "<th>ID</th>";
         echo "<th>{$cfgLang['Location1']}</th>";
         echo "</tr>";

         // Filter row
         echo "\n<tr class='FilterRow'>";
         echo "<th><input type='text' placeholder='ID'></th>";
         echo "<th><input type='text' placeholder='" . htmlspecialchars($cfgLang['Location1'], ENT_QUOTES) . "'></th>";
         echo "</tr>";

         echo "</thead><tbody>";

         while ($row = $result->fetch_assoc())
         {
            echo "<tr><td>" . htmlspecialchars($row['id']) . "</td>";
            echo "<td><a href='index.php?list=location&id=" . htmlspecialchars($row['id']) . "'>" . htmlspecialchars($row['name']) . "</a></td></tr>";
         }

      }
      // Display all devices on location ----------------------------------------------------------
      if (isset($_GET['id']))
      {
         $result->data_seek(0);

         // Header row
         echo "\n<table name='ItemsTable' id='ItemsTable' class='ItemsTable'>";
         echo "<thead>";
         echo "\n<tr>";
         echo "<th>ID</th>";
         echo "<th>{$cfgLang['HostName']}</th>";
         echo "<th>{$cfgLang['Description']}</th>";
         echo "<th>{$cfgLang['Category']}</th>";
         echo "<th>{$cfgLang['IP1']}</th>";
         echo "<th>{$cfgLang['IP2']}</th>";
         echo "<th>{$cfgLang['Port']}</th>";
         echo "</tr>";

         // Filter row
         echo "\n<tr class='FilterRow'>";
         echo "<th><input type='text' placeholder='ID'></th>";
         echo "<th><input type='text' placeholder='HostName'></th>";
         echo "<th><input type='text' placeholder='Description'></th>";
         echo "<th><input type='text' placeholder='Category'></th>";
         echo "<th><input type='text' placeholder='IP1'></th>";
         echo "<th><input type='text' placeholder='IP2'></th>";
         echo "<th><input type='text' placeholder='Port'></th>";
         echo "</tr>";

         echo "</thead><tbody>";

         while ($row = $result->fetch_assoc())
         {
            echo "<tr>";
            if( htmlspecialchars($_SESSION['username'])=="admin" )
            {
               echo "<td><a href='index.php?updateDevice=" .htmlspecialchars($row['id']) . "' class='nolink'>" . htmlspecialchars($row['id']) . "</a></td>";
            }
            else
            {
               echo "<td>" . htmlspecialchars($row['id']) . "</td>";
            }
            echo "<td>". htmlspecialchars($row['hostname']) ."</td>
               <td>". htmlspecialchars($row['description']) ."</td>
               <td>". htmlspecialchars($row['category_name']) ."</td>
               <td>". htmlspecialchars($row['IPv4']) ."</td>
               <td>". htmlspecialchars($row['ip2']) ."</td>
               <td>". htmlspecialchars($row['port']) ."</td>
               </tr>";
         }
      }

      echo "</tbody></table>";
   }


   if ($list == "ip")
   {   
      // Header row
      echo "\n<table name='ItemsTable' id='ItemsTable' class='ItemsTable'>";
      echo "<thead>";
      echo "\n<tr>";
      echo "<th>ID</th>";
      echo "<th>{$cfgLang['HostName']}</th>";
      echo "<th>{$cfgLang['Description']}</th>";
      echo "<th>{$cfgLang['IP1']}</th>";
      echo "</tr>";

      // Filter row
      echo "\n<tr class='FilterRow'>";
      echo "<th><input type='text' placeholder='ID'></th>";
      echo "<th><input type='text' placeholder='HostName'></th>";
      echo "<th><input type='text' placeholder='Description'></th>";
      echo "<th><input type='text' placeholder='IP'></th>";
      echo "</tr>";

      echo "</thead><tbody>";

      while ($row = $result->fetch_assoc())
      {
         echo "<tr>";
         if( htmlspecialchars($_SESSION['username'])=="admin" )
         {
            echo "<td><a href='index.php?updateDevice=" .htmlspecialchars($row['id']) . "' class='nolink'>" . htmlspecialchars($row['id']) . "</a></td>";
         }
         else
         {
            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
         }
         echo "<td>". htmlspecialchars($row['hostname']) ."</td>
            <td>". htmlspecialchars($row['description']) ."</td>
            <td>". htmlspecialchars($row['IPv4']) ."</td>
            </tr>";
      }
      echo "</tbody></table>";

   }

   // Hide empty columns
   echo "<script>HideTableEmptyColumns('ItemsTable');</script>";

   // Filter by header row
   echo "<script src='js/FilterTable.js'></script>";

   // Total rows and fetch time
   $totalRows = $result->num_rows;
   echo "<p style='font-size:smaller;'>".$totalRows . " record" . ($totalRows == 1 ? "" : "s") . " found in ". ($end - $start) ." seconds";
}
else
{
   if ($list == "location" && !isset($_GET['id']))
   {
      echo "\n<p>No locations found.";
   }
   elseif ($list == "location")
   {
      echo "\n<p>No devices found on this location.";
   }
   else
   {
      echo "\n<p>No IP addresses assigned to devices.";
   }
}
