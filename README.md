# Simple PHP MVC Example

## Overview
- Beginner-friendly MVC with PDO and MySQL
- Router, base controller, models, and views

## Run
- `cd /mvc-example`
- `php -S localhost:8000 -t public`
- Open `http://localhost:8000`

## Routes
- `GET /` -> Home
- `GET /students` -> List students
- `GET /students/add` -> Add form
- `POST /students` -> Save student
- `GET /student?id=1` -> Single student

## How MVC Works (Detailed)
1) Request enters the app
- The browser calls a URL like `/students`
- The web server points all requests to `public/index.php`

2) The router finds the right controller
- `public/index.php` creates a `Router`
- It registers routes like `/students`
- `Router::dispatch()` matches the URL and HTTP method
- If no match, it shows 404

3) The controller runs the action
- Example: `HomeController::students()`
- The controller decides what data is needed
- It calls a model to read/write the database

4) The model talks to the database
- Example: `Student::all()` or `Student::create()`
- The model uses PDO to run SQL queries
- It returns arrays of data to the controller

5) The view renders HTML
- The controller calls `$this->render('students', ['students' => $students])`
- `BaseController::render()` loads a view file
- The view prints HTML and uses the data passed in

Flow example: List students
- Browser: `GET /students`
- Router: maps to `HomeController::students`
- Controller: calls `Student::all()`
- Model: runs `SELECT * FROM students`
- View: `app/views/students.php` renders the list

Flow example: Add a student
- Browser: `GET /students/add` shows the form
- Browser: `POST /students` submits the form
- Controller: `storeStudent()` reads `$_POST`
- Model: `Student::create()` inserts into MySQL
- Controller: redirects back to `/students`

## Database
- Create a database named `mvc_example`
- Update username/password in `config/config.php` if needed

## Project Structure
- `app/core`: Router, BaseController, Database
- `app/controllers`: Controllers
- `app/models`: Models
- `app/views`: Views
- `public/index.php`: Front controller
- `config/config.php`: DB config
