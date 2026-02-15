# Moral Market Project

Moral Market is a POS (Point of Sale) and inventory management system designed for small shops, featuring multiple roles (Manager, Seller, POS).

## Features

- **Manager Dashboard**: Manage users, products, branches, and view reports.
- **Seller Dashboard**: Manage own products, inventory, and view sales.
- **POS System**: scan barcodes (UPC), handle transactions, and issue receipts.
- **LINE Notify Integration**: Notifications for stock alerts and sales.
- **PromptPay Integration**: Record PromptPay transactions.

## Technologies

- **Frontend**: PHP, HTML5, CSS3, Bootstrap 4
- **Backend**: PHP 8.0
- **Database**: MariaDB 10.5
- **Infrastructure**: Docker & Docker Compose

## Getting Started

### Prerequisites

- Docker
- Docker Compose

### Installation

1.  Clone the repository:
    ```bash
    git clone https://github.com/yourusername/moral-market.git
    cd moral-market
    ```

2.  Start the application using Docker Compose:
    ```bash
    docker-compose up -d
    ```

3.  Access the application:
    - URL: `http://localhost:8080/moral`

### Default Credentials

**Manager (Admin)**
- User ID: `admin`
- PIN: `1234`

**Seller**
- User ID: `seller1` (Shop One)
- PIN: `1234`
- User ID: `seller2` (Shop Two)
- PIN: `1234`

**POS Mode**
- Access via the main URL and verify identity using the Seller or Manager credentials if required (system design dependent).

## Project Structure

- `docker/`: Docker configuration files (PHP, DB).
- `login/`: Login authentication module.
- `manager/`: Manager dashboard module.
- `seller/`: Seller dashboard module.
- `pos/`: Point of Sale module.
- `assets/`: Shared assets (Bootstrap, etc.).
- `public/`: Public facing pages.

## Configuration

- Database configuration is handled via `docker-compose.yml` and `docker/php/config.docker.php`.
- The `config.php` file in the root is used for local non-Docker development (optional).

## License

[MIT License](LICENSE)
