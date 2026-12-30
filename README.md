🛍️ AI-Powered E-Commerce Website

An intelligent and modern e-commerce web application integrated with Google's Gemini AI. The platform combines essential online shopping functionalities with an AI-powered shopping assistant to help users discover products, understand product features, compare items, and receive personalized recommendations.

🚀 Project Overview

The AI-Powered E-Commerce Website is designed to demonstrate how Generative AI can enhance the online shopping experience.

The application provides a simple shopping interface with product browsing, searching, cart management, dummy checkout, and an AI shopping assistant.

The AI assistant uses product information provided by the backend to generate relevant responses and recommendations.

✨ Key Features
🛒 E-Commerce Features
Responsive e-commerce homepage.
Product listing and product details.
Product search and category filtering.
Add-to-cart functionality.
Update and remove cart items.
Automatic cart total calculation.
Dummy checkout process.
JSON-based product dataset.
🤖 AI-Powered Features
Gemini-powered shopping assistant.
AI product recommendations.
Product feature explanations.
Product comparisons.
Budget-based product suggestions.
Context-aware shopping conversations.
🔐 Security & AI Cost Management
Gemini API key stored securely on the backend.
No direct frontend-to-Gemini API communication.
Configurable input and output token limits.
API request rate limiting.
Input validation and sanitization.
AI-generated product ID verification.
Controlled error handling.
Secure environment configuration.
Protection against sensitive credential exposure.
🧰 Technology Stack
Component	Technology
Frontend	HTML5
Styling	CSS3
Frontend Logic	Vanilla JavaScript
Backend	Laravel / PHP
AI Model	Google Gemini 3.1 Flash-Lite
Product Data	Dummy JSON
API Communication	Fetch API
AI Integration	Gemini API
Configuration	Laravel Environment Variables
🏗️ Application Architecture
text
                 CUSTOMER
                    |
                    v
             FRONTEND WEBSITE
              HTML / CSS / JS
                    |
                    v
              LARAVEL BACKEND
                    |
          +---------+---------+
          |         |         |
          v         v         v
       Product     Cart     Checkout
       Service    Service    Service
          |
          v
      PRODUCT JSON
          |
          |
          v
       AI CONTROLLER
          |
          v
      GEMINI SERVICE
          |
          v
    GEMINI FLASH-LITE
          |
          v
    RESPONSE VALIDATION
          |
          v
       FRONTEND UI

📂 Project Structure

The planned application structure:

text
AI-Ecommerce/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── ProductController.php
│   │   │   ├── CartController.php
│   │   │   └── AIChatController.php
│   │   │
│   │   └── Requests/
│   │       └── AIChatRequest.php
│   │
│   └── Services/
│       ├── GeminiService.php
│       ├── ProductService.php
│       └── ProductRecommendationService.php
│
├── config/
│   └── services.php
│
├── resources/
│   ├── data/
│   │   └── products.json
│   │
│   └── views/
│
├── public/
│   ├── css/
│   │   └── style.css
│   │
│   └── js/
│       ├── app.js
│       └── ai-chat.js
│
├── routes/
│   ├── api.php
│   └── web.php
│
├── tests/
│
├── .env.example
├── .gitignore
└── README.md


Note: The structure may vary depending on the final implementation.

⚙️ Installation & Setup
1. Clone the Repository
bash
git clone https://github.com/pradnyashindhe06/project.git

2. Navigate to the Project
bash
cd project

3. Install Dependencies
bash
composer install

4. Configure Environment

Copy the example environment file:

bash
cp .env.example .env


For Windows PowerShell:

powershell
Copy-Item .env.example .env


Generate the Laravel application key:

bash
php artisan key:generate

5. Configure Gemini API

Add your Gemini API credentials to your local .env file:

env
GEMINI_API_KEY=your_actual_gemini_api_key
GEMINI_MODEL=gemini-3.1-flash-lite


Get your API key from:

https://aistudio.google.com/apikey

Never upload your actual .env file or API credentials to GitHub.

6. Start the Laravel Server
bash
php artisan serve


Open the application at:

http://127.0.0.1:8000

🔌 API Endpoints
Method	Endpoint	Description
GET	/api/products	Get all products
GET	/api/products/{id}	Get product details
GET	/api/products/search	Search products
POST	/api/ai/chat	AI shopping assistant
POST	/api/ai/recommendations	AI recommendations
POST	/api/cart/add	Add product to cart
GET	/api/cart	Get cart
POST	/api/cart/update	Update cart
POST	/api/checkout	Dummy checkout
🧠 AI Safety & Reliability

The application follows several AI safety principles:

AI responses are grounded in backend-provided product information.
AI cannot create or modify actual product prices.
Product recommendations are validated against the product dataset.
Unknown product information is handled with a controlled fallback.
User input is treated as untrusted data.
AI-generated responses are validated before displaying recommendations.
API usage is restricted through configurable limits.
Sensitive credentials remain on the backend.

If verified product information is unavailable, the assistant responds:

"I don't have enough verified product information to answer that."

💰 AI Usage Management

Initial configurable limits:

Parameter	Limit
Maximum input tokens	4,000
Maximum output tokens	500
Maximum message length	1,500 characters
Conversation history	6 messages
Requests per minute	10
Requests per day	100
Automatic retries	1

Actual token consumption should be monitored through the Gemini API usage metadata where supported.

🧪 Testing

Run Laravel tests:

bash
php artisan test


Testing should cover:

Product listing and search.
Cart operations.
Checkout validation.
Gemini API integration.
Invalid AI responses.
Product ID verification.
Request rate limiting.
Missing API credentials.
AI service failure handling.

Use mocked AI responses for automated tests to avoid unnecessary API costs.

🔮 Future Enhancements
MySQL database integration.
User registration and authentication.
Admin dashboard.
Real payment gateway integration.
Order tracking.
Product inventory management.
Persistent shopping carts.
Advanced AI product recommendations.
Personalized shopping experiences.
Product review and rating system.
🔒 Security Notice

This project uses environment-based configuration for sensitive credentials.

Never commit:

.env files.
Gemini API keys.
Google Cloud service account credentials.
Private keys or passwords.

Use .env.example with placeholder values only.

👨‍💻 Project Information

Project Name: AI-Powered E-Commerce Website

Category: Full-Stack Web Development / Artificial Intelligence

Backend: Laravel & PHP

Frontend: HTML, CSS & JavaScript

AI Model: Google Gemini 3.1 Flash-Lite

Data Source: Dummy JSON Dataset

⭐ If you find this project useful, consider giving the repository a star!
