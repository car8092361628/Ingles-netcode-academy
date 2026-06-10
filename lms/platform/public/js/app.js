/**
 * Netcode Academy LMS — Frontend JavaScript
 * Handles: XP animations, progress bars, SRS vocab widget, toast notifications
 */

'use strict';

/* ============================================================
   XP BAR ANIMATION
   Animates progress bars from 0 to their target width on load
============================================================ */
function animateProgressBars() {
  const bars = document.querySelectorAll('.progress-bar__fill, .xp-bar__fill');
  bars.forEach(bar => {
    const target = bar.style.width;
    bar.style.width = '0%';
    requestAnimationFrame(() => {
      requestAnimationFrame(() => {
        bar.style.width = target;
      });
    });
  });
}

/* ============================================================
   XP TOAST
   Show a temporary notification when XP is awarded.
   Called via: showXpToast('+150 XP — Quiz completado!')
============================================================ */
function showXpToast(message) {
  const toast = document.getElementById('xp-toast');
  if (!toast) return;
  toast.querySelector('.xp-toast__msg').textContent = message;
  toast.hidden = false;
  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transition = 'opacity .4s ease';
    setTimeout(() => { toast.hidden = true; toast.style.opacity = ''; }, 400);
  }, 3500);
}

/* ============================================================
   VOCABULARY SRS WIDGET
   Fetches due vocabulary cards for the user and shows a mini
   review widget in the sidebar.
============================================================ */
async function loadVocabWidget() {
  const widget = document.getElementById('vocab-widget');
  if (!widget || typeof APP === 'undefined') return;

  try {
    const res  = await fetch(`/api/vocabulary.php?user_id=${APP.userId}&limit=5`);
    const data = await res.json();

    if (!data.success || data.due === 0) {
      widget.innerHTML = `
        <div class="vocab-widget vocab-widget--empty">
          <span class="vocab-widget__icon">✅</span>
          <p>No hay palabras pendientes hoy.</p>
        </div>`;
      return;
    }

    widget.innerHTML = `
      <div class="vocab-widget">
        <p class="vocab-widget__due">${data.due} palabra${data.due !== 1 ? 's' : ''} pendiente${data.due !== 1 ? 's' : ''} hoy</p>
        <div class="vocab-card" id="vocab-card-0" data-index="0">
          <span class="vocab-card__word">${escHtml(data.words[0].word)}</span>
          <button class="btn btn--ghost btn--sm" onclick="revealVocab(0)">Ver traducción</button>
          <div class="vocab-card__answer" id="vocab-answer-0" hidden>
            <span class="vocab-card__translation">${escHtml(data.words[0].translation)}</span>
            <div class="vocab-card__rating">
              <button class="rating-btn rating-btn--fail"  onclick="rateVocab(${data.words[0].id}, 0)">✗ Difícil</button>
              <button class="rating-btn rating-btn--ok"    onclick="rateVocab(${data.words[0].id}, 3)">~ Bien</button>
              <button class="rating-btn rating-btn--good"  onclick="rateVocab(${data.words[0].id}, 5)">✓ Fácil</button>
            </div>
          </div>
        </div>
      </div>`;

    // Store words for cycling
    widget._words = data.words;
    widget._current = 0;

  } catch {
    widget.innerHTML = `<p class="widget__empty">No se pudo cargar el vocabulario.</p>`;
  }
}

function revealVocab(index) {
  const answer = document.getElementById(`vocab-answer-${index}`);
  const btn    = document.querySelector(`#vocab-card-${index} .btn--ghost`);
  if (answer) { answer.hidden = false; }
  if (btn)    { btn.hidden = true; }
}

async function rateVocab(wordId, quality) {
  if (typeof APP === 'undefined') return;
  try {
    await fetch('/api/vocabulary.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ user_id: APP.userId, word_id: wordId, quality })
    });
  } catch {}
  // Move to next word
  const widget = document.getElementById('vocab-widget');
  if (!widget || !widget._words) return;
  widget._current++;
  if (widget._current < widget._words.length) {
    const w = widget._words[widget._current];
    const i = widget._current;
    const card = document.querySelector('.vocab-card');
    if (card) {
      card.id = `vocab-card-${i}`;
      card.dataset.index = i;
      card.innerHTML = `
        <span class="vocab-card__word">${escHtml(w.word)}</span>
        <button class="btn btn--ghost btn--sm" onclick="revealVocab(${i})">Ver traducción</button>
        <div class="vocab-card__answer" id="vocab-answer-${i}" hidden>
          <span class="vocab-card__translation">${escHtml(w.translation)}</span>
          <div class="vocab-card__rating">
            <button class="rating-btn rating-btn--fail"  onclick="rateVocab(${w.id}, 0)">✗ Difícil</button>
            <button class="rating-btn rating-btn--ok"    onclick="rateVocab(${w.id}, 3)">~ Bien</button>
            <button class="rating-btn rating-btn--good"  onclick="rateVocab(${w.id}, 5)">✓ Fácil</button>
          </div>
        </div>`;
    }
  } else {
    const vocabWidget = document.getElementById('vocab-widget');
    if (vocabWidget) {
      vocabWidget.innerHTML = `
        <div class="vocab-widget vocab-widget--done">
          <span class="vocab-widget__icon">🎉</span>
          <p>¡Sesión de vocabulario completada!</p>
        </div>`;
    }
  }
}

/* ============================================================
   XP COUNTER ANIMATION
   Smoothly counts up the XP number in the nav pill
============================================================ */
function animateXpCounter(target) {
  const el = document.getElementById('nav-xp');
  if (!el) return;
  const start    = 0;
  const duration = 1200;
  const startTs  = performance.now();

  function step(ts) {
    const progress = Math.min((ts - startTs) / duration, 1);
    // Ease-out cubic
    const eased = 1 - Math.pow(1 - progress, 3);
    el.textContent = Math.round(start + eased * (target - start)).toLocaleString('es-CO');
    if (progress < 1) requestAnimationFrame(step);
  }
  requestAnimationFrame(step);
}

/* ============================================================
   MODULE PROGRESS UPDATE (via API)
   Called after a lesson or quiz is completed.
============================================================ */
async function completeLesson(lessonId) {
  if (typeof APP === 'undefined') return;
  try {
    const res  = await fetch('/api/progress.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ action: 'complete_lesson', user_id: APP.userId, lesson_id: lessonId })
    });
    const data = await res.json();
    if (data.success && data.xp_awarded) {
      showXpToast(`+${data.xp_awarded} XP — Lección completada`);
      // Update nav XP
      APP.totalXp += data.xp_awarded;
      const navXp = document.getElementById('nav-xp');
      if (navXp) navXp.textContent = APP.totalXp.toLocaleString('es-CO');
    }
    return data;
  } catch {
    return null;
  }
}

async function submitQuiz(moduleId, answers) {
  if (typeof APP === 'undefined') return;
  try {
    const res  = await fetch('/api/quiz.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ user_id: APP.userId, module_id: moduleId, answers })
    });
    const data = await res.json();
    if (data.success) {
      const msg = data.passed
        ? `+${data.xp_awarded} XP — Quiz aprobado (${data.score_pct}%)`
        : `Quiz completado — ${data.score_pct}% (necesitas 70% para aprobar)`;
      showXpToast(msg);
    }
    return data;
  } catch {
    return null;
  }
}

/* ============================================================
   QUERY PARAM: xp_awarded
   If redirected here after a quiz with ?xp=X in the URL,
   show the toast automatically.
============================================================ */
function checkQueryToast() {
  const params = new URLSearchParams(window.location.search);
  const xp     = params.get('xp');
  const msg    = params.get('msg');
  if (xp)  showXpToast(msg ? decodeURIComponent(msg) : `+${xp} XP ganados`);
  // Clean URL without reload
  if (xp || msg) {
    const clean = window.location.pathname;
    window.history.replaceState({}, '', clean);
  }
}

/* ============================================================
   UTILITY
============================================================ */
function escHtml(str) {
  return String(str)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

/* ============================================================
   INIT
============================================================ */
document.addEventListener('DOMContentLoaded', () => {
  animateProgressBars();
  checkQueryToast();
  loadVocabWidget();

  if (typeof APP !== 'undefined') {
    animateXpCounter(APP.totalXp);
  }
});
