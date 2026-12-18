/* قالب Abraj — JavaScript خفيف بدون jQuery */
(() => {
  'use strict';
  const $ = (id) => document.getElementById(id);

  /* ===== 1) القائمة الجانبية للهاتف ===== */
  const nav = $('nav');
  if (nav) {
    const ul = nav.querySelector('ul');
    const toggleNav = (force) => {
      const isOpen = typeof force === 'boolean' ? force : !nav.classList.contains('open');
      nav.classList.toggle('open', isOpen);
      const mb = document.querySelector('.mb');
      if (mb) mb.setAttribute('aria-expanded', String(isOpen));
    };

    document.querySelectorAll('.mb,.mx').forEach((btn) => {
      btn.addEventListener('click', () => toggleNav());
    });

    document.addEventListener('click', (e) => {
      if (nav.classList.contains('open') && !nav.contains(e.target) && !e.target.closest('.mb')) {
        toggleNav(false);
      }
    });

    if (ul) {
      ul.addEventListener('wheel', (e) => {
        if (ul.scrollWidth > ul.clientWidth) {
          ul.scrollLeft -= e.deltaY;
          e.preventDefault();
        }
      }, { passive: false });
    }
  }

  /* ===== 2) شريط الأخبار ===== */
  const tk = $('tk');
  if (tk && tk.children.length > 1 && !matchMedia('(prefers-reduced-motion:reduce)').matches) {
    setInterval(() => {
      if (!document.hidden && tk.firstElementChild) {
        tk.append(tk.firstElementChild);
      }
    }, 3500);
  }

  /* ===== 3) سلايدر الرئيسية مع السحب باللمس ===== */
  const sl = $('sl');
  if (sl) {
    const tr = sl.firstElementChild;
    if (tr && tr.children.length > 1) {
      if (tr.children.length < 3) {
        [...tr.children].forEach((c) => tr.append(c.cloneNode(true)));
      }
      let timer, busy = false, moved = false, x0 = null, y0 = 0, dx = 0;

      const set = (pos, anim) => {
        tr.style.transition = anim ? 'transform .5s ease' : 'none';
        tr.style.transform = `translateX(${pos})`;
      };

      const go = (dir) => {
        if (busy) return;
        busy = true;
        set(dir > 0 ? '-200%' : '0%', true);
        setTimeout(() => {
          if (dir > 0) tr.append(tr.firstElementChild);
          else tr.prepend(tr.lastElementChild);
          set('-100%', false);
          busy = false;
        }, 500);
      };

      const play = () => {
        clearInterval(timer);
        if (matchMedia('(prefers-reduced-motion:reduce)').matches) return;
        timer = setInterval(() => {
          if (!document.hidden && x0 === null) go(-1);
        }, 4500);
      };

      [...tr.children].slice(1).reverse().forEach((c) => tr.append(c));
      tr.prepend(tr.lastElementChild);
      set('-100%', false);

      [
        [-1, 'sp', 'التالي', 'M15 6l-6 6 6 6'],
        [1, 'sn', 'السابق', 'M9 6l6 6-6 6'],
      ].forEach(([dir, cls, label, path]) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = cls;
        b.setAttribute('aria-label', label);
        b.innerHTML = `<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="${path}"/></svg>`;
        b.addEventListener('click', () => { go(dir); play(); });
        sl.append(b);
      });

      sl.addEventListener('pointerdown', (e) => {
        moved = false;
        if (busy || e.button || e.target.closest('button')) return;
        x0 = e.clientX; y0 = e.clientY; dx = 0;
      });
      window.addEventListener('pointermove', (e) => {
        if (x0 === null) return;
        dx = e.clientX - x0;
        if (!moved && Math.abs(dx) > 8 && Math.abs(dx) > Math.abs(e.clientY - y0)) moved = true;
        if (moved) {
          dx = Math.max(-sl.clientWidth, Math.min(sl.clientWidth, dx));
          set(`calc(-100% + ${dx}px)`, false);
        }
      });
      const end = () => {
        if (x0 === null) return;
        x0 = null;
        if (!moved) return;
        if (Math.abs(dx) > 50) go(dx < 0 ? 1 : -1);
        else set('-100%', true);
        play();
      };
      window.addEventListener('pointerup', end);
      window.addEventListener('pointercancel', end);
      sl.addEventListener('dragstart', (e) => e.preventDefault());
      sl.addEventListener('click', (e) => {
        if (moved) { e.preventDefault(); moved = false; }
      }, true);
      play();
    }
  }

  /* ===== 4) زر المشاركة ===== */
  const sh = document.querySelector('.share');
  if (sh) {
    sh.addEventListener('click', async () => {
      const url = sh.dataset.url;
      const txt = sh.querySelector('span');
      if (navigator.share) {
        try { await navigator.share({ title: sh.dataset.title, url }); } catch (err) {}
        return;
      }
      try {
        await navigator.clipboard.writeText(url);
        if (txt) {
          txt.textContent = 'تم نسخ الرابط ✓';
          setTimeout(() => { txt.textContent = 'شارك المقال'; }, 2000);
        }
      } catch (err) {
        window.prompt('انسخ الرابط:', url);
      }
    });
  }

  /* ===== 5) زر إظهار/إخفاء التعليقات ===== */
  const cmb = $('cmb');
  const cm = $('comments');
  if (cmb && cm) {
    const count = Number(cmb.dataset.count || 0);
    const setOpen = (open) => {
      cm.classList.toggle('cm-off', !open);
      cmb.setAttribute('aria-expanded', String(open));
      const label = cmb.querySelector('span');
      if (label) {
        label.textContent = (open ? 'إخفاء التعليقات' : 'إظهار التعليقات') + (count > 0 ? ` (${count})` : '');
      }
    };
    cmb.addEventListener('click', () => setOpen(cm.classList.contains('cm-off')));
    setOpen(/#comment|#respond/.test(location.hash));
  }
})();
