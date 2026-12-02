def chatbot_response(
    message,
    student_context=None
):

    message = (
        message or ""
    ).strip().lower()


    if not message:

        return (
            "Please enter a question."
        )


    student_context = (
        student_context or {}
    )


    name = student_context.get(
        "name",
        "Student"
    )


    # -----------------------------------------------------
    # Basic academic questions
    # -----------------------------------------------------

    if "attendance" in message:

        attendance = student_context.get(
            "attendance"
        )

        if attendance is not None:

            return (
                f"{name}, your current "
                f"attendance is {attendance}%."
            )

        return (
            "Your attendance information "
            "is not currently available."
        )


    if (
        "fee" in message
        or "fees" in message
        or "payment" in message
    ):

        pending = student_context.get(
            "pending_fee"
        )

        if pending is not None:

            return (
                f"Your current outstanding fee "
                f"is Rs. {pending:.2f}."
            )

        return (
            "Your fee information is "
            "not currently available."
        )


    if (
        "result" in message
        or "marks" in message
    ):

        result = student_context.get(
            "latest_result"
        )

        if result is not None:

            return (
                f"Your latest result information "
                f"is {result}."
            )

        return (
            "Your latest result information "
            "is not currently available."
        )


    # -----------------------------------------------------
    # General response
    # -----------------------------------------------------

    return (
        "I can help with your attendance, "
        "fees, results, assignments and "
        "academic recommendations."
    )

    def chatbot_response(
    message,
    student_context=None
):
    """
    Generate a response using only the
    authorized student context supplied
    by the PHP application.
    """

    message = (
        message or ""
    ).strip().lower()

    student_context = (
        student_context or {}
    )

    name = student_context.get(
        "name",
        "Student"
    )


    if not message:

        return (
            "Please enter a question."
        )


    # =====================================================
    # ATTENDANCE
    # =====================================================

    if (
        "attendance" in message
        or "present" in message
        or "absent" in message
    ):

        attendance = (
            student_context.get(
                "attendance"
            )
        )

        if attendance is not None:

            if attendance < 60:

                advice = (
                    "Your attendance is below "
                    "60%, so regular attendance "
                    "should be a priority."
                )

            elif attendance < 75:

                advice = (
                    "Your attendance is below "
                    "the recommended 75% level. "
                    "Try to attend upcoming classes "
                    "consistently."
                )

            else:

                advice = (
                    "Your attendance is within "
                    "the recommended range."
                )


            return (
                f"{name}, your current attendance "
                f"is {attendance:.2f}%. "
                f"{advice}"
            )


        return (
            "Your attendance information "
            "is not currently available."
        )


    # =====================================================
    # FEES
    # =====================================================

    if (
        "fee" in message
        or "fees" in message
        or "payment" in message
        or "due" in message
        or "pending" in message
    ):

        pending_fee = (
            student_context.get(
                "pending_fee"
            )
        )

        if pending_fee is not None:

            return (
                f"{name}, your current "
                f"outstanding fee is "
                f"Rs. {pending_fee:.2f}."
            )

        return (
            "Your fee information "
            "is not currently available."
        )


    # =====================================================
    # RESULTS
    # =====================================================

    if (
        "result" in message
        or "marks" in message
        or "grade" in message
        or "percentage" in message
    ):

        result = (
            student_context.get(
                "latest_result"
            )
        )

        if result is not None:

            return (
                f"{name}, your latest result "
                f"information is {result}."
            )

        return (
            "Your latest result information "
            "is not currently available."
        )


    # =====================================================
    # ASSIGNMENTS
    # =====================================================

    if (
        "assignment" in message
        or "homework" in message
        or "submission" in message
    ):

        assignment = (
            student_context.get(
                "assignment_percentage"
            )
        )

        if assignment is not None:

            return (
                f"{name}, your assignment "
                f"completion is "
                f"{assignment:.2f}%."
            )

        return (
            "Your assignment information "
            "is not currently available."
        )


    # =====================================================
    # PERFORMANCE
    # =====================================================

    if (
        "performance" in message
        or "how am i doing" in message
        or "academic" in message
    ):

        prediction = (
            student_context.get(
                "prediction"
            )
        )

        score = (
            student_context.get(
                "performance_score"
            )
        )

        if prediction is not None:

            if score is not None:

                return (
                    f"{name}, your current "
                    f"AI performance prediction "
                    f"is {prediction} with an "
                    f"estimated score of "
                    f"{score:.2f}%."
                )

            return (
                f"{name}, your current AI "
                f"performance prediction is "
                f"{prediction}."
            )

        return (
            "Your AI performance prediction "
            "is not currently available."
        )


    # =====================================================
    # STUDY ADVICE
    # =====================================================

    if (
        "study" in message
        or "advice" in message
        or "improve" in message
        or "recommend" in message
    ):

        recommendations = (
            student_context.get(
                "recommendations",
                []
            )
        )

        if recommendations:

            first =
                recommendations[0]

            return (
                f"{name}, one recommendation "
                f"for you is: {first}"
            )

        return (
            "Maintain regular attendance, "
            "complete assignments on time, "
            "and revise difficult topics "
            "regularly."
        )


    # =====================================================
    # GENERAL
    # =====================================================

    return (
        "I can help you with your attendance, "
        "fees, results, assignments, "
        "performance and academic guidance."
    )