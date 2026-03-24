# Minichat - Simple Web Messaging App 💬

## Project Description
Minichat is a basic functional web application that allows users to send and receive messages in real time. It was built as a project to understand how web communication and databases work together. The app uses a simple layout to focus entirely on the core chat functionality rather than complicated designs. 

## Features
- **User Authentication:** Simple login and registration system.
- **Real-Time Chatting:** Send and receive messages instantly.
- **Unread Messages:** View a count of unread messages from other users.
- **Search Contacts:** Easily search for people by their name in the directory.
- **Message Management:** Edit, delete, and even forward messages to others.
- **File Attachments:** Attach pictures and documents to your messages.
- **Offline Mode:** Displays a warning if your internet connection drops.
- **Simple UI:** A straightforward, functional "college project" style user interface.

## Technologies Used
- **Backend Framework:** PHP (Laravel 11.x)
- **Database:** MySQL
- **Frontend Logic:** Vanilla JavaScript (AJAX for live reloading)
- **Frontend Styling:** HTML5, basic CSS, and Bootstrap-like standard layout

## Project Structure
A brief overview of the main folders:
- `/app` - Contains the Controllers and basic backend logic.
- `/database` - Holds the database migrations for users and messages.
- `/public` - Contains our custom `css/chat.css` and `js/chat.js` files.
- `/resources/views` - Contains the HTML structure for the login, register, and main chat screens.
- `/routes` - Contains `web.php` which handles our page links and API data.

## Installation Steps
Follow these steps to set up the project on your local machine:

1. Clone or download the source code into your computer.
2. Open your terminal in the project folder.
3. Install the required PHP dependencies by running:
   ```bash
   composer install
   ```
4. Copy the environment file and generate a security key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
5. Set up your MySQL database and update the database name in your `.env` file.
6. Run the database migrations (this creates the tables for Users and Messages):
   ```bash
   php artisan migrate
   ```
7. Important: Link the storage folder so you can upload and view file attachments:
   ```bash
   php artisan storage:link
   ```

## How to Run the Project
Because this application is built with Laravel, the frontend and backend are hosted together. To run the application, type this command in your terminal:

```bash
php artisan serve
```
This will start a local server, usually at `http://localhost:8000` or `http://127.0.0.1:8000`.

## How to View Output (IMPORTANT)
To see the chat application working properly, you need to simulate two different people talking to each other.

1. **Step 1:** Open `http://localhost:8000` in **Browser Tab 1** (e.g., normal Google Chrome).
2. **Step 2:** Open a completely separate session in **Browser Tab 2** (Use Incognito Mode or a different browser like Firefox).
3. **Step 3:** Register or Login as entirely different users in each browser. (Example: "User A" in Tab 1, "User B" in Tab 2).
4. **Step 4:** Select the other user's name from the "Directory" tab on the left.
5. **Step 5:** Send messages back and forth! You can test the reading status, message forwarding, editing, and file attachment features between the two screens.

## Screenshots
*(Add screenshots of your application here once running)*
1. Login Screen
2. Main Chat Dashboard
3. Sending a message and attaching a file

## Future Improvements
- **Group Chats:** Allow multiple people to talk in a single chat room.
- **Read Receipts:** Show little checkmarks when a user reads a message.
- **Typing Indicator:** Show "User is typing..." when someone starts entering a message.
- **WebSocket Integration:** Use true Websockets (like Laravel Echo/Pusher) instead of basic AJAX reloading for better performance.

## Author
Developed as a web development project. 
Written by **[Your Name/Student]**
 
