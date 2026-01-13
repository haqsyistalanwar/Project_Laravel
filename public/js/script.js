/* ===============================
   EFFECT KLIK TOOLS
================================ */
document.querySelectorAll('.tools-box').forEach(tool => {
  tool.addEventListener('click', () => {
    tool.classList.add('active-click');

    setTimeout(() => {
      tool.classList.remove('active-click');
    }, 200);
  });
});

/* ===============================
   EFFECT KLIK SKILL
================================ */
document.querySelectorAll('.skill-card').forEach(skill => {
  skill.addEventListener('click', () => {
    skill.classList.toggle('selected');
  });
});

/* ===============================
   EFFECT BACKEND CARD
================================ */
document.querySelectorAll('.backend-card').forEach(card => {
  card.addEventListener('click', () => {
    card.classList.toggle('active');
  });
});

/* ===============================
   SCROLL REVEAL SIMPLE
================================ */
const revealElements = document.querySelectorAll(
  '.skill-card, .tools-box, .backend-card, .contact-form'
);

const revealOnScroll = () => {
  const triggerBottom = window.innerHeight * 0.85;

  revealElements.forEach(el => {
    const boxTop = el.getBoundingClientRect().top;

    if (boxTop < triggerBottom) {
      el.classList.add('show');
    }
  });
};

window.addEventListener('scroll', revealOnScroll);
revealOnScroll();

/* ===============================
   FORM FAKE SUBMIT (DEMO)
================================ */
const form = document.querySelector('.contact-form');

if (form) {
  form.addEventListener('submit', e => {
    e.preventDefault();
    alert('🔥 Pesan berhasil dikirim (demo)!');
    form.reset();
  });
}
