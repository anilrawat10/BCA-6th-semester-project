from pathlib import Path

import joblib


# ---------------------------------------------------------
# Performance thresholds
# ---------------------------------------------------------

PERFORMANCE_WEIGHTS = {
    "attendance": 0.30,
    "assignment": 0.20,
    "exam": 0.50
}


# ---------------------------------------------------------
# Model loading
# ---------------------------------------------------------

_model = None


def load_model(model_path: Path):
    """
    Load the trained machine-learning model.
    """

    global _model

    if _model is None:

        if not model_path.exists():
            return None

        _model = joblib.load(model_path)

    return _model


# ---------------------------------------------------------
# Rule-based fallback
# ---------------------------------------------------------

def calculate_score(
    attendance,
    assignment,
    exam
):
    """
    Calculate baseline performance score.
    """

    score = (
        float(attendance)
        * PERFORMANCE_WEIGHTS["attendance"]
    )

    score += (
        float(assignment)
        * PERFORMANCE_WEIGHTS["assignment"]
    )

    score += (
        float(exam)
        * PERFORMANCE_WEIGHTS["exam"]
    )

    return round(
        max(0, min(100, score)),
        2
    )


def classify_score(score):

    score = float(score)

    if score >= 90:
        return "Excellent"

    if score >= 75:
        return "Good"

    if score >= 50:
        return "Average"

    return "At Risk"


# ---------------------------------------------------------
# Main prediction
# ---------------------------------------------------------

def predict_performance(
    attendance,
    assignment,
    exam,
    previous_result=0,
    model_path=None
):

    score = calculate_score(
        attendance,
        assignment,
        exam
    )

    prediction = classify_score(score)

    model_used = False


    # -----------------------------------------------------
    # Optional ML model
    # -----------------------------------------------------

    if model_path is not None:

        model = load_model(model_path)

        if model is not None:

            try:

                features = [[
                    float(attendance),
                    float(assignment),
                    float(exam),
                    float(previous_result)
                ]]

                model_prediction = model.predict(
                    features
                )[0]

                prediction = str(
                    model_prediction
                )

                model_used = True

            except Exception:
                # Keep safe baseline prediction
                model_used = False


    return {
        "score": score,
        "prediction": prediction,
        "model_used": model_used
    }