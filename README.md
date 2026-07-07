# 🤖 DocuAI — Intelligent Document Assistant

> Upload any document and chat with it using Claude AI. Ask questions, get summaries, extract data — all in real time.

![Laravel](https://img.shields.io/badge/Laravel-11-red?logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2-blue?logo=php)
![Claude AI](https://img.shields.io/badge/Anthropic-Claude%20API-blueviolet)
![License](https://img.shields.io/badge/License-MIT-green)
![Status](https://img.shields.io/badge/Status-Live%20Demo-brightgreen)

## 🌐 Live Demo

🔗 **[docuai-demo.railway.app](https://docuai-demo.railway.app)**

> Login: `demo@docuai.app` / `password`  
> Try uploading a PDF contract or invoice and asking questions about it!

## ✨ Features

- 📤 **Upload documents** — PDF, TXT, DOCX (up to 10MB)
- 💬 **AI-powered chat** — powered by **Claude 3 Haiku** (Anthropic)
- 🧠 **Context-aware answers** — AI only uses YOUR document, no hallucinations
- 📝 **One-click summary** — get the key points in 3 seconds
- 🗂️ **Conversation history** — saved per document, pick up where you left off
- 📄 **Export Q&A** — download your chat as a PDF
- 🔐 **Secure** — documents never leave your server; API calls are encrypted

## 🎯 Use Cases

| Sector | Example |
|--------|---------|
| ⚖️ Legal | Analyze a 50-page contract, extract key clauses |
| 💼 Business | Summarize board meeting minutes in 30 seconds |
| 🎓 Education | Q&A on research papers, textbook chapters |
| 🏥 Medical | Parse clinical reports, extract diagnoses |
| 🏛️ Government | Understand administrative procedures from long PDFs |

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 11, PHP 8.2 |
| AI Engine | Anthropic Claude API (claude-3-haiku-20240307) |
| PDF Parsing | smalot/pdfparser |
| DOCX Parsing | phpoffice/phpword |
| Frontend | Tailwind CSS, Alpine.js, Blade |
| Database | MySQL (conversation history) |
| Streaming | Server-Sent Events (SSE) for real-time responses |
| Deployment | Railway.app |

## 🚀 Quick Start

```bash
# Clone the repository
git clone https://github.com/hyppolitedakodo/docuai-assistant.git
cd docuai-assistant

# Install PHP dependencies
composer install

# Install JS dependencies
npm install && npm run build

# Configure environment
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
ANTHROPIC_API_KEY=your_claude_api_key_here
DB_DATABASE=docuai
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# Run migrations
php artisan migrate --seed

# Start the server
php artisan serve
```

Visit `http://localhost:8000` — upload a document and start chatting!

## 🔑 Get Your Claude API Key

1. Go to [console.anthropic.com](https://console.anthropic.com)
2. Create an account (free tier available)
3. Generate an API key
4. Paste it in your `.env` file as `ANTHROPIC_API_KEY`

## 📁 Project Structure

```
app/
├── Http/Controllers/
│   ├── DocumentController.php   # Upload, list, delete docs
│   └── ChatController.php       # AI chat with SSE streaming
├── Models/
│   ├── Document.php
│   └── ChatMessage.php
├── Services/
│   ├── DocumentParserService.php  # PDF/DOCX text extraction
│   └── ClaudeService.php          # Anthropic API wrapper
database/
├── migrations/
│   ├── create_documents_table.php
│   └── create_chat_messages_table.php
resources/views/
├── documents/
│   ├── index.blade.php   # Upload UI
│   └── chat.blade.php    # Chat interface with SSE
```

## 💡 How It Works

```
User uploads PDF
      ↓
PHP extracts text (smalot/pdfparser)
      ↓
Text stored in MySQL (chunked if > 10,000 chars)
      ↓
User asks a question
      ↓
Laravel sends: [System prompt] + [Document context] + [User question] → Claude API
      ↓
Claude streams the answer → Server-Sent Events → Real-time display in browser
```

## 🤝 Available for Freelance

Need AI integrated into your existing app or want a custom document assistant?

- 💼 [Hire me on Upwork](https://www.upwork.com/freelancers/hyppolitedakodo)
- 🎯 [Order on Fiverr](https://www.fiverr.com/hyppolitedakodo)
- 📧 hyppolitedakodo@gmail.com

**Expertise:** Laravel, Python, OpenAI API, Anthropic Claude API, Google Gemini API

## 📄 License

MIT License — free to use and modify.
