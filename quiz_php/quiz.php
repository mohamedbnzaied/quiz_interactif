<?php
session_start();

$questions = [
    [
        "question" => "Quel pays a la plus grande population au monde ?",
        "answers" => ["Inde", "Chine", "États-Unis"],
        "correct" => 0
    ],
    [
        "question" => "Qui a écrit *Les Misérables* ?",
        "answers" => ["Émile Zola", "Gustave Flaubert", "Victor Hugo"],
        "correct" => 2
    ],
    [
        "question" => "Combien y a-t-il de planètes dans le système solaire ?",
        "answers" => ["7", "8", "9"],
        "correct" => 1
    ],
    [
        "question" => "Quelle est la capitale de l'Australie ?",
        "answers" => ["Sydney", "Canberra", "Melbourne"],
        "correct" => 1
    ],
    [
        "question" => "Dans quel pays se trouve la pyramide de Khéops ?",
        "answers" => ["Grèce", "Égypte", "Mexique"],
        "correct" => 1
    ],
    [
        "question" => "Quel est l'organe principal de la respiration ?",
        "answers" => ["Le foie", "Le cœur", "Les poumons"],
        "correct" => 2
    ]
];

$total = count($questions);
$current = isset($_SESSION['current']) ? $_SESSION['current'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['answers'])) {
        $_SESSION['answers'] = [];
    }

    if (isset($_POST['answer'])) {
        $_SESSION['answers'][$current] = $_POST['answer'];
    }

    $_SESSION['current'] = ++$current;

    if ($current >= $total) {
        header("Location: result.php");
        exit();
    }
}

$question = $questions[$current];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Question <?= $current + 1 ?></title>
    <script>
        let timeLeft = 15;
        function countdown() {
            document.getElementById("timer").innerText = timeLeft + "s restantes";
            if (timeLeft <= 0) {
                document.getElementById("quizForm").submit();
            }
            timeLeft--;
        }
        setInterval(countdown, 1000);
    </script>
</head>
<body>
    <h2>Question <?= $current + 1 ?> sur <?= $total ?></h2>
    <p id="timer">15s restantes</p>
    <form id="quizForm" method="post" action="quiz.php">
        <p><?= $question["question"] ?></p>
        <?php foreach ($question["answers"] as $index => $answer): ?>
            <label>
                <input type="radio" name="answer" value="<?= $index ?>" required>
                <?= $answer ?>
            </label><br>
        <?php endforeach; ?>
        <br>
        <button type="submit">Suivant</button>
    </form>
</body>
</html>
