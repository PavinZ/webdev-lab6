# BIC21203 Web Development — Lab 6: Using and Building a REST API

Repository for **Lab #6: Application Programming Interfaces (APIs)**, covering external REST API consumption (Open-Meteo Weather API via JavaScript `fetch()` and PHP `cURL`) and building a full CRUD REST API in PHP and MySQL.

## Student Information
* **Name:** Pavinness A/L Murugaiah
* **Matric Number:** CI250036
* **Course:** Bachelor of Computer Science (Web Technology) with Honours (FSKTM, UTHM)
* **GitHub Repository:** [https://github.com/PavinZ/webdev-lab6](https://github.com/PavinZ/webdev-lab6)

---

## Project Structure

```text
student-api/
├── config.php         # PDO MySQL database connection (school database)
├── students.php       # RESTful API supporting GET (all, by id, by programme), POST, PUT, DELETE
├── weather.html       # Part A3: Client-side Open-Meteo API fetch for Penang coordinates
├── index.html         # Part D3 & D4: Frontend student table + live UTHM weather widget
├── weather_curl.php   # Part D4: Server-side Open-Meteo API integration using PHP cURL
└── README.md          # Project documentation
