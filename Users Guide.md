# IT Inventory - Users Guide

IT Inventory keeps a list of all IT devices: computers, printers, network equipment, phones and others.
You can see each device's category, IP address, location, custodian and status.



## Logging in

1. Open http://localhost/IT%20Inventory/ (or the address your administrator gave you).
2. Type your **Username** and **Password**, then click **Login**.

Under the login form, the README scrolls by with the project news and change history.

There are two types of users:

| User           | Can do                                                          |
|----------------|-----------------------------------------------------------------|
| Standard user  | View devices, locations and IP lists                            |
| `admin`        | Everything a standard user can do, plus add and edit devices and add IP ranges |

To log out, click **Logout** next to *Welcome &lt;your name&gt;* in the top right corner.



## Main menu

| Menu                       | What it does                                              |
|----------------------------|-----------------------------------------------------------|
| **Devices > All**          | Shows all devices                                         |
| **Devices > &lt;category&gt;** | Shows only the devices in that category (Computer, Printer...) |
| **Tools > List Locations** | Shows all locations. Click a location to see its devices  |
| **Tools > List IP's**      | Shows all devices that have an IP address, sorted by IP   |
| **Search**                 | Not available yet                                         |
| **Admin > Add device**     | Adds a new device (admin only)                            |
| **Admin > Manage IP's**    | Adds a range of IP addresses (admin only)                 |

The title in the header shows the page you are on, for example *IT Inventory: Computer*.



## Working with device tables

### Filtering

Under the column names there is a row of filter boxes. Type in any box to show only the rows whose value in that column contains the text.
You can fill several boxes at the same time. Filtering is not case-sensitive, and an empty box means no filter.

Example: type `HP` under *Manufacturer* and `Office` under *Location* to see all HP devices in the Office.

### Sorting

On the **Devices** pages, click a column name to sort by it. Click again to reverse the order.
A ▲ (ascending) or ▼ (descending) arrow shows the sorted column. Numbers are sorted naturally (PC2 comes before PC10).

### Hidden empty columns

Columns with no data are hidden automatically, so you only see the fields that are used.
When you filter, columns that become empty are hidden too, and they come back when you clear the filter.

### Row colours

Rows are coloured by device status:

| Colour       | Status      |
|--------------|-------------|
| Grey         | Disposed    |
| Light yellow | Inactive    |
| Light pink   | Maintenance |
| Light green  | Warehouse   |
| No colour    | Any other status (Active, Service, Returned...) |

### Other details

* **IP address**: a green ✓ next to the IP means the IP is marked as active. Click the IP to open the device's web page (`https://<IP>`).
* **Notes** are shown with line breaks, as they were typed.
* At the bottom of the table you can see how many records were found, and how long the database query took.



## Adding a device (admin)

1. Go to **Admin > Add device**.
2. Fill in the fields you need. All fields are optional.
3. Click **Add Device**. You are taken back to the previous page, and the list is refreshed.

| Field                    | Description / format                                        |
|--------------------------|-------------------------------------------------------------|
| Host Name                | Network name of the device                                  |
| Description              | Short description                                           |
| Manufacturer / Model     | For example *HP* / *EliteBook 840*                          |
| Category                 | Choose from the list                                        |
| Inventory                | Inventory (asset) number                                    |
| SN                       | Serial number                                               |
| Adient IP                | Main IP address. Choose from the list of IPs added in *Manage IP's* |
| IP is active             | Tick it if the IP is in use                                 |
| Port                     | Switch port / network socket                                |
| ProfiNet IP              | Second IP address, typed in (format `###.###.###.###`, max 15 characters) |
| Ethernet MAC / Radio MAC | Format `AA:BB:CC:DD:EE:FF`                                  |
| Bluetooth                | Bluetooth address                                           |
| Phone Number             | For phones and tablets                                      |
| IMEI 1 / IMEI 2          | Up to 15 digits                                             |
| PN                       | Part number                                                 |
| Firmware                 | Firmware version                                            |
| Custodian                | Person responsible for the device                           |
| Location                 | Choose from the list                                        |
| Workstation              | Exact place (desk, line, room...)                           |
| Status                   | Active, Inactive, Maintenance, Warehouse, Disposed...       |
| Purchased / Disposed     | Dates                                                       |
| Notes                    | Free text, can have several lines                           |

If a value is in the wrong format (for example a MAC address), the database refuses it and the device is not saved.



## Editing a device (admin)

1. In any device list (Devices, List Locations > location, List IP's), click the device **ID** in the first column.
2. Change the fields you need.
3. Click **Update Device**. You are taken back to the list.

Standard users see the ID as plain text and cannot open the edit form.



## Adding IP addresses (admin)

1. Go to **Admin > Manage IP's**.
2. Type the first three parts of the address, then the range for the last part.
   Example: `192` - `168` - `0` - `1` : `254` adds 192.168.0.1 to 192.168.0.254.
3. Click **Insert IP Range**.

The new addresses are then available in the *Adient IP* list on the device form.



## Changing the language

At the bottom of every page there is a language selector: **EN English** or **RO Română**.
Choose a language and the page reloads with the new language.
The setting is saved for the whole application, so it changes the language for all users.



## Known limitations

* **Search** is not implemented yet.
* Categories, locations and users can only be added by the administrator in the database (phpMyAdmin).
* There is no button to delete devices. Set the status to **Disposed** instead.
* **Manage IP's** cannot save IP ranges at the moment (database connection bug in `src/ip.php`).
* Changing the language does not work on the login page or on the edit device page.
