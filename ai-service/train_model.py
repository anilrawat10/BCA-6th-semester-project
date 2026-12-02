from pathlib import Path

import numpy as np

from sklearn.ensemble import RandomForestClassifier

import joblib


BASE_DIR = Path(__file__).resolve().parent

MODEL_DIR = BASE_DIR / "models"

MODEL_DIR.mkdir(
    parents=True,
    exist_ok=True
)


# ---------------------------------------------------------
# Demo training data
# ---------------------------------------------------------

data = np.array([

    # attendance, assignment, exam, previous result, class

    [95, 95, 96, 94, "Excellent"],
    [92, 90, 91, 90, "Excellent"],
    [90, 88, 95, 91, "Excellent"],

    [85, 82, 84, 80, "Good"],
    [80, 78, 82, 79, "Good"],
    [88, 75, 80, 82, "Good"],

    [70, 68, 65, 67, "Average"],
    [65, 70, 60, 64, "Average"],
    [72, 60, 58, 61, "Average"],

    [55, 50, 40, 45, "At Risk"],
    [50, 45, 38, 42, "At Risk"],
    [58, 40, 35, 48, "At Risk"],

])


X = data[:, :4].astype(float)

y = data[:, 4]


# ---------------------------------------------------------
# Train model
# ---------------------------------------------------------

model = RandomForestClassifier(
    n_estimators=100,
    random_state=42
)


model.fit(
    X,
    y
)


# ---------------------------------------------------------
# Save
# ---------------------------------------------------------

model_path =
    MODEL_DIR / "student_performance_model.pkl"


joblib.dump(
    model,
    model_path
)


print(
    "Model trained successfully."
)

print(
    f"Saved to: {model_path}"
)