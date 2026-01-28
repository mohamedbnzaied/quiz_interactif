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

$answers = $_SESSION['answers'] ?? [];
$score = 0;

for ($i = 0; $i < count($questions); $i++) {
    if (isset($answers[$i]) && $answers[$i] == $questions[$i]["correct"]) {
        $score++;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Résultat du Quiz</title>
</head>
<body>
    <h1>Résultat</h1>
    <p>Score : <?= $score ?> / <?= count($questions) ?></p>

    <h2>Réponses détaillées :</h2>
    <ol>
    <?php foreach ($questions as $i => $q): ?>
        <li>
            <?= $q["question"] ?><br>
            Votre réponse : <?= $q["answers"][$answers[$i] ?? -1] ?? 'Non répondu' ?><br>
            Bonne réponse : <strong><?= $q["answers"][$q["correct"]] ?></strong><br><br>
        </li>
    <?php endforeach; ?>
    </ol>

    <a href="index.php">Recommencer</a>
    <?php session_destroy(); ?>
</body>
</html>
