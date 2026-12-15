(function () {
  'use strict';
  var toggle = document.querySelector('.menu-toggle');
  var nav = document.querySelector('.primary-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var isOpen = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!isOpen));
      nav.classList.toggle('is-open', !isOpen);
    });
  }
  var syncingRouteSwap = false;
  var swap = document.querySelector('.swap-button');
  if (swap) {
    swap.addEventListener('click', function () {
      var from = document.querySelector('[name="from"]');
      var to = document.querySelector('[name="to"]');
      if (!from || !to) return;
      var value = from.value;
      from.value = to.value;
      to.value = value;
      syncingRouteSwap = true;
      from.dispatchEvent(new Event('change', { bubbles: true }));
      to.dispatchEvent(new Event('change', { bubbles: true }));
      syncingRouteSwap = false;
    });
  }
  var fromSelect = document.querySelector('select[name="from"]');
  if (fromSelect) {
    var fromWrap = fromSelect.closest('.input-wrap');
    var routeGroups = [
      { title: 'Hà Nội', places: ['Hà Nội'] },
      { title: 'Nghệ An', places: ['Nghệ An'] },
      { title: 'Hà Tĩnh', places: ['Hà Tĩnh', 'Kỳ Anh'] },
      { title: 'Quảng Bình', places: ['Quảng Bình'] },
      { title: 'Đà Nẵng', places: ['Đà Nẵng'] }
    ];
    var routeTrigger = document.createElement('button');
    routeTrigger.type = 'button';
    routeTrigger.className = 'route-picker-trigger';
    routeTrigger.setAttribute('aria-haspopup', 'listbox');
    routeTrigger.setAttribute('aria-expanded', 'false');
    var routeValue = document.createElement('span');
    routeValue.className = 'route-picker-value';
    routeTrigger.appendChild(routeValue);
    var routeMenu = document.createElement('div');
    routeMenu.className = 'route-picker-menu';
    routeMenu.setAttribute('role', 'listbox');
    routeMenu.hidden = true;
    routeGroups.forEach(function (group) {
      var heading = document.createElement('div');
      heading.className = 'route-picker-group';
      heading.innerHTML = '<span aria-hidden="true">◆</span>' + group.title;
      routeMenu.appendChild(heading);
      group.places.forEach(function (place) {
        var option = document.createElement('button');
        option.type = 'button';
        option.className = 'route-picker-option';
        option.setAttribute('role', 'option');
        option.dataset.value = place;
        option.innerHTML = '<span class="route-picker-pin" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span></span>';
        option.lastElementChild.textContent = place;
        routeMenu.appendChild(option);
        if (!Array.from(fromSelect.options).some(function (item) { return item.value === place; })) {
          fromSelect.add(new Option(place, place));
        }
      });
    });
    fromSelect.required = false;
    fromSelect.tabIndex = -1;
    fromSelect.classList.add('route-picker-native');
    fromWrap.insertBefore(routeTrigger, fromSelect);
    fromWrap.appendChild(routeMenu);
    function updateRouteValue() {
      routeValue.textContent = fromSelect.value || 'Chọn điểm đi';
      routeMenu.querySelectorAll('.route-picker-option').forEach(function (option) {
        option.setAttribute('aria-selected', String(option.dataset.value === fromSelect.value));
      });
    }
    function closeRouteMenu() {
      routeMenu.hidden = true;
      routeTrigger.setAttribute('aria-expanded', 'false');
      fromWrap.classList.remove('route-picker-open');
      routeMenu.classList.remove('opens-up');
    }
    function openRouteMenu() {
      routeMenu.hidden = false;
      routeTrigger.setAttribute('aria-expanded', 'true');
      fromWrap.classList.add('route-picker-open');
      routeMenu.scrollTop = 0;
      routeMenu.style.maxHeight = Math.min(340, Math.max(160, window.innerHeight - 32)) + 'px';
      var triggerRect = routeTrigger.getBoundingClientRect();
      var roomBelow = window.innerHeight - triggerRect.bottom - 16;
      var roomAbove = triggerRect.top - 16;
      routeMenu.classList.toggle('opens-up', roomBelow < Math.min(routeMenu.scrollHeight, 340) && roomAbove > roomBelow);
    }
    routeTrigger.addEventListener('click', function () {
      if (routeMenu.hidden) openRouteMenu(); else closeRouteMenu();
    });
    routeMenu.addEventListener('click', function (event) {
      var option = event.target.closest('.route-picker-option');
      if (!option) return;
      fromSelect.value = option.dataset.value;
      fromSelect.dispatchEvent(new Event('change', { bubbles: true }));
      updateRouteValue();
      closeRouteMenu();
    });
    fromSelect.addEventListener('change', updateRouteValue);
    document.addEventListener('click', function (event) {
      if (!fromWrap.contains(event.target)) closeRouteMenu();
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') closeRouteMenu();
    });
    var bookingForm = fromSelect.closest('form');
    if (bookingForm) bookingForm.addEventListener('submit', function (event) {
      if (!fromSelect.value) {
        event.preventDefault();
        openRouteMenu();
        routeTrigger.focus();
      } else if (toSelect && !toSelect.value) {
        event.preventDefault();
        openToMenu();
        toTrigger.focus();
      }
    });
    updateRouteValue();

    var toSelect = document.querySelector('select[name="to"]');
    if (toSelect) {
      var toWrap = toSelect.closest('.input-wrap');
      var toTrigger = document.createElement('button');
      toTrigger.type = 'button';
      toTrigger.className = 'route-picker-trigger';
      toTrigger.setAttribute('aria-haspopup', 'listbox');
      toTrigger.setAttribute('aria-expanded', 'false');
      var toValue = document.createElement('span');
      toValue.className = 'route-picker-value';
      toTrigger.appendChild(toValue);
      var toMenu = document.createElement('div');
      toMenu.className = 'route-picker-menu';
      toMenu.setAttribute('role', 'listbox');
      toMenu.hidden = true;
      routeGroups.forEach(function (group) {
        var heading = document.createElement('div');
        heading.className = 'route-picker-group';
        heading.innerHTML = '<span aria-hidden="true">◆</span>' + group.title;
        toMenu.appendChild(heading);
        group.places.forEach(function (place) {
          var option = document.createElement('button');
          option.type = 'button';
          option.className = 'route-picker-option';
          option.setAttribute('role', 'option');
          option.dataset.value = place;
          option.innerHTML = '<span class="route-picker-pin" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span></span>';
          option.lastElementChild.textContent = place;
          toMenu.appendChild(option);
          if (!Array.from(toSelect.options).some(function (item) { return item.value === place; })) {
            toSelect.add(new Option(place, place));
          }
        });
      });
      toSelect.required = false;
      toSelect.tabIndex = -1;
      toSelect.classList.add('route-picker-native');
      toWrap.insertBefore(toTrigger, toSelect);
      toWrap.appendChild(toMenu);
      function updateToValue() {
        toValue.textContent = toSelect.value || 'Chọn điểm đến';
        toMenu.querySelectorAll('.route-picker-option').forEach(function (option) {
          option.setAttribute('aria-selected', String(option.dataset.value === toSelect.value));
        });
      }
      function updateAvailableDestinations() {
        var origin = fromSelect.value;
        var originIsHaTinhArea = origin === 'Hà Tĩnh' || origin === 'Kỳ Anh';
        toMenu.querySelectorAll('.route-picker-option').forEach(function (option) {
          var destinationIsHaTinhArea = option.dataset.value === 'Hà Tĩnh' || option.dataset.value === 'Kỳ Anh';
          var sameNgheAnArea = origin === 'Nghệ An' && option.dataset.value === 'Kỳ Anh';
          var unavailableFromKyAnh = origin === 'Kỳ Anh' && ['Hà Nội', 'Đà Nẵng'].indexOf(option.dataset.value) === -1;
          var unavailableFromQuangBinh = origin === 'Quảng Bình' && ['Hà Nội', 'Nghệ An', 'Hà Tĩnh'].indexOf(option.dataset.value) === -1;
          var unavailableFromDaNang = origin === 'Đà Nẵng' && ['Hà Nội', 'Nghệ An', 'Hà Tĩnh', 'Kỳ Anh'].indexOf(option.dataset.value) === -1;
          option.hidden = option.dataset.value === origin || (originIsHaTinhArea && destinationIsHaTinhArea) || sameNgheAnArea || unavailableFromKyAnh || unavailableFromQuangBinh || unavailableFromDaNang;
        });
        toMenu.querySelectorAll('.route-picker-group').forEach(function (heading) {
          var item = heading.nextElementSibling;
          var hasAvailablePlace = false;
          while (item && !item.classList.contains('route-picker-group')) {
            if (item.classList.contains('route-picker-option') && !item.hidden) hasAvailablePlace = true;
            item = item.nextElementSibling;
          }
          heading.hidden = !hasAvailablePlace;
        });
        var destinationIsHaTinhArea = toSelect.value === 'Hà Tĩnh' || toSelect.value === 'Kỳ Anh';
        var sameNgheAnArea = origin === 'Nghệ An' && toSelect.value === 'Kỳ Anh';
        var unavailableFromKyAnh = origin === 'Kỳ Anh' && ['Hà Nội', 'Đà Nẵng'].indexOf(toSelect.value) === -1;
        var unavailableFromQuangBinh = origin === 'Quảng Bình' && ['Hà Nội', 'Nghệ An', 'Hà Tĩnh'].indexOf(toSelect.value) === -1;
        var unavailableFromDaNang = origin === 'Đà Nẵng' && ['Hà Nội', 'Nghệ An', 'Hà Tĩnh', 'Kỳ Anh'].indexOf(toSelect.value) === -1;
        if (toSelect.value && (toSelect.value === origin || (originIsHaTinhArea && destinationIsHaTinhArea) || sameNgheAnArea || unavailableFromKyAnh || unavailableFromQuangBinh || unavailableFromDaNang)) {
          toSelect.value = '';
          toSelect.dispatchEvent(new Event('change', { bubbles: true }));
        }
        updateToValue();
      }
      function closeToMenu() {
        toMenu.hidden = true;
        toTrigger.setAttribute('aria-expanded', 'false');
        toWrap.classList.remove('route-picker-open');
        toMenu.classList.remove('opens-up');
      }
      function openToMenu() {
        toMenu.hidden = false;
        toTrigger.setAttribute('aria-expanded', 'true');
        toWrap.classList.add('route-picker-open');
        toMenu.scrollTop = 0;
        toMenu.style.maxHeight = Math.min(340, Math.max(160, window.innerHeight - 32)) + 'px';
        var triggerRect = toTrigger.getBoundingClientRect();
        var roomBelow = window.innerHeight - triggerRect.bottom - 16;
        var roomAbove = triggerRect.top - 16;
        toMenu.classList.toggle('opens-up', roomBelow < Math.min(toMenu.scrollHeight, 340) && roomAbove > roomBelow);
      }
      toTrigger.addEventListener('click', function () {
        if (toMenu.hidden) openToMenu(); else closeToMenu();
      });
      toMenu.addEventListener('click', function (event) {
        var option = event.target.closest('.route-picker-option');
        if (!option) return;
        toSelect.value = option.dataset.value;
        toSelect.dispatchEvent(new Event('change', { bubbles: true }));
        updateToValue();
        closeToMenu();
      });
      toSelect.addEventListener('change', updateToValue);
      fromSelect.addEventListener('change', function () {
        updateAvailableDestinations();
        if (fromSelect.value && !syncingRouteSwap) {
          window.setTimeout(function () {
            if (fromSelect.value) openToMenu();
          }, 0);
        }
      });
      document.addEventListener('click', function (event) {
        if (!toWrap.contains(event.target)) closeToMenu();
      });
      document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeToMenu();
      });
      updateToValue();
      updateAvailableDestinations();
    }
  }
  var date = document.querySelector('[name="departure"]');
  if (date) {
    var now = new Date();
    var localToday = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    date.min = localToday;
    if (!date.value) date.value = localToday;
    var dateWrap = date.closest('.input-wrap');
    if (dateWrap) {
      var dateDisplay = dateWrap.querySelector('.booking-date-display');
      if (!dateDisplay) {
        dateDisplay = document.createElement('span');
        dateDisplay.className = 'booking-date-display';
        dateDisplay.setAttribute('aria-hidden', 'true');
        dateWrap.appendChild(dateDisplay);
      }
      var updateDateDisplay = function () {
        if (!date.value) return;
        var selectedDate = new Date(date.value + 'T00:00:00');
        dateDisplay.textContent = 'Ngày ' + new Intl.DateTimeFormat('vi-VN', {
          day: 'numeric',
          month: 'short',
          year: 'numeric'
        }).format(selectedDate);
      };
      updateDateDisplay();
      date.addEventListener('change', updateDateDisplay);
      var forwardingDateClick = false;
      dateWrap.addEventListener('click', function (event) {
        if (forwardingDateClick) return;
        if (event.target !== date) event.preventDefault();
        date.focus();
        if (typeof date.showPicker === 'function') {
          try {
            date.showPicker();
            return;
          } catch (error) {}
        }
        if (event.target !== date) {
          forwardingDateClick = true;
          date.click();
          forwardingDateClick = false;
        }
      });
    }
  }
  document.querySelectorAll('.booking-form').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      var from = form.querySelector('[name="from"]');
      var to = form.querySelector('[name="to"]');
      var departure = form.querySelector('[name="departure"]');
      if (!from || !to || !departure || !from.value || !to.value || !departure.value) return;
      var slugs = {
        'Hà Nội': 'ha-noi',
        'Nghệ An': 'nghe-an',
        'Hà Tĩnh': 'ha-tinh',
        'Kỳ Anh': 'ky-anh',
        'Quảng Bình': 'quang-binh',
        'Đà Nẵng': 'da-nang'
      };
      if (!slugs[from.value] || !slugs[to.value]) return;
      event.preventDefault();
      var resultsUrl = new URL(form.dataset.resultsBase || '/ve-xe/', window.location.href);
      resultsUrl.search = '';
      if (form.dataset.resultsMode === 'preview') {
        resultsUrl.searchParams.set('from', from.value);
        resultsUrl.searchParams.set('to', to.value);
      } else {
        resultsUrl.pathname = resultsUrl.pathname.replace(/\/+$/, '/') + slugs[from.value] + '-' + slugs[to.value];
      }
      resultsUrl.searchParams.set('ngay', departure.value);
      window.location.assign(resultsUrl.toString());
    });
  });

  var policyTemplate = document.getElementById('bus-policy-template');
  var seatTemplate21 = document.getElementById('bus-seat-template');
  var seatTemplate38 = document.getElementById('bus-seat-template-38');
  var seatTemplate32 = document.getElementById('bus-seat-template-32');
  var seatTemplate34 = document.getElementById('bus-seat-template-34');
  var busReviewSamples = [
    { name: 'Tâm', rating: 5, text: 'Mình về trễ chuyến nhưng nhân viên tư vấn hỗ trợ đổi vé hoàn tiền nhân viên nhiệt tình chu đáo xe đi an toàn xin chân thành cảm ơn nhà xe ạ!' },
    { name: 'Trường Đường Đức', rating: 5, text: 'Xe đi ok ngủ rất ngon' },
    { name: 'Nguyễn Đình Anh Quân', rating: 5, text: 'Tuyệt vời' },
    { name: 'NAM DO', rating: 4, text: 'Xe chạy đúng giờ, lái xe êm ái không gây cảm giác khó chịu mặc dù nằm ở cabin cuối cùng' }
  ];
  document.querySelectorAll('.bus-result-card').forEach(function (card) {
    var tabs = card.querySelectorAll('.bus-result-tabs button');
    var gallery = card.querySelector('.bus-result-gallery');
    var dots = card.querySelector('.bus-result-dots');
    if (!tabs.length || !gallery || !policyTemplate) return;
    var policyPanel = policyTemplate.content.firstElementChild.cloneNode(true);
    card.insertBefore(policyPanel, gallery);
    var reviewPanel = document.createElement('section');
    reviewPanel.className = 'bus-review-panel';
    reviewPanel.hidden = true;
    var reviewTitle = document.createElement('h3');
    reviewTitle.className = 'bus-review-title';
    reviewTitle.textContent = 'Đánh giá ' + card.querySelector('.bus-result-heading h2').textContent.trim() + ' (5 đánh giá)';
    var reviewGrid = document.createElement('div');
    reviewGrid.className = 'bus-review-grid';
    busReviewSamples.forEach(function (review) {
      var reviewCard = document.createElement('article');
      reviewCard.className = 'bus-review-card';
      var heading = document.createElement('div');
      heading.className = 'bus-review-card-heading';
      var reviewer = document.createElement('strong');
      reviewer.textContent = review.name;
      var stars = document.createElement('span');
      stars.className = 'bus-review-stars';
      stars.setAttribute('aria-label', review.rating + ' trên 5 sao');
      stars.append(document.createTextNode('★'.repeat(review.rating)));
      if (review.rating < 5) {
        var mutedStars = document.createElement('span');
        mutedStars.className = 'bus-review-muted-stars';
        mutedStars.textContent = '★'.repeat(5 - review.rating);
        stars.append(mutedStars);
      }
      heading.append(reviewer, stars);
      var quote = document.createElement('p');
      quote.textContent = '“' + review.text + '”';
      reviewCard.append(heading, quote);
      if (review.text.length > 65) {
        var more = document.createElement('button');
        more.className = 'bus-review-more';
        more.type = 'button';
        more.textContent = 'Đọc thêm';
        more.addEventListener('click', function () {
          var expanded = reviewCard.classList.toggle('is-expanded');
          more.textContent = expanded ? 'Thu gọn' : 'Đọc thêm';
        });
        reviewCard.appendChild(more);
      }
      reviewGrid.appendChild(reviewCard);
    });
    reviewPanel.append(reviewTitle, reviewGrid);
    card.insertBefore(reviewPanel, gallery);
    var seatMap = null;
    var seatTemplate = gallery.classList.contains('bus-result-gallery-limousine') ? seatTemplate21 : (gallery.classList.contains('bus-result-gallery-38') ? seatTemplate38 : (gallery.classList.contains('bus-result-gallery-32') ? seatTemplate32 : (gallery.classList.contains('bus-result-gallery-34') ? seatTemplate34 : null)));
    if (seatTemplate) {
      seatMap = seatTemplate.content.firstElementChild.cloneNode(true);
      card.insertBefore(seatMap, gallery);
    }
    tabs[0].addEventListener('click', function () {
      tabs.forEach(function (tab) { tab.classList.remove('is-active'); });
      tabs[0].classList.add('is-active');
      gallery.hidden = false;
      if (dots) dots.hidden = false;
      policyPanel.hidden = true;
      if (seatMap) seatMap.hidden = true;
      reviewPanel.hidden = true;
    });
    tabs[1].addEventListener('click', function () {
      tabs.forEach(function (tab) { tab.classList.remove('is-active'); });
      tabs[1].classList.add('is-active');
      gallery.hidden = true;
      if (dots) dots.hidden = true;
      policyPanel.hidden = false;
      if (seatMap) seatMap.hidden = true;
      reviewPanel.hidden = true;
    });
    if (tabs[2] && seatMap) tabs[2].addEventListener('click', function () {
      tabs.forEach(function (tab) { tab.classList.remove('is-active'); });
      tabs[2].classList.add('is-active');
      gallery.hidden = true;
      if (dots) dots.hidden = true;
      policyPanel.hidden = true;
      seatMap.hidden = false;
      reviewPanel.hidden = true;
    });
    if (tabs[3]) tabs[3].addEventListener('click', function () {
      tabs.forEach(function (tab) { tab.classList.remove('is-active'); });
      tabs[3].classList.add('is-active');
      gallery.hidden = true;
      if (dots) dots.hidden = true;
      policyPanel.hidden = true;
      if (seatMap) seatMap.hidden = true;
      reviewPanel.hidden = false;
    });
  });

  document.querySelectorAll('.bus-result-gallery-limousine, .bus-result-gallery-38, .bus-result-gallery-32, .bus-result-gallery-34').forEach(function (gallery) {
    var card = gallery.closest('.bus-result-card');
    var dots = card ? card.querySelectorAll('.bus-result-dots button') : [];
    if (!dots.length) return;
    function updateDots() {
      var lastPage = gallery.scrollWidth - gallery.clientWidth;
      var page = gallery.scrollLeft >= lastPage / 2 ? 1 : 0;
      dots.forEach(function (dot, index) {
        var active = index === page;
        dot.classList.toggle('is-active', active);
        dot.setAttribute('aria-current', active ? 'true' : 'false');
      });
    }
    dots.forEach(function (dot, index) {
      dot.addEventListener('click', function () {
        gallery.scrollTo({ left: index === 0 ? 0 : gallery.scrollWidth - gallery.clientWidth, behavior: 'smooth' });
      });
    });
    gallery.addEventListener('scroll', updateDots, { passive: true });
    var dragStartX = 0;
    var dragStartScroll = 0;
    gallery.addEventListener('pointerdown', function (event) {
      if (event.pointerType !== 'mouse' || event.button !== 0) return;
      dragStartX = event.clientX;
      dragStartScroll = gallery.scrollLeft;
      gallery.classList.add('is-dragging');
      gallery.setPointerCapture(event.pointerId);
    });
    gallery.addEventListener('pointermove', function (event) {
      if (!gallery.classList.contains('is-dragging')) return;
      gallery.scrollLeft = dragStartScroll - (event.clientX - dragStartX);
    });
    function endDrag() { gallery.classList.remove('is-dragging'); }
    gallery.addEventListener('pointerup', endDrag);
    gallery.addEventListener('pointercancel', endDrag);
    updateDots();
  });
  document.querySelectorAll('.popular-route-carousel').forEach(function (carousel) {
    var track = carousel.querySelector('.popular-route-track');
    if (!track) return;
    carousel.querySelectorAll('[data-route-scroll]').forEach(function (button) {
      button.addEventListener('click', function () {
        var card = track.querySelector('.popular-route-card');
        if (!card) return;
        var gap = parseFloat(getComputedStyle(track).columnGap) || 0;
        var direction = Number(button.getAttribute('data-route-scroll')) || 1;
        track.scrollBy({ left: direction * (card.getBoundingClientRect().width + gap), behavior: 'smooth' });
      });
    });
  });

  var revealTargets = [
    document.querySelector('.booking-card-reveal'),
    document.querySelector('.booking-steps-reveal'),
    document.querySelector('.popular-routes-reveal'),
    document.querySelector('.vehicle-amenities-reveal'),
    document.querySelector('.office-system-reveal'),
    document.querySelector('#customer-reviews'),
    document.querySelector('#cargo-services'),
    document.querySelector('#faq')
  ].filter(Boolean);
  if ('IntersectionObserver' in window) {
    revealTargets.forEach(function (target) {
      target.classList.remove('is-visible', 'is-present');
      target.classList.add('is-pending');
    });
    var revealObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        var target = entry.target;
        revealObserver.unobserve(target);
        var completed = false;
        function finishReveal() {
          if (completed) return;
          completed = true;
          target.removeEventListener('animationend', onRevealAnimationEnd);
          target.classList.remove('is-visible', 'is-pending');
          target.classList.add('is-present');
        }
        function onRevealAnimationEnd(event) {
          if (event.target === target) finishReveal();
        }
        target.addEventListener('animationend', onRevealAnimationEnd);
        target.classList.remove('is-pending');
        target.classList.add('is-visible');
        window.setTimeout(finishReveal, 3000);
      });
    }, { threshold: 0, rootMargin: '0px' });
    revealTargets.forEach(function (target) { revealObserver.observe(target); });
  } else {
    revealTargets.forEach(function (target) { target.classList.add('is-present'); });
  }
  document.querySelectorAll('.office-system-section').forEach(function (section) {
    var tabs = section.querySelectorAll('.office-city-tabs [data-office-city]');
    var list = section.querySelector('.office-location-list, .office-directory-cards');
    var emptyMessage = section.querySelector('.office-list-empty');
    var cityHeading = section.querySelector('[data-office-city-heading]');
    var mapLabel = section.querySelector('[data-office-map-label]');
    if (!tabs.length || !list) return;
    var offices = {
      'ha-noi': [
        ['Văn Phòng Mỹ Đình', '172 Trần Bình - Phường Cầu Giấy - TP Hà Nội'],
        ['Văn Phòng Nước Ngầm', 'BX Nước Ngầm - Số 1 Đường Ngọc Hồi - Phường Yên Sở - TP Hà Nội'],
        ['Văn Phòng Trần Duy Hưng', '170A Trần Duy Hưng - Phường Yên Hòa - TP Hà Nội'],
        ['Văn Phòng Xuân Mai', 'Số 140 - Thôn Xuân Thủy - Xã Xuân Mai - TP Hà Nội'],
        ['Văn Phòng Yên Nghĩa', 'Bến Xe Yên Nghĩa - Phường Quang Trung - TP Hà Nội']
      ],
      'nghe-an': [
        ['Bến Xe Phía Đông', 'QL46 - Khối 3 - Phường Vinh Phú - Tỉnh Nghệ An'],
        ['Đại Lý Cầu Rộ', 'Minh Đức - Kim Bảng - Tỉnh Nghệ An'],
        ['Đại Lý Chợ Cồn', 'Đối Diện Đền Cả - Dương Nam - Xuân Lâm - Tỉnh Nghệ An'],
        ['Đại Lý Chợ Hôm', '22 Nguyễn Xí - Phường Cửa Lò - Tỉnh Nghệ An'],
        ['Đại Lý Chợ Nghi Quang', 'Cổng Chợ Nghi Quang - Xã Trung Lộc - Tỉnh Nghệ An'],
        ['Đại Lý Chợ Rộc', 'Xóm 3 - Xã Quan Thành - Nghệ An (Chợ Rộc Xã Trung Thành Cũ)'],
        ['Đại Lý Chợ Sơn', 'Xóm 1 - Xã Đông Lộc - Tỉnh Nghệ An'],
        ['Đại Lý Cửa Lò', '263 Mai Thúc Loan - Phường Cửa Lò - Tỉnh Nghệ An'],
        ['Đại Lý Diễn Thọ', 'Xã Tân Phú - Tỉnh Nghệ An'],
        ['Đại Lý Hưng Hòa', '312 Đường Gom Ven Sông Lam - Xóm Phong Hảo - Phường Trường Vinh - Tỉnh Nghệ An'],
        ['Đại Lý Hưng Lộc', '421 Lê Viết Thuật - Phường Vinh Lộc - Tỉnh Nghệ An'],
        ['Đại Lý Mai Trang', 'Chợ Mai Trang - Phường Vinh Lộc - Tỉnh Nghệ An'],
        ['Đại Lý Nam Đàn', '333 - Quốc Lộ 46 - Khối Mai Hắc Đế - Xã Vạn An - Tỉnh Nghệ An'],
        ['Đại Lý Nam Giang', 'Ngã 4 Chợ Sáo - Xã Kim Liên - Tỉnh Nghệ An'],
        ['Đại Lý Nghi Đức', '129 Sư Vạn Hạnh - Phường Vinh Phú - Tỉnh Nghệ An'],
        ['Đại Lý Nghi Trường', 'Quán Cafe B&T - QL 46 - Xã Nghi Trường - Tỉnh Nghệ An'],
        ['Đại Lý Ngọc Bích', 'KDT Hải Vân - Xã Diễn Châu - Tỉnh Nghệ An'],
        ['Đại Lý Nguyễn Sinh Sắc', '4B Nguyễn Sinh Sắc - P. Thành Vinh - Tỉnh Nghệ An'],
        ['Đại Lý Quán Bánh', '156 Thăng Long - Phường Vinh Hưng - Tỉnh Nghệ An'],
        ['Đại Lý Quán Hành', 'Xóm 5 - Kim Hòa - Trung Lộc - Tỉnh Nghệ An'],
        ['Đại Lý Thanh Chương', 'Khối 3A - Xã Đại Đồng - Tỉnh Nghệ An'],
        ['Đại Lý Trung Đô', '165 Nguyễn Du - Phường Trường Vinh - Tỉnh Nghệ An'],
        ['Đại Lý Yên Thành', 'Xóm Tân Quang - Xã Yên Thành - Tỉnh Nghệ An'],
        ['Phòng Chờ Trường Chinh', 'Số 239 Trường Chinh - Phường Thành Vinh - Tỉnh Nghệ An'],
        ['Văn Phòng Cầu Giát', 'Xã Quỳnh Lưu - Tỉnh Nghệ An'],
        ['Văn Phòng Chợ Bông', 'Xã Hợp Minh - Tỉnh Nghệ An'],
        ['Văn Phòng Chợ Lò Vôi', 'Xóm Thái Thịnh - Vinh Lộc - Tỉnh Nghệ An'],
        ['Văn Phòng Cửa Lò', 'Đường Mai Thúc Loan - Khối 4 - Phường Cửa Lò - Tỉnh Nghệ An'],
        ['Văn Phòng Diễn Châu', 'Khối 3 - Xã Diễn Châu - Tỉnh Nghệ An'],
        ['Văn Phòng Diễn Kỷ', 'Ngã 3 Cầu Bùng - Xã Đức Châu - Tỉnh Nghệ An'],
        ['Văn Phòng Hoàng Mai', '303 Nguyễn Tất Thành - Phường Hoàng Mai - Tỉnh Nghệ An'],
        ['Văn Phòng Lý Thường Kiệt', '110 Lý Thường Kiệt - Phường Thành Vinh - Tỉnh Nghệ An'],
        ['Văn Phòng Mai Trang', 'Chợ Mai Trang - Phạm Nguyễn Du - Phường Cửa Lò - Tỉnh Nghệ An'],
        ['Văn Phòng Nam Cấm', 'Ngã 3 Nam Cấm - Xã Trung Lộc - Tỉnh Nghệ An'],
        ['Văn Phòng Quán Hành', 'Tổ Dân Phố Số 3 - Xã Nghi Lộc - Tỉnh Nghệ An'],
        ['Văn Phòng Yên Lý', 'Ngã 3 Yên Lý - Xã Hưng Châu - Tỉnh Nghệ An']
      ],
      'ha-tinh': [
        ['Bến Xe Hà Tĩnh', 'Thôn Bắc Thượng - Phường Hà Huy Tập - Tỉnh Hà Tĩnh'],
        ['Đại Lý Bắc Hồng Lĩnh', '174 Đường Nguyễn Ái Quốc - Phường Bắc Hồng Lĩnh - Tỉnh Hà Tĩnh'],
        ['Đại Lý Bắc Trang', 'Thôn An Lộc - Xã Mai Phụ - Tỉnh Hà Tĩnh'],
        ['Đại Lý Hà Huy Tập', '123 Hà Huy Tập - Phường Thành Sen - Tỉnh Hà Tĩnh'],
        ['Đại Lý Mai Phụ', 'Thôn Hợp Tiến - Xã Mai Phụ - Tỉnh Hà Tĩnh'],
        ['Đại Lý Nguyễn Du', '393 Nguyễn Du - Phường Thành Sen - Tỉnh Hà Tĩnh'],
        ['Đại Lý Quang Trung', '512 Quang Trung - Phường Trần Phú - Tỉnh Hà Tĩnh'],
        ['Đại Lý Thịnh Lộc', 'Thôn Yên Định - Xã Lộc Hà - Tỉnh Hà Tĩnh'],
        ['Văn Phòng Cẩm Xuyên', '233 Hà Huy Tập - Xã Cẩm Xuyên - Tỉnh Hà Tĩnh'],
        ['Văn Phòng Can Lộc', 'Khối 9 - Bắc Nghèn - Xã Can Lộc - Tỉnh Hà Tĩnh'],
        ['Văn Phòng Cương Gián', 'Thôn Bắc Sơn - Xã Cổ Đạm - Tỉnh Hà Tĩnh'],
        ['Văn Phòng Gia Lách', '15 Đường Xô Viết Nghệ Tĩnh - Bắc Ngã 3 Gia Lách - Xã Nghi Xuân - Tỉnh Hà Tĩnh'],
        ['Văn Phòng Hồng Lĩnh', '33 Quang Trung - Phường Nam Hồng Lĩnh - Tỉnh Hà Tĩnh'],
        ['Văn Phòng Kỳ Anh', '487 Lê Đại Hành - Phường Sông Trí - Tỉnh Hà Tĩnh'],
        ['Văn Phòng Lê Duẩn', '61 Lê Duẩn - Phường Thành Sen - Tỉnh Hà Tĩnh'],
        ['Văn Phòng Thạch Châu', 'Ngã 4 Thị Tứ Thạch Châu - Xã Mai Phụ - Tỉnh Hà Tĩnh'],
        ['Văn Phòng Thạch Hà', 'Vòng Xuyên Đường Tránh Thạch Long - Xã Thạch Hà - Tỉnh Hà Tĩnh']
      ],
      'quang-tri': [
        ['Văn Phòng Đồng Hới', '109 Trần Hưng Đạo - Phường Đồng Hới - Tỉnh Quảng Trị']
      ],
      'da-nang': [
        ['Văn Phòng Nam Trân', '120 Nam Trân - Phường Hòa Khánh - TP Đà Nẵng']
      ]
    };    function selectCity(city) {
      if (cityHeading) {
        var cityNames = { 'ha-noi': 'Hà Nội', 'nghe-an': 'Nghệ An', 'ha-tinh': 'Hà Tĩnh', 'quang-tri': 'Quảng Trị', 'da-nang': 'Đà Nẵng' };
        cityHeading.textContent = 'Văn Phòng Văn Minh Tại ' + (cityNames[city] || 'Hà Nội');
      }
      tabs.forEach(function (tab) {
        var selected = tab.getAttribute('data-office-city') === city;
        tab.classList.toggle('is-active', selected);
        tab.setAttribute('aria-selected', selected ? 'true' : 'false');
      });
      list.textContent = '';
      var locations = offices[city] || [];
      locations.forEach(function (location) {
        if (list.classList.contains('office-directory-cards')) {
          var card = document.createElement('article');
          card.className = 'office-location-card';
          card.innerHTML = '<div><h3></h3><p></p></div><a href="tel:1900575725">Liên Hệ</a>';
          card.querySelector('h3').textContent = location[0];
          card.querySelector('p').textContent = location[1];
          list.appendChild(card);
          return;
        }
        var row = document.createElement('div');
        row.className = 'office-location-item';
        row.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span><strong></strong><small></small></span>';
        row.querySelector('strong').textContent = location[0];
        row.querySelector('small').textContent = location[1];
        list.appendChild(row);
      });
      if (emptyMessage) emptyMessage.hidden = locations.length > 0;
    }
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () { selectCity(tab.getAttribute('data-office-city')); });
    });
    selectCity('ha-noi');
  });  var amenityLightbox = document.createElement('div');
  amenityLightbox.className = 'vehicle-image-lightbox';
  amenityLightbox.hidden = true;
  amenityLightbox.setAttribute('role', 'dialog');
  amenityLightbox.setAttribute('aria-modal', 'true');
  amenityLightbox.setAttribute('aria-label', 'Xem ảnh tiện ích xe');
  amenityLightbox.innerHTML = '<div class="vehicle-image-lightbox-panel"><button class="vehicle-lightbox-close" type="button" aria-label="Đóng ảnh">×</button><button class="vehicle-lightbox-prev" type="button" aria-label="Ảnh trước">‹</button><img class="vehicle-lightbox-image" alt=""><button class="vehicle-lightbox-next" type="button" aria-label="Ảnh tiếp theo">›</button><div class="vehicle-lightbox-count" aria-live="polite"></div></div>';
  document.body.appendChild(amenityLightbox);
  var amenityLightboxImage = amenityLightbox.querySelector('.vehicle-lightbox-image');
  var amenityLightboxCount = amenityLightbox.querySelector('.vehicle-lightbox-count');
  var amenityLightboxItems = [];
  var amenityLightboxIndex = 0;
  var amenityLightboxOpener = null;
  function showAmenityLightboxImage(index) {
    if (!amenityLightboxItems.length) return;
    amenityLightboxIndex = (index + amenityLightboxItems.length) % amenityLightboxItems.length;
    var image = amenityLightboxItems[amenityLightboxIndex];
    amenityLightboxImage.src = image.currentSrc || image.src;
    amenityLightboxImage.alt = image.alt || 'Ảnh tiện ích xe';
    amenityLightboxCount.textContent = (amenityLightboxIndex + 1) + ' / ' + amenityLightboxItems.length;
  }
  function closeAmenityLightbox() {
    if (amenityLightbox.hidden) return;
    amenityLightbox.hidden = true;
    document.body.classList.remove('vehicle-lightbox-open');
    if (amenityLightboxOpener) amenityLightboxOpener.focus();
  }
  document.querySelectorAll('.vehicle-amenities-gallery').forEach(function (gallery) {
    function openFromImage(image) {
      amenityLightboxItems = Array.from(gallery.querySelectorAll('img')).sort(function (left, right) {
        return (parseInt(getComputedStyle(left).order, 10) || 0) - (parseInt(getComputedStyle(right).order, 10) || 0);
      });
      amenityLightboxIndex = amenityLightboxItems.indexOf(image);
      amenityLightboxOpener = image;
      showAmenityLightboxImage(amenityLightboxIndex);
      amenityLightbox.hidden = false;
      document.body.classList.add('vehicle-lightbox-open');
      amenityLightbox.querySelector('.vehicle-lightbox-close').focus();
    }
    gallery.querySelectorAll('img').forEach(function (image) {
      image.tabIndex = 0;
      image.setAttribute('role', 'button');
      image.setAttribute('aria-haspopup', 'dialog');
      image.setAttribute('aria-label', (image.alt || 'Ảnh xe') + ' — mở ảnh đầy đủ');
    });
    gallery.addEventListener('click', function (event) {
      var image = event.target.closest('img');
      if (image && gallery.contains(image)) openFromImage(image);
    });
    gallery.addEventListener('keydown', function (event) {
      var image = event.target.closest('img');
      if (!image || !gallery.contains(image) || (event.key !== 'Enter' && event.key !== ' ')) return;
      event.preventDefault();
      openFromImage(image);
    });
  });
  amenityLightbox.querySelector('.vehicle-lightbox-close').addEventListener('click', closeAmenityLightbox);
  amenityLightbox.querySelector('.vehicle-lightbox-prev').addEventListener('click', function () { showAmenityLightboxImage(amenityLightboxIndex - 1); });
  amenityLightbox.querySelector('.vehicle-lightbox-next').addEventListener('click', function () { showAmenityLightboxImage(amenityLightboxIndex + 1); });
  amenityLightbox.addEventListener('click', closeAmenityLightbox);
  document.addEventListener('keydown', function (event) {
    if (amenityLightbox.hidden) return;
    if (event.key === 'Escape') closeAmenityLightbox();
    if (event.key === 'ArrowLeft') showAmenityLightboxImage(amenityLightboxIndex - 1);
    if (event.key === 'ArrowRight') showAmenityLightboxImage(amenityLightboxIndex + 1);
  });  document.querySelectorAll('.vehicle-amenities-section').forEach(function (section) {
    var gallery = section.querySelector('.vehicle-amenities-gallery');
    var pagination = section.querySelector('.vehicle-amenities-pagination');
    if (!gallery || !pagination) return;
    var images = gallery.querySelectorAll('img');
    var dots = pagination.querySelectorAll('button');
    function setActiveDot(index) {
      var maxIndex = Math.max(0, images.length - 2);
      var activeIndex = Math.min(maxIndex, Math.max(0, index));
      dots.forEach(function (dot, dotIndex) { dot.classList.toggle('is-active', dotIndex === activeIndex); });
    }
    gallery.addEventListener('scroll', function () {
      if (!images.length) return;
      var imageStep = images[0].getBoundingClientRect().width + (parseFloat(getComputedStyle(gallery).gap) || 0);
      if (imageStep) setActiveDot(Math.round(gallery.scrollLeft / imageStep));
    }, { passive: true });
    dots.forEach(function (dot, index) {
      dot.addEventListener('click', function () {
        if (!images.length) return;
        var imageStep = images[0].getBoundingClientRect().width + (parseFloat(getComputedStyle(gallery).gap) || 0);
        gallery.scrollTo({ left: index * imageStep, behavior: 'smooth' });
      });
    });
  });  var amenityTabLists = document.querySelectorAll('.vehicle-amenities-tabs');
  amenityTabLists.forEach(function (tabList) {
    tabList.addEventListener('click', function (event) {
      var selectedTab = event.target.closest('.vehicle-amenity-tab');
      if (!selectedTab || !tabList.contains(selectedTab)) return;
      tabList.querySelectorAll('.vehicle-amenity-tab').forEach(function (tab) {
        var isSelected = tab === selectedTab;
        tab.classList.toggle('is-active', isSelected);
        tab.setAttribute('aria-selected', isSelected ? 'true' : 'false');
      });
      var gallery = tabList.parentElement.querySelector('.vehicle-amenities-gallery');
      var featuredImage = gallery && gallery.querySelector('.vehicle-amenities-featured');
      if (!featuredImage) return;
      var imageSets = {
        vip21: ['Xe-Vip-21-Cabin-1.jpg', 'Xe-Vip-21-Cabin-2.jpg', 'Xe-Vip-21-Cabin.jpg', 'Xe-Vip-21-Cabin-3.jpg', 'Xe-Vip-21-Cabin-4.jpg'],
        bed32: ['Xe-32-Giuong-1.jpg', 'Xe-32-Giuong-2.jpg', 'Xe-32-Giuong.jpg', 'Xe-32-Giuong-3.jpg', 'Xe-32-Giuong-4.jpg'],
        bed34: ['Xe-34-Giuong-1.jpg', 'Xe-34-Giuong-2.jpg', 'Xe-34-Giuong.jpg', 'Xe-34-Giuong-3.jpg', 'Xe-34-Giuong-4.jpg'],
        bed38: ['Xe-38-Giuong-1.jpg', 'Xe-38-Giuong-2.jpg', 'Xe-38-Giuong.jpg', 'Xe-38-Giuong-3.jpg', 'Xe-38-Giuong-5.jpg']
      };
      var selectedSet = imageSets[selectedTab.getAttribute('data-vehicle-gallery')];
      if (!selectedSet) return;
      var imageDirectory = featuredImage.getAttribute('src').replace(/[^/]+$/, '');
      gallery.querySelectorAll('img').forEach(function (image, index) {
        if (selectedSet[index]) image.src = imageDirectory + selectedSet[index];
      });
      gallery.scrollLeft = 0;
      var pagination = tabList.parentElement.querySelector('.vehicle-amenities-pagination');
      if (pagination) pagination.querySelectorAll('button').forEach(function (dot, index) { dot.classList.toggle('is-active', index === 0); });
    });
  });
}());
