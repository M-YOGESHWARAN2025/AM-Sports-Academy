// AM Sports Academy — small page behaviours (no libraries needed).
(function () {
  // Mobile menu
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.getElementById('main-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(open));
    });
  }

  // Sports dropdown: opens on click, closes on outside click or Escape
  var dropBtn = document.querySelector('.nav-drop-btn');
  var dropdown = document.querySelector('.nav-dropdown');
  function setDrop(open) {
    dropdown.classList.toggle('is-open', open);
    dropBtn.setAttribute('aria-expanded', String(open));
  }
  if (dropBtn && dropdown) {
    dropBtn.addEventListener('click', function () {
      setDrop(!dropdown.classList.contains('is-open'));
    });
    document.addEventListener('click', function (event) {
      if (!dropdown.contains(event.target)) setDrop(false);
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') { setDrop(false); }
    });
  }

  // Home page slider
  var slides = document.querySelectorAll('.slide');
  if (slides.length) {
    var dots = document.querySelectorAll('.dot');
    var toggleBtn = document.querySelector('[data-slider="toggle"]');
    var index = 0;
    var timer = null;
    function show(next) {
      index = (next + slides.length) % slides.length;
      slides.forEach(function (slide, i) { slide.classList.toggle('is-active', i === index); });
      dots.forEach(function (dot, i) { dot.classList.toggle('is-active', i === index); });
    }
    function play(on) {
      clearInterval(timer);
      timer = on ? setInterval(function () { show(index + 1); }, 5000) : null;
      toggleBtn.innerHTML = on ? '&#10074;&#10074;' : '&#9654;';
      toggleBtn.setAttribute('aria-label', on ? 'Pause slides' : 'Play slides');
    }
    document.querySelector('[data-slider="prev"]').addEventListener('click', function () { show(index - 1); });
    document.querySelector('[data-slider="next"]').addEventListener('click', function () { show(index + 1); });
    toggleBtn.addEventListener('click', function () { play(timer === null); });
    dots.forEach(function (dot) {
      dot.addEventListener('click', function () { show(Number(dot.dataset.slide)); });
    });
    // People who ask their device for less motion start with the slider paused.
    play(!window.matchMedia('(prefers-reduced-motion: reduce)').matches);
  }

  // Registration and trial forms: only show the time slots of the chosen sport
  var sportSelect = document.querySelector('[data-sport-select]');
  var slotSelect = document.querySelector('[data-slot-select]');
  if (sportSelect && slotSelect) {
    var filterSlots = function () {
      var sport = sportSelect.value;
      Array.prototype.forEach.call(slotSelect.options, function (option) {
        if (!option.dataset.sport) return;
        var match = option.dataset.sport === sport;
        option.hidden = !match;
        if (!match && option.selected) slotSelect.value = '';
      });
    };
    sportSelect.addEventListener('change', filterSlots);
    filterSlots();
  }

  // Ask before deleting in the admin panel
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
  });
})();
// Reference modal handlers
function closeRefModal() {
    const modal = document.getElementById('refModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

function copyRefNumber() {
    const refCode = document.getElementById('refCode');
    const copyText = document.getElementById('copyText');
    if (!refCode) return;

    const textToCopy = refCode.innerText.trim();
    navigator.clipboard.writeText(textToCopy).then(() => {
        if (copyText) {
            copyText.innerHTML = '&#10004; Copied!';
            setTimeout(() => {
                copyText.innerHTML = '&#128203; Copy Number';
            }, 2500);
        }
    }).catch(() => {
        // Fallback for older browsers
        const temp = document.createElement('input');
        temp.value = textToCopy;
        document.body.appendChild(temp);
        temp.select();
        document.execCommand('copy');
        document.body.removeChild(temp);
        if (copyText) {
            copyText.innerHTML = '&#10004; Copied!';
            setTimeout(() => {
                copyText.innerHTML = '&#128203; Copy Number';
            }, 2500);
        }
    });
}

// Close modal when clicking on the backdrop
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('refModal');
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeRefModal();
            }
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeRefModal();
            }
        });
    }
});
