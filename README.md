# Lucardi Webshop

A school project: a webshop for the eyewear brand Lucardi, built with PHP. You can browse the summer sale, filter and search frames, view each product, and manage a shopping cart.

<img width="1200" height="900" alt="lucardi-product" src="https://github.com/user-attachments/assets/a51f7499-e848-425e-9c79-6a998b2c500c" />

> This is a school project, not the real Lucardi website. No orders are placed.

## Features

- Sale page with filters (brand, for whom, material) and search
- Product pages with a photo gallery, prices, member price and offers
- Shopping cart: add, change quantities, remove, empty
- Prices are always looked up on the server, so they can't be changed in the browser
- CSRF protection on every form
- Post/Redirect/Get, so refreshing the page never adds a product twice
- Works on phone and desktop

## Project structure

```
├── index.php              Home page
├── sale.php               Product grid with filters and search
├── product.php            One template for every product (product.php?id=ferrari)
├── cart.php               Handles the cart forms and shows the cart
├── includes/
│   ├── products.php       All product data and price helpers
│   ├── cart.php           Cart logic (add, update, remove, totals)
│   ├── bootstrap.php      Session, HTML escaping, CSRF tokens, flash messages
│   ├── header.php         Shared page header
│   ├── footer.php         Shared page footer
│   └── add-to-cart.php    The add-to-cart form
├── css/style.css          One stylesheet for every page
├── js/shop.js             Filters, search and the photo gallery
├── images/                Logo, banners and product photos
└── tests/run.php          Unit tests for the cart and product logic
```

## Run it locally

### With Docker

```
docker compose up
```

Then open http://localhost:8000.

### With PHP

If you have PHP 8.1 or newer installed:

```
php -S localhost:8000
```

## Running the tests

```
php tests/run.php
```

## Built with

- PHP 8 with sessions (no framework, no database)
- HTML, CSS and plain JavaScript
- Docker

## What I learned

- Keeping data in one place, so every page shows the same price
- Never trusting prices or other data sent from the browser
- Protecting forms against CSRF
- The Post/Redirect/Get pattern
- Escaping output to prevent XSS
- Storing money in cents to avoid rounding errors
