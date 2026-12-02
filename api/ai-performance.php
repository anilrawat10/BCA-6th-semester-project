/**
 * Get student's latest AI prediction.
 */
function get_latest_ai_prediction(
    PDO $pdo,
    int $student_id
): ?array {

    $stmt = $pdo->prepare("
        SELECT *

        FROM ai_predictions

        WHERE student_id = :student_id

        ORDER BY
            prediction_date DESC,
            id DESC

        LIMIT 1
    ");

    $stmt->execute([
        'student_id' => $student_id
    ]);

    $result = $stmt->fetch();

    return $result ?: null;
}