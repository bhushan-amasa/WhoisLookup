# Whois Lookup Tool - Full Stack Application

This is a full-stack application built with Laravel and React that allows users to perform Whois lookups for domain names.  
Users can retrieve either domain registration details or contact information from the Whois XML API.

---

## Project Overview

The application includes:
- A Laravel backend API that connects to the Whois XML API and processes responses.
- A React frontend that allows users to enter a domain name and select the type of lookup (Domain Information or Contact Information).
- Clean and responsive UI built with Bootstrap.

---

## Features

- Lookup domain and contact information using Whois XML API.
- Choose between two data types: Domain Information or Contact Information.
- Display data in a tabular format.
- Handle API errors.
- Configurable API key via environment file.
- Runs locally on port 5000.

---

## Tech Stack

Backend: Laravel 10  
Frontend: React 18  
Styling: Bootstrap  
API: Whois XML API  
HTTP Clients: Laravel HTTP Client and Axios

---

## Folder Structure

```
/project-root
│
├── app/                     # Laravel backend logic
├── routes/api.php           # Backend API routes
├── resources/js/App.jsx     # React frontend
├── public/                  # Public assets and build files
├── .env                     # Environment configuration
└── README.md
```

---

## Environment Configuration

Create a `.env` file in the Laravel project root and add your configuration values.

Example:

```
APP_NAME=WhoisLookup
APP_ENV=local
APP_KEY=base64:GENERATED_KEY
APP_DEBUG=true
APP_URL=http://localhost:5000

WHOIS_API_KEY=your_whois_api_key_here
```

You can get a free Whois API key from https://whoisxmlapi.com.

Do not commit your `.env` file to GitHub.

---

## Installation and Local Setup

Follow the steps below to set up and run this project locally.

### 1. Clone the Repository
```
git clone https://github.com/bhushan-amasa/WhoisLookup.git
cd WhoisLookup
```

### 2. Install PHP Dependencies
```
composer install
```

### 3. Install Node Dependencies
```
npm install
```

### 4. Generate Application Key
```
php artisan key:generate
```
### 5. Build or Run the Frontend

For development (auto-reload mode):
```
npm run dev
```

For production build:
```
npm run build
```

### 6. Start the Laravel Server
```
php artisan serve --port=5000
```

Open your browser and visit:
```
http://localhost:5000
```

---

## API Endpoint

### POST /api/whois

Request Body:
```
{
  "domain": "amazon.com",
  "type": "domain" // or "contact"
}
```

### Domain Information Response Example
```
{
  "domainName": "amazon.com",
  "registrarName": "MarkMonitor Inc.",
  "createdDate": "1994-10-31",
  "expiresDate": "2024-10-31",
  "estimatedDomainAge": "30 years",
  "hostnames": "ns1.p31.dynect.net, ns2.p31.dynect.net..."
}
```

### Contact Information Response Example
```
{
  "registrantName": "Domain Administrator",
  "technicalContactName": "Tech Admin",
  "administrativeContactName": "Admin Contact",
  "contactEmail": "admin@amazon.com"
}
```

---

## Testing the API

You can test using Postman or any REST client.

Example:
```
POST http://localhost:5000/api/whois
```

Request body:
```
{
  "domain": "amazon.com",
  "type": "domain"
}
```

---

## Notes for Reviewers

- Make sure the `.env` file has a valid `WHOIS_API_KEY`.
- Both the frontend (`npm run dev`) and backend (`php artisan serve --port=5000`) need to run simultaneously.
- Application runs entirely on `localhost:5000`.
- No external Whois packages are used. Only Laravel HTTP client and Axios are used for API requests.
- Handles network and API errors gracefully.


---

## Author

Bhushan Amasa  
Shopify & Laravel Full Stack Developer  
Email: amasareddy.work@gmail.com  
LinkedIn: https://www.linkedin.com/in/amasa
