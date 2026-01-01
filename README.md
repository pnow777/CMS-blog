# Project Name

CMS/blog in PHP with an administration panel, category and tag support, and post search

---

## Contents

- [Description](#description)  
- [Technologies](#technologies)  
- [File structure](#file-structure)  
- [Installation](#installation)  
- [Use](#use)  
- [Comments](#comments)

---

## Description

The project is a simple CMS/blog written in PHP. It features:

- Administration panel for managing entries, categories, tags and settings.  
- Search system.
- Templates for frontend and admin panel.
- MySQL database support (`.sql` files for import in e.g. phpMyAdmin).

---

## Technologies

- PHP 8  
- MySQL  
- HTML / CSS / JavaScript  
- TinyMCE (edytor WYSIWYG)  

## File structure

/config
    configuration.php
/public
    /css
    /js
        script.js
        /tinymce
            tinymce.min.js
            /plugins
            /skins
            /themes
    /uploads
/src
    /Controllers
    /Core
    /Exceptions
    /Models
    /Utils
/templates
    admin_layout.php
    layout.php
    /pages
/vendor
    autoload.php
index.php
.htaccess

The full file structure can be found in [STRUCTURE.md](STRUCTURE.md)

## Installation

1. Copy the project files to the server directory (e.g. `htdocs` in XAMPP/LAMP).  
2. Create a new database in phpMyAdmin called `blog`.  
3. Import the SQL file located in the folder `/sql/blog.sql` to this database.  
4. Set up your connection in `config/configuration.php`, using the database name `blog` and appropriate access data (username, password).  
5. After importing the database, you can delete the folder `/sql`, not to store the SQL file in the structure.
6. Run the project in your browser. 

## Use

- Admin panel: `/?controller=admin&action=dashboard`  
- Login: `/?controller=admin&action=login`  
- Admin panel capabilities: creating, editing and deleting entries, categories, tags. 
- Frontend: browsing posts, categories and tags.

## Comments
- The project is in demo version
