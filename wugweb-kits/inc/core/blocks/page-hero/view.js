/* 404 noughts and crosses (page-hero, variant notfound). Visitor is X, Wugweb is O and answers each move.
   No alert(): the result goes to the status line (role="status"). Score kept for the session.
   Keyboard: Tab to the board, arrow keys move between cells, Enter or Space plays. */
(function () {
  var root = document.querySelector('[data-nf-game]');
  if (!root) return;
  var cells = Array.prototype.slice.call(root.querySelectorAll('[data-cell]'));
  var status = root.querySelector('[data-nf-status]');
  var again = root.querySelector('[data-nf-again]');
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var LINES = [[0,1,2],[3,4,5],[6,7,8],[0,3,6],[1,4,7],[2,5,8],[0,4,8],[2,4,6]];
  var KEY = 'wugweb-404-score';
  var board, over, busy, starter = 'X';
  var score = { x: 0, o: 0, d: 0 };
  try { score = Object.assign(score, JSON.parse(sessionStorage.getItem(KEY) || '{}')); } catch (e) {}

  function say(t) { status.textContent = t; }
  function label(i) {
    var v = board[i];
    cells[i].setAttribute('aria-label', 'Row ' + (Math.floor(i / 3) + 1) + ', column ' + (i % 3 + 1) + ', ' + (v ? v : 'empty'));
  }
  function paintScore() {
    ['x', 'o', 'd'].forEach(function (k) { var el = root.querySelector('[data-nf-score="' + k + '"]'); if (el) el.textContent = score[k]; });
  }
  function winner(b) {
    for (var n = 0; n < LINES.length; n++) {
      var l = LINES[n];
      if (b[l[0]] && b[l[0]] === b[l[1]] && b[l[0]] === b[l[2]]) return { mark: b[l[0]], line: l };
    }
    return b.every(Boolean) ? { mark: 'draw', line: [] } : null;
  }
  function find(b, mark) {
    for (var n = 0; n < LINES.length; n++) {
      var l = LINES[n], m = l.map(function (i) { return b[i]; });
      if (m.filter(function (v) { return v === mark; }).length === 2 && m.indexOf(null) > -1) return l[m.indexOf(null)];
    }
    return -1;
  }
  function pick() {
    var free = board.map(function (v, i) { return v ? -1 : i; }).filter(function (i) { return i > -1; });
    var w = find(board, 'O'); if (w > -1) return w;            // win
    var blk = find(board, 'X'); if (blk > -1) return blk;      // block
    if (Math.random() < 0.2) return free[Math.floor(Math.random() * free.length)]; // leave the visitor a chance
    if (!board[4]) return 4;
    var corners = [0, 2, 6, 8].filter(function (i) { return !board[i]; });
    if (corners.length) return corners[Math.floor(Math.random() * corners.length)];
    return free[Math.floor(Math.random() * free.length)];
  }
  function place(i, mark) {
    board[i] = mark;
    cells[i].textContent = mark;
    cells[i].classList.add(mark === 'X' ? 'is-x' : 'is-o');
    cells[i].setAttribute('aria-disabled', 'true');
    label(i);
  }
  function finish(r) {
    over = true;
    r.line.forEach(function (i) { cells[i].classList.add('is-win'); });
    if (r.mark === 'X') { score.x++; say('You win. Nicely played.'); }
    else if (r.mark === 'O') { score.o++; say('Wugweb wins this one. Try again?'); }
    else { score.d++; say('A draw. Again?'); }
    try { sessionStorage.setItem(KEY, JSON.stringify(score)); } catch (e) {}
    paintScore();
    root.classList.add('is-over');
    again.focus({ preventScroll: true });
  }
  function computer() {
    busy = true; root.classList.add('is-busy'); say('Wugweb is thinking.');
    setTimeout(function () {
      place(pick(), 'O');
      busy = false; root.classList.remove('is-busy');
      var r = winner(board); if (r) return finish(r);
      say('Your move.');
    }, reduce ? 0 : 420);
  }
  function play(i) {
    if (over || busy || board[i]) return;
    place(i, 'X');
    var r = winner(board); if (r) return finish(r);
    computer();
  }
  function reset() {
    board = Array(9).fill(null); over = false; busy = false;
    root.classList.remove('is-over', 'is-busy');
    cells.forEach(function (c, i) { c.textContent = ''; c.className = 'cell'; c.removeAttribute('aria-disabled'); label(i); });
    say(starter === 'X' ? 'Your move. You are X.' : 'Wugweb starts this round.');
    if (starter === 'O') computer();
    starter = starter === 'X' ? 'O' : 'X';
  }
  cells.forEach(function (c, i) {
    c.addEventListener('click', function () { play(i); });
    c.addEventListener('keydown', function (e) {
      var step = { ArrowRight: 1, ArrowLeft: -1, ArrowDown: 3, ArrowUp: -3 }[e.key];
      if (step === undefined) return;
      e.preventDefault();
      var j = i + step;
      if (j >= 0 && j < 9 && !((e.key === 'ArrowRight' && i % 3 === 2) || (e.key === 'ArrowLeft' && i % 3 === 0))) cells[j].focus();
    });
  });
  again.addEventListener('click', reset);
  paintScore();
  reset();
})();
