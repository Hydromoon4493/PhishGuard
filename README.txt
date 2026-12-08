# 🛡️ PhishGuard
### Machine Learning-Based Phishing URL Detection

PhishGuard is a lightweight web application developed for a CS250 cybersecurity project. It analyzes submitted URLs and identifies potentially malicious or phishing-related links using machine learning classification models.

The application combines PHP, HTML, CSS, and JavaScript to provide a simple, interactive interface for URL analysis. It runs locally through XAMPP and does not require Flask, React, a database, or external APIs.

## 📌 Project Overview

PhishGuard provides a web-based interface for evaluating suspicious URLs using machine learning.

The application:
- Accepts URLs through a browser-based interface.
- Extracts 14 URL-based features for analysis.
- Processes extracted features using trained machine learning models.
- Calculates phishing predictions and associated probabilities.
- Displays the analysis results to the user.

The project includes two model files:
- **Logistic Regression (`lr_model.json`)**
- **K-Nearest Neighbors (`knn_model.json`)**

These models allow the application to demonstrate different machine learning approaches to phishing URL classification.

## 🧰 Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend processing and prediction handling |
| HTML | Web application structure |
| CSS | Interface styling |
| JavaScript | Frontend functionality and interaction |
| Logistic Regression | Machine learning classification |
| K-Nearest Neighbors (KNN) | Machine learning classification |
| JSON | Storage of exported model parameters |
| XAMPP | Local Apache web server |

## 📁 Project Structure

```text
PhishGuard/
│
├── app.js             # Frontend JavaScript functionality
├── demo-urls.md       # Example URLs for testing and demonstrations
├── index.php          # Main application interface
├── knn_model.json     # Exported KNN model parameters
├── lr_model.json      # Exported Logistic Regression parameters
├── predict.php        # Backend URL analysis and prediction logic
├── README.txt         # Project documentation
└── style.css          # Application styling
```

## ⚙️ Installation and Setup

### Prerequisites

Before running PhishGuard, ensure you have:

- Windows
- [XAMPP](https://www.apachefriends.org/) installed
- Apache enabled through the XAMPP Control Panel
- A modern web browser

### 1. Clone the Repository

Open PowerShell and navigate to your XAMPP `htdocs` directory:

```powershell
cd C:\xampp\htdocs
```

Clone the repository:

```powershell
git clone https://github.com/YOUR-USERNAME/PhishGuard.git
```

Alternatively, download the repository as a ZIP file and extract it into `htdocs`.

### 2. Verify Project Files

Ensure the project is located at:

```text
C:\xampp\htdocs\PhishGuard\
```

Verify that both model files are present:

- `lr_model.json`
- `knn_model.json`

The application requires these files to perform its machine learning predictions.

### 3. Start XAMPP

1. Open the XAMPP Control Panel.
2. Find Apache.
3. Click **Start**.
4. Wait until Apache indicates that it is running.

No MySQL service is required.

### 4. Launch PhishGuard

Open your browser and navigate to:

```text
http://localhost/PhishGuard/
```

The PhishGuard interface should now be available.

## 🧪 Testing and Demonstration

PhishGuard includes a collection of sample URLs in `demo-urls.md` that can be used during testing and presentations.

To demonstrate the application:

1. Launch PhishGuard in your browser.
2. Enter a URL into the input field.
3. Submit the URL for analysis.
4. Allow the backend to extract and process its URL-based features.
5. Review the resulting classification and probability.
6. Compare the results produced by the available machine learning models, if supported by the interface.

## 🤖 Machine Learning Models

PhishGuard includes two machine learning models:

### Logistic Regression (LR)

A supervised classification algorithm that estimates the likelihood that a submitted URL belongs to the phishing class.

Model file: `lr_model.json`

### K-Nearest Neighbors (KNN)

A supervised classification algorithm that evaluates a URL based on its similarity to previously observed examples.

Model file: `knn_model.json`

Both models are integrated into the PHP application through their exported JSON parameters.

## 🛠️ Troubleshooting

| Issue | Possible Solution |
|---|---|
| Application does not load | Ensure Apache is running and the project is inside `htdocs`. |
| Prediction fails | Verify that both model JSON files exist in the project directory. |
| Model file cannot be read | Check the JSON file format and PHP file permissions. |
| Blank page or PHP error | Review the Apache error log in XAMPP. |
| JavaScript functionality is not working | Check the browser developer console for JavaScript errors. |
| Incorrect predictions | Verify model parameters, feature extraction, and preprocessing consistency. |

## ⚠️ Limitations and Disclaimer

PhishGuard is an educational cybersecurity project intended to demonstrate machine learning applications in phishing URL detection.

- Predictions are based on extracted URL features.
- URL-based analysis alone cannot guarantee that a website is safe or malicious.
- Model predictions are estimates and should not be treated as verified security ratings.
- The application is not a replacement for professional cybersecurity tools.
- Avoid submitting private, confidential, or sensitive URLs.

## 🎯 Project Objective

The objective of PhishGuard is to demonstrate how machine learning techniques can be integrated into a lightweight web application to assist in identifying potentially malicious URLs.

By combining Logistic Regression, K-Nearest Neighbors, and PHP-based web development, this project explores practical applications of supervised machine learning in cybersecurity.
