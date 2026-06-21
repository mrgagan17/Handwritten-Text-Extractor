# Handwritten-Text-Extractor

A simple AI-powered web application that extracts handwritten and printed text from images using Google's Gemini AI model. This project is available in both **Python (Streamlit)** and **PHP** implementations.

## Features

* Upload image files (JPG, JPEG, PNG)
* Extract handwritten and printed text from images
* Powered by Google Gemini AI
* Simple and user-friendly interface
* Displays extracted text instantly
* Supports multiple image formats
* Available in both Python and PHP versions

## Technologies Used

### Python Version

* Python 3.x
* Streamlit
* Google Generative AI (Gemini API)
* Pillow (PIL)

### PHP Version

* PHP
* HTML5
* CSS3
* cURL
* Google Gemini API

## How It Works

1. Upload an image containing handwritten or printed text.
2. The image is sent to the Gemini AI model.
3. Gemini analyzes the image and extracts the text.
4. The extracted text is displayed exactly as detected.


## Installation

### Python Version

#### 1. Clone the Repository

```bash
git clone https://github.com/your-username/Handwritten-Text-Extractor.git
cd Handwritten-Text-Extractor/Python-Version
```

#### 2. Install Dependencies

```bash
pip install streamlit google-generativeai pillow
```

#### 3. Configure Gemini API Key

Open `app.py` and replace:

```python
GOOGLE_API_KEY = "YOUR_GEMINI_API_KEY"
```

with your Gemini API key.

#### 4. Run the Application

```bash
streamlit run app.py
```

The application will open in your browser.

---

### PHP Version

#### Requirements

* PHP 8.0 or above
* cURL enabled
* Web server (Apache/XAMPP/WAMP)

#### Steps

1. Copy the project folder to your web server directory.
2. Open `index.php`.
3. Replace:

```php
$API_KEY = "YOUR_GEMINI_API_KEY";
```

with your Gemini API key.
4. Start Apache.
5. Open the application in your browser:

```text
http://localhost/project-folder-name
```

## Usage

1. Upload an image containing handwritten or printed text.
2. Click **Extract Text**.
3. Wait for Gemini AI to process the image.
4. View and copy the extracted text.

## Supported File Formats

* JPG
* JPEG
* PNG

## Example Use Cases

* Digitizing handwritten notes
* Extracting text from documents
* Educational projects
* Research and data collection
* Converting image-based text into editable text

## Future Enhancements

* PDF support
* Batch image processing
* Download extracted text as TXT or PDF
* Multi-language text extraction
* Text editing and export features
* Dark mode interface

