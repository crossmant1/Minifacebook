# 1. Introduction

This project utilizes a combination of HTML and PHP coding to create a social media application that allows users to register for an account, create and edit posts, and comment on existing posts. It saves the data in a sql databse encoded with security measures to prevent against cross site request forgery, cross site scripting, SQL injeciton, and session hijacking. 


# 2. Design

Database
The database contains three tables. One to store user information, one to store posts, and one to store comments. The table that stores user informaiton contains the username, password (hashed), first name, last name, phone number, email, and if they are a super user or not. Any user that registers is defauted to have a zero in the isSuperUser column. These are required to input when registering an account, except super user status. The posts table contains the post title and content. The comments table has a title and comment. The title column in the comments table gets has its value passed from the posts table when a comment is created. 

User Interface
The user interface is the default provided by HTML. On the login page, there is two fields for username and password, a button to loging, and a button to register as a new user. Once logged in, a regular user is presented with the list of existing posts and comments with a box to add more comments and buttons to change their password, logout, or create a post. This user interface is simple, straight to the point, and easy to navigate. 

Functionalities of the Application
This application displays posts and comments made by any user and allows users to register, create and edit posts, and comment. Once a super user logs in, they are presented with an additional button that allows them to view a list of registered users. They can see everything about the user except for their passwords. This is done by having an if condition to check if the isSuperUser column contains a 0 or 1. 


# 3. Implementation & security analysis

This application has security implementations at every level. It protects against cross site request forgery, cross site scripting, SQL injection, and session hijacking. It also sanatizes input. To prevent cross site request forgery, a unique token is generated that must be matched with the token an all of the different pages a logged in user goes to. For cross site scripting, the function htmlentities() is used for outputs to ensure they cannot be reconstructed into executable code. For SQL injection, the use of prepared SQL statements prevents excess code like 'OR 1=1' to be passed into the SQL statement. Session hijacking is prevented by the generation of a cookie when a user logs in. These are checked against each other each time the user goes to a new page. If session hijacking is occuring the numbers will not match and the hijacker will be logged out. Also, user inputs are saniztised and other basic checks are made to catch some problems before the technical security measures are reached. By utilizing these defensive principles, the code is robust and secure. It expects any input, from empty, regular, or malicious, and is able to handle them securely and effectively. Super users are seperated from regular users by adding an addtional column in the users table that is defaulted to zero (not a super user), and can only be manually set to 1 by accessing the database directly. 