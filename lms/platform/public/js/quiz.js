/**
 * Netcode Academy — Interactive Quiz Engine
 * Manages question navigation, answer storage, submission, and results display.
 * Requires QUIZ object defined by module.php and APP from app.js
 */
'use strict';

// State
let currentQ  = 0;
const answers = {}; // { question_id: { option_id, answer } }

/* ============================================================
   START QUIZ
============================================================ */
function startQuiz() {
  document.getElementById('quiz-screen-intro').classList.add('quiz-screen--hidden');
  document.getElementById('quiz-screen-questions').classList.remove('quiz-screen--hidden');
  renderQuestion(0);
}

/* ============================================================
   RENDER QUESTION
============================================================ */
function renderQuestion(index) {
  const q   = QUIZ.questions[index];
  const area = document.getElementById('quiz-question-area');
  if (!q || !area) return;

  // Update counter + progress bar
  document.getElementById('q-current').textContent = index + 1;
  const pct = ((index + 1) / QUIZ.questions.length) * 100;
  document.getElementById('quiz-progress-fill').style.width = pct + '%';

  // Nav buttons
  document.getElementById('btn-prev').disabled = index === 0;
  const isLast = index === QUIZ.questions.length - 1;
  document.getElementById('btn-next').classList.toggle('btn--hidden', isLast);
  document.getElementById('btn-submit').classList.toggle('btn--hidden', !isLast);

  // Already answered?
  const saved = answers[q.id] || {};

  let html = `<div class="quiz-question" data-id="${q.id}" data-type="${q.type}">`;

  // Optional audio
  if (q.audio) {
    html += `<audio class="quiz-audio" controls src="${escHtml(q.audio)}"></audio>`;
  }

  // Question text
  html += `<p class="quiz-question__text">${escHtml(q.text)}</p>`;

  // Render by type
  if (q.type === 'multiple_choice' && q.options.length) {
    html += '<div class="quiz-options">';
    q.options.forEach(opt => {
      const selected = saved.option_id === opt.id;
      html += `
        <label class="quiz-option ${selected ? 'quiz-option--selected' : ''}" data-opt="${opt.id}">
          <input type="radio" name="q${q.id}" value="${opt.id}"
                 ${selected ? 'checked' : ''}
                 onchange="saveAnswer(${q.id}, 'mc', ${opt.id}, null, this)">
          <span class="quiz-option__dot"></span>
          <span class="quiz-option__text">${escHtml(opt.text)}</span>
        </label>`;
    });
    html += '</div>';

  } else {
    // Fill-blank / transformation / production
    html += `
      <div class="quiz-input-wrap">
        <input class="quiz-input" type="text"
               placeholder="Escribe tu respuesta..."
               value="${escHtml(saved.answer || '')}"
               oninput="saveAnswer(${q.id}, 'text', null, this.value, this)">
      </div>`;
  }

  html += '</div>';
  area.innerHTML = html;
}

/* ============================================================
   SAVE ANSWER
============================================================ */
function saveAnswer(questionId, type, optionId, text, el) {
  if (type === 'mc') {
    answers[questionId] = { option_id: optionId, answer: null };
    // Highlight selected
    document.querySelectorAll(`[data-id="${questionId}"] .quiz-option`)
      .forEach(label => label.classList.remove('quiz-option--selected'));
    el.closest('.quiz-option').classList.add('quiz-option--selected');
  } else {
    answers[questionId] = { option_id: null, answer: text };
  }
}

/* ============================================================
   NAVIGATION
============================================================ */
function quizNext() {
  if (currentQ < QUIZ.questions.length - 1) {
    currentQ++;
    renderQuestion(currentQ);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
}

function quizPrev() {
  if (currentQ > 0) {
    currentQ--;
    renderQuestion(currentQ);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
}

/* ============================================================
   SUBMIT QUIZ
============================================================ */
async function submitQuizForm() {
  const btn = document.getElementById('btn-submit');
  if (!btn) return;

  // Check unanswered
  const unanswered = QUIZ.questions.filter(q => !answers[q.id]);
  if (unanswered.length > 0) {
    const proceed = confirm(
      `Tienes ${unanswered.length} pregunta(s) sin responder. ¿Deseas enviar de todas formas?`
    );
    if (!proceed) return;
  }

  btn.disabled    = true;
  btn.textContent = 'Enviando...';

  const payload = QUIZ.questions.map(q => ({
    question_id: q.id,
    option_id:   answers[q.id]?.option_id ?? null,
    answer:      answers[q.id]?.answer ?? null,
  }));

  try {
    const res  = await fetch('/api/quiz.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        user_id:   APP.userId,
        module_id: QUIZ.moduleId,
        answers:   payload,
      })
    });
    const data = await res.json();
    showResults(data);
  } catch {
    btn.disabled    = false;
    btn.textContent = 'Enviar Quiz ✓';
    alert('Error al enviar. Por favor intenta de nuevo.');
  }
}

/* ============================================================
   SHOW RESULTS
============================================================ */
function showResults(data) {
  document.getElementById('quiz-screen-questions').classList.add('quiz-screen--hidden');
  const screen = document.getElementById('quiz-screen-results');
  screen.classList.remove('quiz-screen--hidden');

  const score    = parseFloat(data.score_pct || 0).toFixed(1);
  const passed   = data.passed;
  const xp       = data.xp_awarded || 0;
  const passScore = QUIZ.passScore;

  // Grade color
  const gradeClass = passed ? 'results-grade--pass' : 'results-grade--fail';
  const emoji       = score >= 95 ? '🏆' : (passed ? '✅' : '❌');

  let reviewHtml = '';
  if (data.results && data.results.length) {
    data.results.forEach((r, i) => {
      const q   = QUIZ.questions.find(q => q.id === r.question_id);
      if (!q) return;
      reviewHtml += `
        <div class="result-item ${r.is_correct ? 'result-item--correct' : 'result-item--wrong'}">
          <div class="result-item__header">
            <span>${r.is_correct ? '✓' : '✗'}</span>
            <span>Pregunta ${i + 1}</span>
            <span>${r.points_earned}/${q.points} pts</span>
          </div>
          <p class="result-item__q">${escHtml(q.text)}</p>
          ${r.explanation ? `<p class="result-item__exp">${escHtml(r.explanation)}</p>` : ''}
        </div>`;
    });
  }

  document.getElementById('quiz-results-content').innerHTML = `
    <div class="quiz-results-header">
      <div class="results-grade ${gradeClass}">
        <span class="results-grade__emoji">${emoji}</span>
        <span class="results-grade__score">${score}%</span>
        <span class="results-grade__status">${passed ? 'Aprobado' : 'No aprobado'}</span>
      </div>
      ${xp > 0 ? `<div class="results-xp"><span class="xp-pill"><span class="xp-pill__icon">✦</span><span class="xp-pill__value">+${xp}</span><span class="xp-pill__label">XP ganados</span></span></div>` : ''}
      <p class="results-message">
        ${passed
          ? (score >= 95 ? '¡Puntuación perfecta! Dominas este módulo.' : `¡Felicitaciones! Superaste el mínimo de ${passScore}%.`)
          : `Necesitas ${passScore}% para aprobar. ¡Sigue practicando!`}
      </p>
      <div class="results-actions">
        <a href="?code=${QUIZ.moduleCode}&tab=results" class="btn btn--ghost">Ver historial</a>
        ${passed
          ? `<a href="dashboard.php" class="btn btn--primary">Volver al Dashboard →</a>`
          : `<button onclick="location.reload()" class="btn btn--primary">Intentar de nuevo</button>`}
      </div>
    </div>
    ${reviewHtml ? `<div class="results-review"><h3>Revisión de respuestas</h3>${reviewHtml}</div>` : ''}
  `;

  // Show XP toast
  if (xp > 0) showXpToast(`+${xp} XP — Quiz ${passed ? 'aprobado' : 'completado'} (${score}%)`);

  window.scrollTo({ top: 0, behavior: 'smooth' });
}

/* ============================================================
   HELPER (also defined in app.js — safe to redefine)
============================================================ */
if (typeof escHtml === 'undefined') {
  var escHtml = str => String(str)
    .replace(/&/g, '&amp;').replace(/</g, '&lt;')
    .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}
