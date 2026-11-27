<div align="center">

<img src="https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=12,14,20,24&height=230&section=header&text=Shop%20Central&fontSize=64&fontColor=ffffff&animation=fadeIn&fontAlignY=36&desc=Shop%20Management%20%26%20GST%20Billing%20System&descSize=20&descAlignY=58" alt="Shop Central banner" width="100%"/>

<a href="https://github.com/Tusharmasane/ShopCentral---A-Business-Management-System">
  <img src="https://readme-typing-svg.demolab.com?font=Fira+Code&weight=600&size=22&duration=3000&pause=900&color=6C63FF&center=true&vCenter=true&width=700&lines=Generate+GST+invoices+in+seconds+%F0%9F%A7%BE;Manage+products%2C+categories+%26+customers+%F0%9F%93%A6;Track+sales+with+live+dashboards+%F0%9F%93%8A;Print+PDF+invoices+with+one+click+%F0%9F%96%A8%EF%B8%8F" alt="Typing animation" />
</a>

<br/>

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
![jQuery](https://img.shields.io/badge/jQuery-0769AD?style=for-the-badge&logo=jquery&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![Chart.js](https://img.shields.io/badge/Chart.js-FF6384?style=for-the-badge&logo=chartdotjs&logoColor=white)
![Apache](https://img.shields.io/badge/Apache-D22128?style=for-the-badge&logo=apache&logoColor=white)

![Status](https://img.shields.io/badge/status-active-success?style=flat-square)
![Made with love](https://img.shields.io/badge/made%20with-%E2%9D%A4-ff69b4?style=flat-square)
![GST Ready](https://img.shields.io/badge/GST-CGST%20%2F%20SGST%20ready-orange?style=flat-square)
![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen?style=flat-square)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=flat-square)](LICENSE)

</div>

---

## 📖 About

**Shop Central** is a web-based **Shop Management & GST Billing System** built with **PHP, MySQL, jQuery and Bootstrap**. It helps a small retail shop manage products, categories and customers, generate GST-compliant invoices with a **CGST / SGST split**, print them as PDFs, and track sales through a dashboard and reports.

> 🇮🇳 Built for Indian retail billing: GST slabs (0%, 0.25%, 3%, 5%, 12%, 18%, 28%), HSN codes, units of measure, and amount-in-words in Rupees & Paise.

---

## ✨ Features

<table>
<tr>
<td width="50%" valign="top">

### 🔐 Authentication
Session-based admin login / logout. Every internal page is guarded by a session check.

### 📊 Dashboard
Live counts of products, categories and customers plus a monthly **sales bar chart** with a year selector.

### 🗂️ Categories
Add, edit, delete and list product categories.

### 📦 Products
HSN code, product code, unit, sale & purchase price and GST slab. GST-exclusive price, GST amount and SGST/CGST are **auto-calculated**.

</td>
<td width="50%" valign="top">

### 👥 Customers
Add, edit, delete and list customers (name, mobile, email, address).

### 🧾 Smart Invoicing
Dynamic item rows, pick product by **name or code**, auto-filled price/unit/GST, per-line totals, **discount (% or amount)**, grand total and **amount in words**. Returning customers are auto-detected by mobile number.

### 🖨️ PDF Invoices
Print-ready **A4 invoice** generated with Dompdf and streamed in the browser.

### 📈 Reports
Product-wise quantity sold and month-wise GST report by year.

</td>
</tr>
</table>

---

## 🧰 Tech Stack

| Layer | Technology |
|:--|:--|
| **Backend** | PHP (procedural, `mysqli`) |
| **Database** | MySQL / MariaDB (InnoDB) |
| **Frontend** | HTML5 · CSS3 · JavaScript · jQuery · Bootstrap 4 admin template (Star Admin–style) |
| **Libraries** | [Chart.js](https://www.chartjs.org/) · [DataTables](https://datatables.net/) · [Select2](https://select2.org/) · [Dompdf](https://github.com/dompdf/dompdf) · Material Design / Themify / Feather icons |
| **Server** | Apache (XAMPP / WAMP / LAMP) |

---

## 🔄 How It Works

```mermaid
flowchart LR
    A([🔐 Login]) --> B[📊 Dashboard]
    B --> C[🗂️ Categories]
    C --> D[📦 Products + GST slab]
    D --> E[🧾 Create Invoice]
    B --> F[👥 Customers]
    F --> E
    E --> G[(🗄️ MySQL)]
    E --> H[🖨️ PDF Invoice]
    G --> I[📈 Reports & Sales Chart]
    I --> B
```

---

## 📁 Project Structure

```
ShopCentral/
├── 📂 DataBase/
│   └── db_shop.sql              ✅ Full database dump (schema + seed data) – use this one
└── 📂 ShopCentral/              Web application root
    ├── index.php                Redirects to login
    ├── login.php · logOut.php   Authentication
    ├── dashboard.php            Stats cards + yearly sales chart
    │
    ├── add-category.php · categories.php · editcategory.php
    ├── add-product.php  · product.php    · editproduct.php
    ├── add-customer.php · customer.php   · editcustomer.php
    ├── add-invoice.php          Invoice builder
    ├── afterInvoice.php         Invoice-created confirmation
    ├── invoice.php              Manage / list invoices
    ├── printinvoice.php         PDF generation (Dompdf)
    ├── rpt_Product.php · rpt_GST.php · rpt_Category.php
    │
    ├── 📂 php_action/           Server-side handlers (AJAX + form posts)
    │   ├── db_connect.php · core.php      DB connection + session guard
    │   ├── create* / edit* / remove*      CRUD handlers
    │   └── fetch*.php                     JSON endpoints
    ├── 📂 layout/               Shared partials & page scripts
    ├── 📂 dompdf/               Bundled Dompdf library
    ├── 📂 css · js · vendors/   Template styles, scripts, third-party assets
    ├── 📂 images/               Logo & favicon
    ├── DatabaseTableCode.sql    Older schema-only script (see notes)
    └── SQLquary.txt             Sample sales-by-month query
```

---

## 🗄️ Database Design

Database name: **`db_shop`**

```mermaid
erDiagram
    categories ||--o{ product : has
    unit       ||--o{ product : measured_in
    gst        ||--o{ product : taxed_at
    customer   ||--o{ invoice : places
    invoice    ||--|{ invoice_items : contains
    product    ||--o{ invoice_items : sold_as
    users {
        int user_id PK
        varchar username
        varchar password
        varchar email
    }
```

| Table | Purpose |
|:--|:--|
| `users` | Admin accounts for login |
| `categories` | Product categories |
| `unit` | Units of measure (Bags, Kg, Ltr, Pcs, Box …), pre-seeded |
| `gst` | GST slabs with IGST (type 1) and GST (type 2) variants, pre-seeded |
| `product` | Product master incl. HSN, code, prices and pre-computed GST/SGST/CGST |
| `customer` | Customer master |
| `invoice` | Invoice header: date, customer, totals, SGST, CGST, discount, grand total, amount in words |
| `invoice_items` | Line items per invoice (snapshot of code/name/price/GST at billing time) |

---

## 🚀 Getting Started

### Prerequisites
- PHP 7.4+ with `mysqli`, `mbstring`, `dom` and `gd`
- MySQL 5.7+ / MariaDB 10+
- Apache (XAMPP, WAMP, MAMP or LAMP)

### Installation

**1️⃣ Clone the repository**
```bash
git clone https://github.com/Tusharmasane/ShopCentral---A-Business-Management-System.git
cd ShopCentral---A-Business-Management-System
```

**2️⃣ Copy the app into your web root**
Place the inner `ShopCentral/` application folder in your server's web root:
- XAMPP → `C:\xampp\htdocs\ShopCentral`
- LAMP → `/var/www/html/ShopCentral`

**3️⃣ Create the database**
- Open phpMyAdmin → create a database named **`db_shop`**
- Select it → **Import** → choose `DataBase/db_shop.sql`

**4️⃣ Configure the DB connection (if needed)**
Defaults: `localhost` / `root` / *(empty password)* / `db_shop`. If yours differ, edit **both**:
- `php_action/db_connect.php`
- `layout/connect.php`

**5️⃣ Run it**
```
http://localhost/ShopCentral/
```

### 🔑 Default Login

| Username | Password |
|:--:|:--:|
| `admin` | `admin` |

> ⚠️ Change the default password right after first login (see *Known Limitations*).

---

## 🧭 Usage Flow

1. **Add categories** → **add products** (choose a GST slab; the GST-exclusive price is computed automatically).
2. **Create an invoice**: pick a date, enter customer details (known mobile numbers auto-fill), add products, apply an optional discount.
3. **Submit** → the confirmation page shows totals → click **Print** to open the PDF invoice.
4. Check the **Dashboard** and **Reports** for sales and GST summaries.

---

## ⚠️ Known Limitations & Roadmap

Shop Central was built as a learning project, so a few things should be hardened before real-world deployment:

- 🛡️ **SQL injection:** queries concatenate user input → migrate to prepared statements (`mysqli_prepare` / PDO).
- 🔑 **Password hashing:** login uses unsalted `MD5` → switch to `password_hash()` / `password_verify()`.
- 🗑️ **Destructive actions via GET:** delete handlers run on `?id=` links → move to POST with CSRF tokens.
- ⚙️ **Hard-coded DB credentials** duplicated in two files → one config / `.env`.
- 🔤 **Case-sensitive redirect:** `createInvoice.php` redirects to `afterinvoice.php` but the file is `afterInvoice.php` (fine on Windows, breaks on Linux).
- 💰 **Money stored as `VARCHAR`:** should be `DECIMAL(10,2)`.
- 📅 **Dashboard year list** is hard-coded (2022–2025).
- 📄 `DatabaseTableCode.sql` seeds a SHA-256 admin hash that doesn't match the MD5 login. Use `DataBase/db_shop.sql`.

### 🗺️ Roadmap
- [ ] Prepared statements + `password_hash`
- [ ] Stock management & low-stock alerts
- [ ] Multiple user roles (admin / cashier)
- [ ] IGST invoices for inter-state sales
- [ ] Export reports to Excel / PDF
- [ ] Purchase & supplier module

---

## 👤 Author

<div align="center">

**Tushar Masane**

[![GitHub](https://img.shields.io/badge/GitHub-Tusharmasane-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/Tusharmasane)

⭐ If you found this project useful, consider giving it a star!

</div>

## 📄 License

This project is licensed under the **MIT License** – see the [LICENSE](LICENSE) file for details.


<img src="https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=12,14,20,24&height=120&section=footer" alt="footer" width="100%"/>
