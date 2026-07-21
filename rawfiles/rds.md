# relational database structure designed for a POS system
Here is a clean, relational database structure designed for a POS system. Since we discussed the Cambodian retail context, In a POS architecture, the relationships are divided into two primary flows: the Inbound/Supply Flow (bringing inventory in) and the Outbound/Sales Flow (selling inventory out), connected via the central product registry.

## I. Entity Relationship Overview
#### 1. Core Structural Relationships
##### Products & Stocks (1-to-1 / Master-Detail)
- Relationship: Each product has exactly one - corresponding row in stocks.
- Behavior: The products table acts as the global catalog (storing barcode, names, and prices), while stocks acts as the real-time physical counter (quantity). When a product is deleted, its stock row is wiped out automatically via ON DELETE CASCADE.

#### 2. Inbound Flow (Supply Chain)
##### Suppliers to Purchases (1-to-Many)
- Relationship: One supplier can have many purchases over time, but a single purchase order belongs to only one supplier.
- Debt Impact: If a purchase transaction status is logged as unpaid or partial, the remaining unpaid balance updates the supplier's tracking metrics (current_debt_usd / current_debt_khr).

##### Purchases to Purchase Details (1-to-Many)
- Relationship: One purchase invoice contains multiple individual line items inside purchase_details.
- Inventory Trigger: When a new purchase_detail row is successfully added (e.g., receiving 50 units of Milk), an inventory transaction increases the quantity value inside the stocks table for that product.

### 3. Outbound Flow (Sales & Checkout)
##### Customers to Orders (1-to-Many / Optional)
- Relationship: One customer can place multiple orders.
- Nullability: This relationship is optional (DEFAULT NULL). If a guest walks into the shop, buys a drink, and pays cash without creating an account, the customer_id remains blank.
- Tab/Credit Impact: If an order is attached to a registered customer and they choose to pay later, the order amount updates the customer's active balances (current_balance_usd / current_balance_khr).

##### Orders to Order Details (1-to-Many)
- Relationship: One sales invoice (orders) breaks down into multiple line items within order_details.
- Inventory Trigger: Every line item generated during checkout reduces the physical quantity count inside the stocks table for that product.

#### 4. The Shared Financial Ledger (Polymorphic payments)
##### Payments to Purchases & Orders (Polymorphic 1-to-Many)
Instead of dividing your accounting into separate tables, the payments table uses the payable_type column to distinguish between money coming in or going out:
- Customer Payments: payable_type is set to 'customer_order'. The payable_id points directly to the primary key of the orders table. (Cash inflow).
- Supplier Payments: payable_type is set to 'supplier_purchase'. The payable_id points directly to the primary key of the purchases table. (Cash outflow).

#### 5. Visual Representation (Text-Based ERD)
```shell
[ settings ] (Independent Key-Value global configurations)
            
            
   [ suppliers ]                     [ customers ]
         |                                |
         | 1                              | 1
         |                                |
         | master                         | optional
         v                                v
   [ purchases ]                      [ orders ]
         |                                |
         | 1                              | 1
         |                                |
         | composition                    | composition
         v                                v
[ purchase_details ]               [ order_details ]
         |                                |
         | Many                           | Many
         |                                |
         v                                v
   [ products ] <==================== [ stocks ]
                   (1-to-1 Master/Detail)
                   
         ^
         |
         +=========== [ payments ] ===========+
          (Polymorphic Link: via payable_type & payable_id)
```
## II. Database Schema (DDL)

```sql
-- =========================================================================
-- COMPLETE & CLEANED POS DATABASE DDL WITH PAYROLL SYSTEM
-- =========================================================================
-- 0 Users
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('cashier','administrator') NOT NULL DEFAULT 'cashier',
  `remember_token` VARCHAR(100) NULL,
  `created_by` BIGINT NOT NULL,
  `updated_by` BIGINT NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- 1. SETTINGS (ការកំណត់)
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    `key` VARCHAR(100) UNIQUE NOT NULL,
    `value` TEXT NULL,
    description VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. SUPPLIERS (អ្នកផ្គត់ផ្គង់)
CREATE TABLE suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    email VARCHAR(100),
    vat_tin VARCHAR(50),
    current_debt_usd DECIMAL(10,2) DEFAULT 0.00,
    current_debt_khr DECIMAL(15,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- 3. CUSTOMERS (អតិថិជន)
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(50) UNIQUE,
    email VARCHAR(100),
    current_balance_usd DECIMAL(10,2) DEFAULT 0.00,
    current_balance_khr DECIMAL(15,2) DEFAULT 0.00,
    credit_limit_usd DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. EMPLOYEES (បុគ្គលិក)
CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    phone VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'cashier', 'stock_manager') DEFAULT 'cashier',
    base_salary_usd DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    hire_date DATE NOT NULL,
    status ENUM('active', 'suspended', 'terminated') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. PRODUCTS (ទំនិញ)
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    barcode VARCHAR(50) UNIQUE,
    name_kh VARCHAR(255) NOT NULL,
    name_en VARCHAR(255),
    cost_usd DECIMAL(10,2) NOT NULL,
    price_usd DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. STOCKS (សារពើភ័ណ្ឌ)
CREATE TABLE stocks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    low_stock_alert INT DEFAULT 5,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- 7. PURCHASES (ការទិញចូលពីអ្នកផ្គត់ផ្គង់)
CREATE TABLE purchases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_id INT NOT NULL,
    purchase_date DATETIME NOT NULL,
    total_usd DECIMAL(10,2) NOT NULL,
    total_khr DECIMAL(15,2) NOT NULL,
    exchange_rate INT NOT NULL DEFAULT 4000,
    payment_status ENUM('unpaid', 'partial', 'paid') DEFAULT 'unpaid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id)
);

-- 8. PURCHASE DETAILS (ព័ត៌មានលម្អិតនៃការទិញចូល)
CREATE TABLE purchase_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    purchase_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_cost_usd DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (purchase_id) REFERENCES purchases(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- 9. ORDERS (ការលក់ចេញជូនអតិថិជន)
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT DEFAULT NULL,
    invoice_number VARCHAR(50) UNIQUE NOT NULL,
    order_date DATETIME NOT NULL,
    total_usd DECIMAL(10,2) NOT NULL,
    total_khr DECIMAL(15,2) NOT NULL,
    exchange_rate INT NOT NULL DEFAULT 4100,
    discount_usd DECIMAL(10,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
);

-- 10. ORDER DETAILS (ព័ត៌មានលម្អិតនៃការលក់)
CREATE TABLE order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price_usd DECIMAL(10,2) NOT NULL,
    discount_amount DECIMAL(10,2) DEFAULT 0.00,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- 11. ATTENDANCE & TIMESHEETS (វត្តមាន និងម៉ោងធ្វើការ)
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    work_date DATE NOT NULL,
    clock_in DATETIME NOT NULL,
    clock_out DATETIME NULL,
    regular_hours_worked DECIMAL(4,2) DEFAULT 0.00,
    ot_hours_worked DECIMAL(4,2) DEFAULT 0.00,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    UNIQUE KEY idx_emp_date (employee_id, work_date)
);

-- 12. PAYROLL LEDGER (ការបើកប្រាក់បៀវត្សរ៍)
CREATE TABLE payroll (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    payroll_period_start DATE NOT NULL,
    payroll_period_end DATE NOT NULL,
    base_salary_paid_usd DECIMAL(10,2) NOT NULL,
    ot_earnings_usd DECIMAL(10,2) DEFAULT 0.00,
    allowances_usd DECIMAL(10,2) DEFAULT 0.00,
    deductions_usd DECIMAL(10,2) DEFAULT 0.00,
    net_salary_usd DECIMAL(10,2) NOT NULL,
    net_salary_khr DECIMAL(15,2) NOT NULL,
    exchange_rate INT NOT NULL DEFAULT 4100,
    payment_status ENUM('draft', 'approved', 'paid') DEFAULT 'draft',
    paid_at DATETIME NULL,
    FOREIGN KEY (employee_id) REFERENCES employees(id)
);

-- 13. PAYMENTS (ការទូទាត់ប្រាក់ចេញ/ចូល - Combined Financial Ledger)
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    payable_type ENUM('customer_order', 'supplier_purchase', 'employee_payroll') NOT NULL, 
    payable_id INT NOT NULL,
    payment_date DATETIME NOT NULL,
    amount_paid_usd DECIMAL(10,2) DEFAULT 0.00,
    amount_paid_khr DECIMAL(15,2) DEFAULT 0.00,
    payment_method ENUM('cash', 'aba_khqr', 'wing', 'credit') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```


#### III. migration
```sql
-- 0. Users
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->engine = "innoDB";
            $table->charset = "utf8mb4";
            $table->collation ="utf8mb4_unicode_ci";
            $table->bigIncrements('id');
            $table->string('name', 255);
            $table->string('email', 255)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password', 255);
            $table->enum('role', ['cashier', 'admin'])->default('cashier');
            $table->string('remember_token', 100)->nullable();
            $table->bigInteger('created_by')->unsigned();
            $table->bigInteger('updated_by')->unsigned();
            $table->timestamps();
        });
    }
-- 2. SUPPLIERS
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->engine = "innoDB";
            $table->charset = "utf8mb4";
            $table->collation ="utf8mb4_unicode_ci";
            $table->bigIncrements('id');
            $table->string('name', 255);
            $table->string('phone', 50)->nullable();
            $table->string('email', 100)->nullable();
            $table->bigInteger('created_by')->unsigned();
            $table->bigInteger('updated_by')->unsigned();
            $table->timestamp('created_at')->useCurrent();
        });
    }
-- 3. CUSTOMERS 
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->engine = "innoDB";
            $table->charset = "utf8mb4";
            $table->collation ="utf8mb4_unicode_ci";
            $table->bigIncrements('id');
            $table->string('name', 255);
            $table->string('phone', 50)->unique();
            $table->string('email', 100)->nullable();
            $table->bigInteger('created_by')->unsigned();
            $table->bigInteger('updated_by')->unsigned();
            $table->timestamp('created_at')->useCurrent();
        });
    }
-- 4. EMPLOYEES
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->engine = "innoDB";
            $table->charset = "utf8mb4";
            $table->collation ="utf8mb4_unicode_ci";
            $table->bigInteger('id');
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('phone', 50)->unique();
            $table->string('email', 100)->nullable();
            $table->enum('role', ['admin', 'cashier', 'stock_manager'])->default('cashier');
            $table->decimal('base_salary_usd', 10, 3)->default(0.000);
            $table->date('hire_date');
            $table->enum('status', ['active', 'suspended', 'terminated'])->default('active');
            $table->bigInteger('created_by')->unsigned();
            $table->bigInteger('updated_by')->unsigned();
            $table->timestamp('created_at')->useCurrent();
        });
    }
-- 5. PRODUCTS
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->engine = "innoDB";
            $table->charset = "utf8mb4";
            $table->collation ="utf8mb4_unicode_ci";
            $table->integer('id');
            $table->string('barcode', 50)->unique();
            $table->string('name_kh', 255);
            $table->string('name_en', 255)->nullable();
            $table->decimal('cost_usd', 10, 2);
            $table->decimal('price_usd', 10, 2);
            $table->bigInteger('created_by')->unsigned();
            $table->bigInteger('updated_by')->unsigned();
            $table->timestamp('created_at')->useCurrent();
        });
    }
-- 6. STOCKS
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->engine = "innoDB";
            $table->charset = "utf8mb4";
            $table->collation ="utf8mb4_unicode_ci";
            $table->integer('id');
            $table->unsignedBigInteger('product_id');
            $table->integer('quantity')->default(0);
            $table->integer('low_stock_alert')->default(5);
            $table->bigInteger('created_by')->unsigned();
            $table->bigInteger('updated_by')->unsigned();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            // Foreign key constraint
            $table->foreign('product_id')
                  ->references('id')
                  ->on('products')
                  ->onDelete('cascade');
        });
    }
-- 7. PURCHASES
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->engine = "innoDB";
            $table->charset = "utf8mb4";
            $table->collation ="utf8mb4_unicode_ci";
            $table->bigInteger('id');
            $table->unsignedBigInteger('supplier_id');
            $table->dateTime('purchase_date');
            $table->decimal('total_usd', 10, 2);
            $table->decimal('total_khr', 15, 2);
            $table->integer('exchange_rate')->default(4000);
            $table->enum('payment_status', ['unpaid', 'partial', 'paid'])->default('unpaid');
            $table->bigInteger('created_by')->unsigned();
            $table->bigInteger('updated_by')->unsigned();
            $table->timestamp('created_at')->useCurrent();

            // Foreign key constraint
            $table->foreign('supplier_id')
                  ->references('id')
                  ->on('suppliers')
                  ->onDelete('cascade'); // optional, but often useful
        });
    }
-- 8. PURCHASE DETAILS 
    public function up(): void
    {
        Schema::create('purchase_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('purchase_id');
            $table->unsignedBigInteger('product_id');
            $table->integer('quantity');
            $table->decimal('unit_cost_usd', 10, 2);
            $table->bigInteger('created_by')->unsigned();
            $table->bigInteger('updated_by')->unsigned();
            $table->timestamp('created_at')->useCurrent();

            // Foreign key constraints
            $table->foreign('purchase_id')
                  ->references('id')
                  ->on('purchases')
                  ->onDelete('cascade');

            $table->foreign('product_id')
                  ->references('id')
                  ->on('products');
        });
    }



```
