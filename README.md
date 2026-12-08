# 🛡️ PhishGuard
### Machine Learning-Based Phishing URL Detection

PhishGuard is a web-based phishing URL detection application developed for the **CS250 Foundations of AI & Data Science Final Project**.

The application uses machine learning to analyze URLs and identify potentially malicious or phishing-related links. It combines a PHP-based web interface with two trained classification models: **Logistic Regression** and **K-Nearest Neighbors (KNN)**.

The models were developed and evaluated using Python and Jupyter Notebook, then exported into JSON files for integration with the PHP application.

PhishGuard runs locally through XAMPP and does not require Flask, React, a database, or external APIs.

---

## 📌 Project Overview

PhishGuard demonstrates how machine learning can be integrated into a lightweight web application to help identify suspicious URLs.

When a user submits a URL, the application:

1. Accepts the URL through the web interface.
2. Extracts URL-based features for analysis.
3. Processes the extracted features using the selected machine learning model.
4. Calculates a classification and associated phishing probability.
5. Displays the prediction to the user.

The application includes two trained models, allowing different machine learning approaches to be used for phishing URL classification.

## 🧰 Technologies Used

| Technology | Purpose |
|---|---|
| Python | Data processing and model development |
| Jupyter Notebook | Data analysis, training, and evaluation |
| Pandas & NumPy | Dataset processing and feature manipulation |
| Scikit-learn | Machine learning algorithms and preprocessing |
| PHP | Backend processing and predictions |
| HTML | Web application structure |
| CSS | User interface styling |
| JavaScript | Frontend functionality |
| JSON | Exported machine learning model parameters |
| XAMPP / Apache | Local web hosting |

## 📁 Repository Structure

```text
PhishGuard/
│
├── Application/
│   ├── index.php
│   ├── predict.php
│   ├── app.js
│   ├── style.css
│   ├── lr_model.json
│   └── knn_model.json
│
├── MachineLearning/
│   ├── phishing_url_detection_presentation.ipynb
│   ├── phishing_features.csv
│   ├── URL-Phish.csv
│   ├── lr_model.json
│   └── knn_model.json
│
├── Documentation/
│   └── demo-urls.md
│
└── README.md
```

*The MachineLearning directory contains the original datasets, notebook, and exported model files. The Application directory contains the files needed to run the web application.*

## 🤖 Machine Learning Development

The machine learning portion of this project was developed in Jupyter Notebook using two phishing URL datasets.

### Datasets

Two datasets were used during development:

**1. Kaggle – Phishing URLs Dataset with Extracted Features**

- Contains pre-extracted URL features and classification labels.
- Used for initial dataset exploration and analysis.
- Contains a significant imbalance between benign and phishing URLs.

**2. Mendeley – URL-Phish**

- Contains URLs and their corresponding classification labels.
- Used alongside the Kaggle dataset.
- Provides a different distribution of benign and phishing URLs.

Both datasets are located in the `MachineLearning/` directory.

**Dataset Processing and Security**

The datasets used in this project were obtained from publicly available research sources.

During repository preparation, certain dataset records containing AWS pre-signed URL authentication parameters were sanitized to prevent accidental exposure of credential-like information.

The original dataset sources and their attribution have been retained. Only sensitive URL query parameters were removed from affected records. The remaining dataset records and extracted feature columns were preserved.

These adjustments were made solely for repository security and do not represent modifications to the underlying machine learning algorithms.

### Data Processing and Feature Engineering

The notebook explores, cleans, and combines the datasets into a shared dataset.

URL-based features are extracted to provide a consistent feature set for training and evaluation.

The models are trained using the processed URL data rather than relying on external website content.

### Models Developed

**Logistic Regression (LR)**

A supervised classification algorithm that calculates the probability of a URL belonging to the phishing class using learned feature weights.

- Uses 14 URL-based features.
- Includes StandardScaler preprocessing.
- Uses a classification threshold selected during model development.
- Exported as `lr_model.json`.

**K-Nearest Neighbors (KNN)**

A supervised classification algorithm that evaluates URLs based on their similarity to previously observed training examples.

- Uses five URL-based features.
- Uses nine nearest neighbors in the final exported model.
- Exported as `knn_model.json`.

### Model Export and Integration

After training and evaluation, both models are exported from the Jupyter Notebook into JSON format.

These JSON files contain the information required by the PHP application to reproduce the trained models' predictions without running a separate Python server.

The notebook contains the model export code for both classifiers.

## ⚙️ Installation and Setup

### Prerequisites

Before running PhishGuard, ensure you have:

- Windows
- XAMPP installed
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

### 2. Verify the Application Files

Ensure the application files are located inside:

```text
C:\xampp\htdocs\PhishGuard\Application\
```

Both model files must be present:

- `lr_model.json`
- `knn_model.json`

### 3. Start XAMPP

1. Open the XAMPP Control Panel.
2. Locate Apache.
3. Click **Start**.
4. Wait until Apache indicates that it is running.

MySQL is not required.

### 4. Launch PhishGuard

Open your browser and navigate to:

```text
http://localhost/PhishGuard/Application/
```

The PhishGuard interface should now be accessible.

## 🧪 Testing and Demonstration

The `Documentation/demo-urls.md` file contains sample URLs that can be used for testing and presentations.

To demonstrate PhishGuard:

1. Launch the application in your browser.
2. Enter a URL into the input field.
3. Submit the URL for analysis.
4. Allow the backend to extract and process its URL-based features.
5. Review the classification and phishing probability.
6. Compare the results from the available machine learning models, if supported by the interface.

## 🛠️ Troubleshooting

| Issue | Possible Solution |
|---|---|
| Application does not load | Ensure Apache is running and the application is inside `htdocs`. |
| Model file is missing | Verify both JSON model files are in the Application directory. |
| Prediction fails | Check the model JSON files and PHP error logs. |
| Blank page or PHP error | Review the Apache error log through XAMPP. |
| JavaScript functionality is not working | Check the browser developer console for errors. |
| Incorrect predictions | Verify feature extraction, feature ordering, and preprocessing consistency. |
| Notebook cannot locate datasets | Run the notebook with `MachineLearning/` as its working directory. |

## ⚠️ Limitations and Disclaimer

PhishGuard is an educational project designed to demonstrate machine learning applications in cybersecurity.

- Predictions are based on URL-text features.
- URL-based analysis alone cannot guarantee that a website is safe or malicious.
- Model probabilities are estimates, not verified security ratings.
- The application is not a replacement for professional cybersecurity solutions.
- Avoid submitting private, confidential, or sensitive URLs.
