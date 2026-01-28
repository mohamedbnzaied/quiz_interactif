const questions = [
    {
        question: "Quel pays a la plus grande population au monde ?",
        answers:["Inde", "Chine", "Ètats-Unis"],
        correct:0
    },
    {
        question:"Qui a écrit Les Misérables ?",
        answers:["Èmile Zola ", "Gustave Flaubert", "Victor Hugo"],
        correct:2
    },
    {
        question:"Combien y a-t-il de planètes dans le système solaire ?",
        answers:["7", "8", "9"],
        correct:1
    },
    {
        question:"Quelle est la capitale de l'Australie ?",
        answers:["Sydney", "Canberra", "Melbourne"],
        correct:1
    },
    {
        question:"Dans quelle pays se trouve la pyramide de khéops ?",
        answers:["Grèce", "Ègypte", "Mexique"],
        correct:1
    },
    {
        question:"Quel est l'organe principal de la respiration ?",
        answers:["Le foie", "Le coeur", "Les poumons"],
        correct:2
    }
];

let currentQuestion = 0; // Index de la question en cours
let selectedAnswer = null; // Réponse sélectionnée par l'utilisateur
let timer; // Référence du minuteur
let timeLeft = 10; // Temps restant par question
let score = 0; // Score de l'utilisateur

// Références aux éléments HTML
const questionEl = document.getElementById("question");
const answersEl = document.getElementById("answers");
const timerEl = document.getElementById("timer");
const resultEl = document.getElementById("result");
const validateBtn = document.getElementById("validate");
const restartBtn = document.getElementById("restart");

// Démarre ou redémarre le quiz
function startQuiz() {
  currentQuestion = 0;
  score = 0;
  resultEl.textContent = "";
  restartBtn.style.display = "none";
  showQuestion();
}

// Affiche la question et les réponses actuelles
function showQuestion() {
  clearInterval(timer); // Arrête le timer précédent
  timeLeft = 10;
  timerEl.textContent = `Temps restant : ${timeLeft}s`;

  const q = questions[currentQuestion];
  questionEl.textContent = q.question;
  answersEl.innerHTML = "";
  selectedAnswer = null;

  // Crée des boutons pour chaque réponse
  q.answers.forEach((ans, index) => {
    const btn = document.createElement("button");
    btn.textContent = ans;
    btn.onclick = () => {
      selectedAnswer = index;
      // Désélectionne les autres boutons
      [...answersEl.children].forEach(b => b.style.background = "");
      btn.style.background = "#ddd"; // Style du bouton sélectionné
    };
    answersEl.appendChild(btn);
  });

  // Démarre le compte à rebours de 10 secondes
  timer = setInterval(() => {
    timeLeft--;
    timerEl.textContent = `Temps restant : ${timeLeft}s`;
    if (timeLeft <= 0) {
      clearInterval(timer);
      checkAnswer();
    }
  }, 1000);
}

// Vérifie la réponse sélectionnée et affiche un feedback
function checkAnswer() {
  clearInterval(timer);
  const correct = questions[currentQuestion].correct;
  if (selectedAnswer === correct) {
    resultEl.textContent = "Bonne réponse !";
    score++; // Incrémente le score si la réponse est correcte
  } else {
    resultEl.textContent = `Mauvaise réponse ! La bonne réponse était : ${questions[currentQuestion].answers[correct]}`;
  }

  // Passe à la question suivante après un délai
  setTimeout(() => {
    currentQuestion++;
    if (currentQuestion < questions.length) {
      showQuestion();
    } else {
      // Affiche le score final à la fin du quiz
      resultEl.textContent = `Quiz terminé ! Votre score : ${score}/${questions.length}`;
      restartBtn.style.display = "inline";
    }
  }, 2000);
}

// Boutons "Valider" et "Recommencer"
validateBtn.onclick = checkAnswer;
restartBtn.onclick = startQuiz;

// Démarrage initial du quiz
startQuiz();