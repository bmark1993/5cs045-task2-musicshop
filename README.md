# Music-Shop
Creating assignment repository

Currently set up the main "processes" for "twig" set up.

The folder Templates holds all ".html.twig" files, calling footers and headers only once instead of multiple times. 

index.php currently only holds the connection + pagetitle.

Twig installed through "terminal"  as confirmed through the terminal "Using version ^3.30 for twig/twig" to install removed the numbers as found out with an update on VS it does not need it. causes errors while installing if you use it. 


Between 14/15 November updated the follow

Login page/Logout
Connected all current pages to save who is logged in and showcase it at the top right hand corner. Giving the option of the logout button, needed to create the logout.php to ensure cookies session would stop once they log out. (still need to include a timer without movement) 


Made sure sessions are recorded correctly and visible in the folders and when inspecting they are updating. 


Today at 8:15 or so hit a server issue using XAMPP control panel V3.3.0
The only reason I could identify was it was running for too long, BUT only learned recently that everything server side is using linux, and I'm assuming that row number windows function on my original SQL query did not help. (when using:

$stmt = $conn->prepare('SELECT * FROM(Select A.*, B.price, C.quantity, D.branch_name,
                                      row_number() Over (Partition by A.id, C.shop_id order by B.updated_date DESC) as rn
                                      from products A
                                      left join prices B
                                      on A.id = B.product_id
                                      left join stock C
                                      ON A.id = C.product_id
                                      left join shops D
                                      on C.shop_id  = D.id
                                      ) as T
                                      where rn =1');
initially attempted this change:
$stmt = $conn->prepare('SELECT * FROM(Select A.*, B.price, C.quantity, D.branch_name
                                      from products A
                                      left join prices B
                                      on A.id = B.product_id
                                      AND B.updated_date = (select MAX(updated_date)
                                                            from prices
                                                            where product_id = A.id
                                      left join stock C
                                      ON C.product_id = A.id 
                                      left join shops D
                                      on D.id  = C.shop_id
                                     order by A.name');
This crashed everything within 30 minutes of use, Which resulted in me having to recover my work and save my Data elsewhere. 



to recover everything i followed the below steps. 

MySQL (XAMPP) crash recovery – steps taken

1. Website showed "Error while reading greeting packet" and "MySQL server has gone away" on the connection line in db.php.
2. Checked the XAMPP Control Panel: MySQL started (green) but shut down unexpectedly after 10–20 seconds, even with no page open.
3. Restarted MySQL from the XAMPP Control Panel – same result.
4. Checked mysql_error.log: every start showed "Starting crash recovery from checkpoint LSN=512125" with the same LSN each time, meaning recovery never completed.
5. Found a new mysqld.dmp memory dump in C:\xampp\mysql\data after each failure, confirming the server was crashing.
6. Checked Task Manager (Details tab) for other mysqld.exe processes and for MAMP – none running, so not a port 3306 conflict.
7. Replaced the ROW_NUMBER() window-function query in index.php with a MAX(updated_date) subquery, as MariaDB 10.4 was crashing on it – server still crashed on its own, so the data files were damaged.
8. Moved aria_log files out of the data folder – no change (MariaDB recreates them). (had similar issue early november which it worked then)
9. Backed up the entire C:\xampp\mysql\data folder to the Desktop before making further changes.
10. Added innodb_force_recovery = 1 under [mysqld] in my.ini (XAMPP > MySQL Config > my.ini) and started MySQL – it stayed running.
11. Exported the musicshop database from phpMyAdmin (Export > Go) as musicshop.sql and saved it in the assignment folder.
12. Stopped MySQL and removed the innodb_force_recovery line from my.ini.
13. Renamed C:\xampp\mysql\data


The website has some security issues as per report done through ZAP systems (changed name from OSWAP) Submitting today so no time to fix issues. 



Sources used:
- MariaDB InnoDB Recovery Modes: https://docs.w3cub.com/mariadb/innodb-recovery-modes/
- Kinsta, XAMPP "MySQL shutdown unexpectedly": https://kinsta.com/blog/xampp-mysql-shutdown-unexpectedly/
