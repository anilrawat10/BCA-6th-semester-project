def generate_recommendations(
    attendance,
    assignment,
    exam,
    previous_result=0
):

    attendance = float(attendance)
    assignment = float(assignment)
    exam = float(exam)
    previous_result = float(previous_result)


    recommendations = []


    # -----------------------------------------------------
    # Attendance
    # -----------------------------------------------------

    if attendance < 60:

        recommendations.append({
            "type": "attendance",
            "priority": "high",
            "message":
                "Attendance is below 60%. "
                "Attend classes regularly and "
                "discuss attendance concerns "
                "with your teacher."
        })

    elif attendance < 75:

        recommendations.append({
            "type": "attendance",
            "priority": "medium",
            "message":
                "Attendance is below the recommended "
                "75% level. Try to attend upcoming "
                "classes consistently."
        })


    # -----------------------------------------------------
    # Assignment
    # -----------------------------------------------------

    if assignment < 50:

        recommendations.append({
            "type": "assignment",
            "priority": "high",
            "message":
                "Assignment completion is low. "
                "Focus on completing pending "
                "assignments before their deadlines."
        })

    elif assignment < 75:

        recommendations.append({
            "type": "assignment",
            "priority": "medium",
            "message":
                "Try to improve assignment completion "
                "and submit work on time."
        })


    # -----------------------------------------------------
    # Exam
    # -----------------------------------------------------

    if exam < 40:

        recommendations.append({
            "type": "exam",
            "priority": "high",
            "message":
                "Exam performance needs attention. "
                "Create a regular revision schedule "
                "and seek help for difficult topics."
        })

    elif exam < 60:

        recommendations.append({
            "type": "exam",
            "priority": "medium",
            "message":
                "Consider increasing your revision "
                "time and practicing previous questions."
        })


    # -----------------------------------------------------
    # Previous result
    # -----------------------------------------------------

    if previous_result > 0:

        if exam < previous_result:

            recommendations.append({
                "type": "performance",
                "priority": "medium",
                "message":
                    "Current exam performance is below "
                    "the previous result. Review difficult "
                    "topics and adjust your study plan."
            })

        elif exam > previous_result:

            recommendations.append({
                "type": "performance",
                "priority": "low",
                "message":
                    "Your current exam performance has "
                    "improved compared with the previous "
                    "result. Continue your current study habits."
            })


    # -----------------------------------------------------
    # General recommendation
    # -----------------------------------------------------

    if not recommendations:

        recommendations.append({
            "type": "general",
            "priority": "low",
            "message":
                "Your current academic indicators are "
                "within the expected range. Keep "
                "maintaining consistent study habits."
        })


    return recommendations

def attendance_risk(attendance):
    """
    Determine attendance risk level.
    """

    attendance = float(attendance)

    if attendance >= 75:
        return {
            "level": "normal",
            "message":
                "Attendance is within the "
                "recommended range."
        }

    if attendance >= 60:
        return {
            "level": "warning",
            "message":
                "Attendance is below the "
                "recommended 75% level."
        }

    return {
        "level": "high",
        "message":
            "Attendance is critically low "
            "and requires immediate attention."
    }


def generate_recommendations(
    attendance,
    assignment,
    exam,
    previous_result=0
):

    attendance = float(attendance)
    assignment = float(assignment)
    exam = float(exam)
    previous_result = float(previous_result)

    recommendations = []


    # =====================================================
    # ATTENDANCE
    # =====================================================

    if attendance < 60:

        recommendations.append({

            "type": "attendance",

            "priority": "high",

            "title":
                "Improve Attendance",

            "message":
                "Your attendance is below 60%. "
                "Attend classes regularly and "
                "contact your teacher if you "
                "have attendance difficulties."

        })

    elif attendance < 75:

        recommendations.append({

            "type": "attendance",

            "priority": "medium",

            "title":
                "Attendance Needs Improvement",

            "message":
                "Your attendance is below 75%. "
                "Try to attend upcoming classes "
                "consistently."

        })


    # =====================================================
    # ASSIGNMENTS
    # =====================================================

    if assignment < 50:

        recommendations.append({

            "type": "assignment",

            "priority": "high",

            "title":
                "Complete Pending Assignments",

            "message":
                "Assignment completion is below 50%. "
                "Focus on completing pending "
                "assignments and meeting deadlines."

        })

    elif assignment < 75:

        recommendations.append({

            "type": "assignment",

            "priority": "medium",

            "title":
                "Improve Assignment Completion",

            "message":
                "Try to submit assignments on time "
                "and improve your overall completion rate."

        })


    # =====================================================
    # EXAM PERFORMANCE
    # =====================================================

    if exam < 40:

        recommendations.append({

            "type": "exam",

            "priority": "high",

            "title":
                "Improve Exam Preparation",

            "message":
                "Exam performance is below 40%. "
                "Create a regular revision schedule "
                "and seek help with difficult topics."

        })

    elif exam < 60:

        recommendations.append({

            "type": "exam",

            "priority": "medium",

            "title":
                "Increase Revision",

            "message":
                "Increase revision time and "
                "practice questions from difficult "
                "subjects."

        })


    # =====================================================
    # PREVIOUS PERFORMANCE
    # =====================================================

    if previous_result > 0:

        if exam < previous_result:

            recommendations.append({

                "type": "performance",

                "priority": "medium",

                "title":
                    "Performance Has Decreased",

                "message":
                    "Current exam performance is below "
                    "the previous result. Review difficult "
                    "topics and adjust your study plan."

            })

        elif exam > previous_result:

            recommendations.append({

                "type": "performance",

                "priority": "low",

                "title":
                    "Performance Improvement",

                "message":
                    "Your current exam performance has "
                    "improved compared with the previous "
                    "result. Continue your current study habits."

            })


    # =====================================================
    # GOOD PERFORMANCE
    # =====================================================

    if not recommendations:

        recommendations.append({

            "type": "general",

            "priority": "low",

            "title":
                "Keep Up the Good Work",

            "message":
                "Your academic indicators are within "
                "the expected range. Continue maintaining "
                "consistent study habits."

        })


    return recommendations