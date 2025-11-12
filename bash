git clone [YOUR_REPOSITORY_URL]
    cd simple-url-shortener
    ```

2.  **Install Dependencies:**

    ```bash
    composer install
    ```

3.  **Configure the Application:**

    Modify the `config.php` file to customize the following settings:

    *   `BASE_URL`: The base URL of your application (e.g., `https://yourdomain.com/`).  This is essential for creating correct short URLs.
    *   `DATA_FILE`:  The path to the text file where URL mappings will be stored (e.g., `data/urls.txt`).  Ensure this file is writable by the web server.

4.  **Set up your web server:**

    Configure your web server (e.g., Apache, Nginx) to point to the `public` directory of the project.  For Apache, you might need an `.htaccess` file in the `public` directory to handle URL rewriting (see example below).

5.  **Ensure Write Permissions:**

    The web server user needs write permissions to the `DATA_FILE` (e.g., `data/urls.txt`).  Use `chmod` to set appropriate permissions.

## Usage

1.  Open the application in your web browser (e.g., `https://yourdomain.com/`).

2.  Enter the long URL you want to shorten in the provided form.

3.  Optionally, enter a custom short code.  If the short code is already in use, you'll be prompted to choose another.

4.  Click the "Shorten URL" button.

5.  The application will generate a short URL that you can copy and share.

6.  Visiting the short URL will redirect you to the original long URL.

## Example `.htaccess` file (for Apache)

Create a `.htaccess` file in the `public` directory with the following content:
