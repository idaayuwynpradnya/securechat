# SecureChat

SecureChat is a learning-oriented chat application that demonstrates **End-to-End Encryption (E2EE)** using a hybrid **RSA + AES-256** approach. Alongside real-time messaging, it includes an **Encryption Visualizer**, a **Key Visualizer**, and a live **Encryption Log** so the cryptographic process can be observed step by step rather than treated as a black box.

> Built as an educational simulation of secure messaging and modern cryptography — not intended for production use.

## Features

- **Hybrid encryption** — messages and file attachments are encrypted with AES-256-CBC before they touch the database
- **Message inspector** — reveal the plaintext, ciphertext, AES key, and IV behind any message
- **Eavesdropper mode** — toggle a simulated attacker's view to see only ciphertext, with plaintext blurred out
-**Live encryption log** — a running feed of encrypt/decrypt/key events as they happen
- **Encryption Visualizer** — encrypt any text live and watch it become an AES-256 ciphertext step by step
- **Key Visualizer** — generate a real RSA key pair and see how a public key encrypts while only the private key can decrypt
- **Encrypted media** — images and video attachments are encrypted the same way as text
- **Typing indicators & read receipts**
- **Profile settings** — display name and avatar upload
- A clean, distraction-free interface

## Tech stack

- **Backend:** PHP + MySQLi
- **Database:** MySQL / MariaDB
- **Frontend:** Vanilla HTML, CSS, and JavaScript (no build step)

## Getting started

### Requirements

- PHP 7.4+
- MySQL or MariaDB
- A local server stack such as XAMPP, WAMP, Laragon, or MAMP

### Setup

1. Clone the repository into your server's document root:
   ```bash
   git clone https://github.com/idaayuwynpradnya/securechat.git
   ```
2. Create a database named `securechat` and import the schema:
   ```bash
   mysql -u root -p securechat < securechat.sql
   ```
3. Update the database credentials in `koneksi.php` if needed (defaults to `localhost` / `root` / no password):
   ```php
   $conn = new mysqli("localhost", "root", "", "securechat");
   ```
4. Create an `uploads/` folder in the project root for profile photos (created automatically on first upload if the directory is writable):
   ```bash
   mkdir uploads && chmod 755 uploads
   ```
5. Start your server and open `login.php` in the browser, e.g.:
   ```
   http://localhost/securechat/login.php
   ```
6. Register a couple of accounts to start chatting between them.

## Project structure

```
├── login.php           # Sign-in page
├── register.php        # Account creation
├── dashboard.php        # Landing view after login (contact list + E2E overview)
├── chat.php             # Main chat interface
├── load_chat.php        # AJAX endpoint that renders the message thread
├── send.php             # Encrypts and stores an outgoing message/file
├── enc_visualizer.php    # Interactive AES-256 encrypt/decrypt walkthrough
├── key_visualizer.php    # Generates an RSA key pair and demos public/private key encryption
├── enc_log.php           # Log of every encrypted message you've sent or received
├── settings.php         # Profile (display name + avatar) editor
├── typing.php            # Reports typing state
├── check_typing.php      # Polled to show "typing..." indicator
├── stop_typing.php       # Clears typing state
├── logout.php            # Ends the session
├── koneksi.php           # Database connection
├── style.css / login.css # Styling
└── securechat.sql        # Database schema
```

## How the encryption works

1. A unique 256-bit AES key is generated for every message.
2. The message (and any attached file) is encrypted with `AES-256-CBC` using that key before it is stored.
3. The server only ever stores ciphertext — it never sees the plaintext.
4. On the recipient's side, the same key is used to decrypt the message back into readable text.
5. The **message inspector** and **Eavesdropper mode** let you observe this process directly instead of just taking it on faith.

## Disclaimer

This project is a **teaching tool**, not a production-grade secure messenger. Notably, the AES key and initialization vector are currently stored/derived in ways that are convenient for demonstration rather than for real-world security guarantees. Do not use it to transmit sensitive information.

## License

Released under the [MIT License](LICENSE).
