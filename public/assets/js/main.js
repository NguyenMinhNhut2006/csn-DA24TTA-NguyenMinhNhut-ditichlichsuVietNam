// Hiệu ứng nhỏ cho giao diện người dùng
document.addEventListener('DOMContentLoaded', () => {
  // Hiện dần các khối khi cuộn tới
  const items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (en.isIntersecting) { en.target.classList.add('show'); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    items.forEach((el, i) => { el.style.transitionDelay = (i % 4) * 90 + 'ms'; io.observe(el); });
  } else {
    items.forEach((el) => el.classList.add('show'));
  }

  // Đếm số tăng dần ở hero
  document.querySelectorAll('[data-count]').forEach((el) => {
    const target = +el.dataset.count;
    let cur = 0;
    const step = Math.max(1, Math.ceil(target / 40));
    const t = setInterval(() => {
      cur = Math.min(target, cur + step);
      el.textContent = cur.toLocaleString('vi-VN');
      if (cur >= target) clearInterval(t);
    }, 35);
  });

  // Xem ảnh lớn
  const box = document.getElementById('lightbox');
  if (box) {
    document.querySelectorAll('[data-lightbox]').forEach((a) => {
      a.addEventListener('click', (ev) => {
        ev.preventDefault();
        box.querySelector('img').src = a.href;
        const cap = box.querySelector('figcaption');
        if (cap) { cap.textContent = a.dataset.caption || ''; cap.hidden = !a.dataset.caption; }
        box.classList.add('open');
      });
    });
    box.addEventListener('click', () => box.classList.remove('open'));
    document.addEventListener('keydown', (ev) => { if (ev.key === 'Escape') box.classList.remove('open'); });
  }

  // Tự ẩn thông báo sau vài giây
  setTimeout(() => {
    document.querySelectorAll('.flash-stack .alert').forEach((a) => {
      if (window.bootstrap) bootstrap.Alert.getOrCreateInstance(a).close();
    });
  }, 5000);
});
