import os

from pathlib import Path

from dotenv import load_dotenv


# ---------------------------------------------------------
# Load .env
# ---------------------------------------------------------

BASE_DIR = Path(__file__).resolve().parent

load_dotenv(BASE_DIR / ".env")


# ---------------------------------------------------------
# Server
# ---------------------------------------------------------

AI_HOST = os.getenv(
    "AI_HOST",
    "127.0.0.1"
)

AI_PORT = int(
    os.getenv(
        "AI_PORT",
        "5000"
    )
)


# ---------------------------------------------------------
# API Security
# ---------------------------------------------------------

AI_API_KEY = os.getenv(
    "AI_API_KEY",
    ""
)


# ---------------------------------------------------------
# Model
# ---------------------------------------------------------

MODEL_PATH = BASE_DIR / os.getenv(
    "MODEL_PATH",
    "models/student_performance_model.pkl"
)