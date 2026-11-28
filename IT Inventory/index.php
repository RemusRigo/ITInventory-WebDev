<?php
//-------------------------------------------------------------------------------------------------
//   IT Inventory
//      © 2025 Remus Rigo
//         v1.1.20260303
//   main page 
//-------------------------------------------------------------------------------------------------

session_start();

// Token for forms (protects against requests sent from other websites)
if (empty($_SESSION['csrf_token']))
{
   $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Language switch: works on every page, logged in or not ----------------------------------------
if (isset($_GET['lang']))
{
   // Save language for the current user only (accept known languages only)
   if (in_array($_GET['lang'], ['en', 'ro'], true))
   {
      $_SESSION['language'] = $_GET['lang'];
   }

   // Reload the same page without the lang parameter
   $params = $_GET;
   unset($params['lang']);
   header('Location: index.php' . ($params ? '?' . http_build_query($params) : ''));
   exit;
}

// check if user is logged
if (isset($_SESSION['user_id']))
{
   $loggedUser=htmlspecialchars($_SESSION['username']);
}

//-------------------------------------------------------------------------------------------------
// HTML header
include 'src/header.php';

//-------------------------------------------------------------------------------------------------
// header section & menu

echo "<div class='header'>";
   // is user is logged, build menu
   if (!empty($_SESSION['user_id']))
   {
      echo "<div class='menu'>";
      include 'src/menu.php';
      echo "</div><div name='header_title'>IT Inventory</div><div>Welcome $loggedUser <a href='logout.php' style='font-size:8px;'>Logout</a></div>";
   }
   else
   {
      echo "<div></div><div>IT Inventory</div><div></div>";
   }
echo "</div>";

//-------------------------------------------------------------------------------------------------
// content area
echo "<div class='content'>";

// Receive form data ------------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
   echo "POST";
}

// Receive form data ------------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'GET')
{
   // user is not logged in -----------------------------------------------------------------------
   if (empty($_SESSION['user_id']))
   {
      echo "
      <div class='div-login'>   
        <form action='login.php' method='POST'>
        <input type='hidden' name='csrf_token' value='{$_SESSION['csrf_token']}'>
          <table align='center' border='0'>
            <tr>
              <td><label for='username'>Username:</label></td>
              <td><input id='username' type='text' name='username' required></td>
            </tr>
            <tr>
              <td><label for='password'>Password:</label></td>
              <td><input id='password' type='password' name='password' required></td>
            </tr>
            <tr>
              <td colspan='2' class='actions'>
                <button type='submit'>Login</button>
              </td>
            </tr>
          </table>
        </form>
      </div>&nbsp;<p>&nbsp;<p>&nbsp;<p>";

      // Read Me
      echo "<div class='scroll-box'><div id='content' class='scroll-content'></div></div>
      <script src='https://cdn.jsdelivr.net/npm/marked/marked.min.js'></script>
      <script>
         const box = document.querySelector('.scroll-box');
         const content = document.getElementById('content');

        fetch('README.md')
        .then(r => r.text())
        .then(md => {
        content.innerHTML = marked.parse(md);

        // Wait for browser to render the HTML
        requestAnimationFrame(() => {
        const boxHeight = box.clientHeight;
        const contentHeight = content.scrollHeight;

        // Start below the box
        content.style.top = boxHeight + 'px';

        // Compute duration: 40px per second (adjust as needed)
        const duration = (boxHeight + contentHeight) / 40;

        content.animate(
          [
            { top: boxHeight + 'px' },
            { top: -contentHeight + 'px' }
          ],
          {
            duration: duration * 1000,
            iterations: Infinity,
            easing: 'linear'
          }
        );
      });
    });
      </script>&nbsp;<p>&nbsp;<p>&nbsp;<p>";

   }
   else // user is logged in ----------------------------------------------------------------------
   {

      //$config = json_decode(file_get_contents('json/config.json'), true);
      //$config['language'] = $_GET['lang'];
      //file_put_contents('json/config.json', json_encode($config, JSON_PRETTY_PRINT));

      $actionFound = null;
      $actions = ['addDevice', 'cat', 'IP', 'list', 'manageIP', 'updateDevice'];

      foreach ($actions as $action)
      {
         if (isset($_GET[$action]))
         {
            //if ($actionFound !== null)
            //{
            //   die("Error: Only one action allowed.");
            //}
         $actionFound = $action;
         }
      }

      switch ($actionFound)
      {
         case 'addDevice':
         case 'updateDevice':
            include 'src/dev.php';
            break;

         case 'cat':
            include 'src/show.php';
            break;

         case 'IP':
            include 'src/ip.php';
            break;

         case 'list':
            include 'src/list.php';
            break;

         default:
            break;
      }
   }
}
else
{
   echo "unknown";
}
   include 'src/footer.php';
?>