# WorldTransfer

Project Setup Documentation

Prerequisites:

  - MySQL 8.0 or higher
  - PHP 8.4 or higher

Steps to Deploy the Project:

  -Create the MySQL Database:
  -Import the provided index.sql script to create the database, tables, and populate them with test data.
  -Ensure that the database connection credentials (e.g., username, password) are properly set in the project configuration (/app/Model/Database.php).

Run the PHP Application:

  -After setting up the database, you can start the PHP application using the built-in server.
  -Open a terminal in the project directory and run the following command: php -S localhost:9000 -t public
  -This will start the PHP development server and serve the application at http://localhost:9000.

Access the Application:

Once the server is running, you can access the application by navigating to http://localhost:9000 in your browser.
