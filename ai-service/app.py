from flask import (
    Flask,
    jsonify,
    request
)

from flask_cors import CORS

from pathlib import Path

from config import (
    AI_API_KEY,
    MODEL_PATH
)

from prediction import (
    predict_performance
)

from recommendation import (
    generate_recommendations
)

from chatbot import (
    chatbot_response
)


# ---------------------------------------------------------
# Flask application
# ---------------------------------------------------------

app = Flask(__name__)

CORS(app)


# ---------------------------------------------------------
# API authentication
# ---------------------------------------------------------

def check_api_key():

    if not AI_API_KEY:
        return True

    provided_key = request.headers.get(
        "X-AI-API-Key",
        ""
    )

    return provided_key == AI_API_KEY


# ---------------------------------------------------------
# Health check
# ---------------------------------------------------------

@app.route(
    "/health",
    methods=["GET"]
)
def health():

    return jsonify({
        "success": True,
        "service": "Gyan Kendra AI Service",
        "status": "running"
    })


# ---------------------------------------------------------
# Performance prediction
# ---------------------------------------------------------

@app.route(
    "/predict-performance",
    methods=["POST"]
)
def predict():

    if not check_api_key():

        return jsonify({
            "success": False,
            "message": "Unauthorized"
        }), 401


    data =
        request.get_json(
            silent=True
        )


    if not isinstance(data, dict):

        return jsonify({
            "success": False,
            "message": "Invalid JSON request."
        }), 400


    try:

        attendance =
            float(
                data.get(
                    "attendance",
                    0
                )
            )

        assignment =
            float(
                data.get(
                    "assignment",
                    0
                )
            )

        exam =
            float(
                data.get(
                    "exam",
                    0
                )
            )

        previous_result =
            float(
                data.get(
                    "previous_result",
                    0
                )
            )


        result =
            predict_performance(

                attendance,

                assignment,

                exam,

                previous_result,

                MODEL_PATH

            )


        return jsonify({

            "success": True,

            "data": result

        })


    except (
        ValueError,
        TypeError
    ):

        return jsonify({

            "success": False,

            "message":
                "Invalid numeric values."

        }), 400


# ---------------------------------------------------------
# Recommendations
# ---------------------------------------------------------

@app.route(
    "/recommend",
    methods=["POST"]
)
def recommend():

    if not check_api_key():

        return jsonify({
            "success": False,
            "message": "Unauthorized"
        }), 401


    data =
        request.get_json(
            silent=True
        )


    if not isinstance(data, dict):

        return jsonify({
            "success": False,
            "message": "Invalid JSON request."
        }), 400


    try:

        recommendations =
            generate_recommendations(

                data.get(
                    "attendance",
                    0
                ),

                data.get(
                    "assignment",
                    0
                ),

                data.get(
                    "exam",
                    0
                ),

                data.get(
                    "previous_result",
                    0
                )

            )


        return jsonify({

            "success": True,

            "data": {
                "recommendations":
                    recommendations
            }

        })


    except (
        ValueError,
        TypeError
    ):

        return jsonify({

            "success": False,

            "message":
                "Invalid input."

        }), 400


# ---------------------------------------------------------
# Chatbot
# ---------------------------------------------------------

@app.route(
    "/chatbot",
    methods=["POST"]
)
def chatbot():

    if not check_api_key():

        return jsonify({
            "success": False,
            "message": "Unauthorized"
        }), 401


    data =
        request.get_json(
            silent=True
        )


    if not isinstance(data, dict):

        return jsonify({
            "success": False,
            "message": "Invalid JSON request."
        }), 400


    message =
        data.get(
            "message",
            ""
        )


    context =
        data.get(
            "student_context",
            {}
        )


    response =
        chatbot_response(
            message,
            context
        )


    return jsonify({

        "success": True,

        "data": {
            "response": response
        }

    })


# ---------------------------------------------------------
# Error handler
# ---------------------------------------------------------

@app.errorhandler(404)
def not_found(error):

    return jsonify({

        "success": False,

        "message":
            "API endpoint not found."

    }), 404


# ---------------------------------------------------------
# Start service
# ---------------------------------------------------------

if __name__ == "__main__":

    from config import (
        AI_HOST,
        AI_PORT
    )

    app.run(

        host=AI_HOST,

        port=AI_PORT,

        debug=False

    )

@app.route(
    "/recommend",
    methods=["POST"]
)
def recommend():

    if not check_api_key():

        return jsonify({
            "success": False,
            "message": "Unauthorized"
        }), 401


    data = request.get_json(
        silent=True
    )


    if not isinstance(data, dict):

        return jsonify({
            "success": False,
            "message": "Invalid JSON request."
        }), 400


    try:

        recommendations = (
            generate_recommendations(

                data.get(
                    "attendance",
                    0
                ),

                data.get(
                    "assignment",
                    0
                ),

                data.get(
                    "exam",
                    0
                ),

                data.get(
                    "previous_result",
                    0
                )

            )
        )


        return jsonify({

            "success": True,

            "data": {

                "recommendations":
                    recommendations

            }

        })


    except (
        ValueError,
        TypeError
    ):

        return jsonify({

            "success": False,

            "message":
                "Invalid input."

        }), 400