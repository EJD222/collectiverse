<a id="readme-top"></a>

<div align="center">

# COLLECTIVERSE 🎱 🕹

An e-commerce website for Funko Pop collectibles, built with PHP and Bootstrap, with Stripe checkout.

</div>

<details>
  <summary>Table of Contents</summary>
  <ol>
    <li><a href="#about-the-project">About The Project</a></li>
    <li><a href="#getting-started">Getting Started</a></li>
    <li><a href="#usage">Usage</a></li>
    <li><a href="#project-structure">Project Structure</a></li>
    <li><a href="#collaborators">Collaborators</a></li>
  </ol>
</details>

## About The Project

COLLECTIVERSE is an online shop for Funko Pop collectibles. Visitors can browse regular, limited and special edition figures, add them to a basket and pay through Stripe Checkout. The project also uses n8n; its workflow is not included in this repository.

It was our project for the SIA01 course (BSIT, Year 3) at Angeles University Foundation. This is a student project and is not affiliated with Funko.

### Built With

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![Stripe](https://img.shields.io/badge/Stripe-635BFF?style=for-the-badge&logo=stripe&logoColor=white)
![n8n](https://img.shields.io/badge/n8n-EA4B71?style=for-the-badge&logo=n8n&logoColor=white)

| Area | Technology |
| --- | --- |
| Back end | PHP, with sessions for the basket |
| Front end | HTML, CSS, Bootstrap, JavaScript, jQuery |
| Payments | Stripe Checkout (`stripe/stripe-php`) |
| Automation | n8n |

## Getting Started

### Prerequisites

* PHP with the cURL extension (XAMPP includes both)
* A [Stripe](https://stripe.com) account, for a test secret key

### Installation

1. Clone the repo
   ```sh
   git clone https://github.com/EJD222/collectiverse.git
   cd collectiverse
   ```
2. Copy `.env.example` to `.env` and put your own Stripe **test** secret key in it.
3. Start PHP's built-in server
   ```sh
   php -S localhost:8000
   ```
4. Open `http://localhost:8000`

## Usage

1. Browse figures from the **Shop** page.
2. Open a product, choose a quantity and select **Add to Basket**.
3. In the basket, change quantities (0 removes an item) and check out.
4. Pay with a [Stripe test card](https://docs.stripe.com/testing). Shipping is limited to the Philippines.

## Project Structure

| File | Purpose |
| --- | --- |
| `index.php`, `shop.php` | Home and shop pages |
| `items.php` | Product list and prices |
| `add-to-cart.php`, `update-cart.php`, `basket.php` | Basket |
| `checkout.php`, `success.php`, `cancelled-payment.php` | Stripe payment flow |
| `assets/` | Styles, scripts and images |

## Collaborators

* Elmalia Jane S. Diaz ([@EJD222](https://github.com/EJD222))
* Joshua Benneth P. Daguio ([@JoshDaguio](https://github.com/JoshDaguio))

## Copyright and Disclaimer

Copyright © Elmalia Jane S. Diaz and Joshua Benneth P. Daguio. All rights reserved. Please do not copy, reuse or redistribute this code without permission. This notice covers the original source code only, not third-party characters, names, artwork or other assets.

This is an unofficial student project. Funko and Pop! belong to Funko, and the characters, people, product names and images shown belong to their respective owners. It is not affiliated with or endorsed by them, and it does not sell real products. Third-party libraries keep their own licenses.

<p align="right">(<a href="#readme-top">back to top</a>)</p>
