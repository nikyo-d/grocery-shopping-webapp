# Elephant Grocery Online Store

## Project Overview

Elephant Grocery is a dynamic online grocery shopping website developed using **PHP, MySQL, JavaScript, HTML, and CSS**.

The system simulates a real-world **e-commerce grocery store**, allowing users to browse products, search items, manage a shopping cart, and place orders online. The application integrates a MySQL database to store product information and update product stock after purchases.

This project was developed as part of a university web development assignment to demonstrate **full-stack web application development**, including frontend interface design, backend scripting, database integration, and basic e-commerce functionality.

---

## Live Demo

The website is deployed online and can be accessed at:

https://elephant-grocery.infinityfreeapp.com/

---

## Key Features

The website supports the following features:

- Browse grocery products by category
- Search products using keywords
- View product information including image, price, quantity and stock status
- Display products in a grid layout
- Add products to a shopping cart
- Update product quantities in the cart
- Remove items from the cart
- Clear the entire shopping cart
- Enter delivery details for an order
- Place an order
- Automatically update product inventory after order confirmation

These functions simulate the workflow of a basic online grocery shopping platform.

---

## Tech Stack

### Frontend
- HTML5
- CSS3
- JavaScript

### Backend
- PHP

### Database
- MySQL

### Development Tools
- XAMPP
- phpMyAdmin
- Visual Studio Code
- Git
- GitHub

### Deployment
- InfinityFree Web Hosting

---

## Project Structure

```
grocery-shopping-webapp
│
├── index.php
├── products.php
├── category.php
├── cart.php
├── delivery.php
├── confirm.php
├── place_order.php
├── search.php
│
├── includes
│   ├── db.php
│   ├── header.php
│   ├── navbar.php
│   └── footer.php
│
├── css
│   └── styles.css
│
├── js
│   └── main.js
│
├── images
│
├── screenshots
│
└── elephant_products.sql
```

---

## Database

Database Name

```
elephant_grocery
```

Table Used

```
products
```

Table fields

```
product_id      Primary key for each product
product_name    Name of the product
unit_price      Price per unit
unit_quantity   Quantity description (e.g., 500g, 1L)
in_stock        Available stock quantity
```

The database schema and initial product data are included in:

```
elephant_products.sql
```

---

## Screenshots

### Homepage

![Homepage](screenshots/homepage.png)

### Product Grid

![Products](screenshots/products.png)

### Search Function

![Search](screenshots/search.png)

### Shopping Cart

![Cart](screenshots/cart.png)

### Delivery Details

![Delivery](screenshots/delivery.png)

### Order Confirmation

![Order](screenshots/order.png)

---

## Local Installation

Clone the repository

```
git clone https://github.com/nikyo-d/grocery-shopping-webapp.git
```

Move the project into the XAMPP directory

```
xampp/htdocs/grocery-shopping-webapp
```

Import the database using phpMyAdmin

```
elephant_products.sql
```

Update the database connection settings in

```
includes/db.php
```

Example database connection configuration

```
$conn = new mysqli("localhost", "root", "", "assignment1");
```

Run the website locally

```
http://localhost/grocery-shopping-webapp
```

---

## AI Assistance

During the development of this project, AI tools such as ChatGPT were used as a supplementary resource for:

- Debugging code
- Explaining programming concepts
- Improving code structure
- Generating ideas for interface design

All core implementation, integration, and testing of the system were completed independently.

---

## Author

Meiling Dong  
