# Secure PHP Password Manager 🔐

A robust, web-based password manager built with PHP and MySQL. This application allows users to securely store and manage their account credentials using industry-standard AES-256 encryption and Two-Factor Authentication (2FA).

## 🚀 Features & Advantages

* **Unique Encryption Keys:** Every user is assigned a unique, cryptographically secure 32-byte secret key upon registration.
* **Military-Grade Encryption:** Vault items are encrypted using `AES-256-CBC` with dynamically generated Initialization Vectors (IVs) for every single password entry, ensuring identical passwords yield different ciphertexts.
* **Two-Factor Authentication (2FA):** A time-sensitive 6-digit OTP (One-Time Password) is sent via email upon login. The OTP strictly expires after 120 seconds, protecting against replay attacks.
* **Secure Password Storage:** Master passwords are never stored in plaintext. They are salted and hashed using PHP's native `password_hash()` (bcrypt).
* **Responsive UI:** Clean, minimalist frontend utilizing Flexbox, combined with dynamic, searchable, and sortable data tables (via DataTables and jQuery).

---

## 🛠️ Technologies Used

* **Backend:** PHP 8+
* **Database:** MySQL / MariaDB
* **Encryption:** OpenSSL (AES-256-CBC, CSPRNG)
* **Frontend:** HTML5, CSS3, JavaScript, jQuery
* **UI Components:** DataTables, Bootstrap 5 (for OTP views)
* **Dependencies:** [PHPMailer](https://github.com/PHPMailer/PHPMailer) (via Composer) for handling SMTP email delivery.

---

## ⚙️ How It Works

1. **Registration Flow:** When a user registers, their master password is hashed. The system simultaneously generates a random 32-byte string, which acts as their personal encryption `Secret`, and stores it in the database.
2. **Authentication & 2FA Flow:** Upon logging in, the master password hash is verified. The system then generates a 6-digit OTP, saves the timestamp to the `$_SESSION`, and emails the OTP. The user has 2 minutes to enter the code to gain access to their vault.
3. **Vault Encryption:** When adding a new account, the frontend submits the plaintext password. The backend retrieves the user's unique `Secret`, generates a random IV, encrypts the password via AES-256-CBC, and prepends the IV to the ciphertext before base64 encoding and storing it.
4. **Vault Decryption:** When viewing the dashboard, the backend fetches the encrypted strings, separates the IV from the ciphertext, and decrypts the data back to plaintext using the user's `Secret` before rendering it on the screen.

---

## 💻 How to Run It Locally

### Prerequisites
* A local server environment like XAMPP, MAMP, or WAMP.
* [Composer](https://getcomposer.org/) installed on your machine.

### Installation Steps

1. **Clone the Repository**
   Place the project folder into your local server's root directory (e.g., `htdocs` for XAMPP or `www` for WAMP).

2. **Install Dependencies**
   Open your terminal, navigate to the project directory, and run the following command to install PHPMailer:
   ```bash
   composer install
   Database Setup

Create a new MySQL database (e.g., password_manager).

Create the users and passwords tables based on the required schema:

users: Email (Primary Key), Name, Password (varchar), Verified (boolean), Secret (varchar).

passwords: Email (Foreign Key), AccountEmail, Password (encrypted varchar), Phone, Description.

Update your connection details in Setup/Connection.php.

Configure Email Settings (SMTP)

Open send_mail.php.

Security Warning: Do not use your primary account password. Generate an App Password from your Google Account settings.

Update the $mail->Username and $mail->Password variables with your email and App Password.

Launch the Application
Start your Apache and MySQL modules, then navigate to http://localhost/your_project_folder/index.php in your web browser. You will be redirected to the login screen.
