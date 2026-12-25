# Study Lounge - Workshop (Part 1 and Part 2)

Student Learning Resource Platform connected to MySQL with PDO.
Main table: **Course** (joined with **Level**).

## Files
- config.php      database settings (NOT committed - listed in .gitignore)
- connect.php     one PDO connection, required by every page
- db-test.php     temporary connection test (shows "Connected")
- index.php       list + search + filter (by level) + pagination
- add.php / edit.php / delete.php   create, update, delete (+ secure image upload)
- course-form.php shared form for add and edit
- header.php / footer.php / functions.php / style.css
- week4_setup.sql adds the CourseImage column
- uploads/        uploaded images (only .gitkeep is committed)

## Setup
1. phpMyAdmin -> database np03cs4a250051 -> run week4_setup.sql
2. Open config.php and put your real password in $pass.
3. Terminal 1 (keep open):
   ssh -p 50222 -N -L 3307:127.0.0.1:3306 np03cs4a250051@fullstack.heraldcollege.edu.np
4. Terminal 2 (inside this folder):
   php -S localhost:8000
   then open http://localhost:8000
5. Upload to the server (run again after every change):
   scp -P 50222 -r . np03cs4a250051@fullstack.heraldcollege.edu.np:~/workshops/workshop/
6. Live site:
   https://fullstack-student.heraldcollege.edu.np/~np03cs4a250051/workshops/workshop/
