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
  var bookingRulesModal = document.createElement('div');
  bookingRulesModal.className = 'booking-rules-modal';
  bookingRulesModal.hidden = true;
  bookingRulesModal.innerHTML = '<div class="booking-rules-dialog" role="dialog" aria-modal="true" aria-labelledby="booking-rules-title" tabindex="-1"><header class="booking-rules-header"><h2 id="booking-rules-title">Quy định khi đặt vé</h2><button class="booking-rules-close" type="button" aria-label="Đóng">×</button></header><div class="booking-rules-scroll"><section class="booking-rules-content"><div class="booking-rules-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 3h6v4H9zM8 13l2.5 2.5L16 10"/></svg></div><h3>Quy định &amp; lưu ý quan trọng</h3><div class="booking-rules-divider"><span></span></div><section class="booking-rules-group"><h4><span>1</span>Xe 21 Cabin</h4><ul><li>Tất cả giường đều cùng kích thước 1.75m x 0.8m, nằm 01 người tính giá đơn, nằm 02 người tính giá đôi.</li><li>Riêng giường S6 kích thước 1.5m x 0.8m, chỉ 01 người nằm, bán giá đơn, không bán giá đôi.</li></ul></section><section class="booking-rules-group"><h4><span>2</span>Thời gian đón trả</h4><ul><li>Tất cả thời gian trên hệ thống chỉ là <strong><em>“dự kiến”</em></strong>, còn tùy thuộc vào tình hình giao thông và các vấn đề phát sinh ngoài ý muốn, đặc biệt là các ngày cao điểm như <strong><em>cuối tuần, lễ, tết...</em></strong></li><li>Tài xế sẽ luôn gọi trước cho quý khách để hẹn giờ trước khi đến đón.</li></ul></section><section class="booking-rules-group"><h4><span>3</span>Hóa đơn</h4><ul><li>Tất cả các vé đều chỉ xuất <strong><em>Vé điện tử</em></strong>, có giá trị khấu trừ VAT giống như hóa đơn VAT và chỉ được phát hành sau khi quý khách đã hoàn tất chuyến đi từ 1-2 ngày (Không tính thứ 7, chủ nhật).</li></ul></section><section class="booking-rules-group"><h4><span>4</span>Chính sách hủy vé, hoàn tiền</h4><div class="booking-rules-subheading">A. Các trường hợp đổi trả vé được hoàn 100%:</div><ul><li>Từ 1 - 3 vé: trước 2 tiếng so với giờ đón khách</li><li>Từ 4 - 10 vé: trước 12 tiếng so với giờ đón khách</li><li>Từ 11 - 20 vé: trước 24 tiếng so với giờ đón khách</li><li>Từ 21 vé trở lên: trước 48 tiếng so với giờ đón khách</li><li>Vé mua sát giờ: trong vòng 30 phút so với giờ xe khởi hành</li></ul><div class="booking-rules-subheading">B. Các trường hợp đổi trả vé được hoàn 50%:</div><ul><li>Trong vòng 2 tiếng trước giờ xe khởi hành đến tối đa 30 phút sau giờ xe khởi hành</li></ul><div class="booking-rules-note">Quý khách vui lòng đọc kỹ quy định trước khi đặt vé để hành trình thuận lợi và thoải mái hơn.</div></section></section></div><div class="booking-rules-footer"><button class="booking-rules-continue" type="button"><span aria-hidden="true">✓</span>Tôi đã đọc và tiếp tục đặt vé</button></div></div></div>';
  document.body.appendChild(bookingRulesModal);
  var bookingRulesDialog = bookingRulesModal.querySelector('.booking-rules-dialog');
  var bookingRulesHeaderTitle = bookingRulesModal.querySelector('.booking-rules-header h2');
  var bookingRulesScroll = bookingRulesModal.querySelector('.booking-rules-scroll');
  var bookingRulesFooter = bookingRulesModal.querySelector('.booking-rules-footer');
  var bookingRulesClose = bookingRulesModal.querySelector('.booking-rules-close');
  var bookingRulesContinue = bookingRulesModal.querySelector('.booking-rules-continue');
  var bookingPolicyModal = document.createElement('div');
  bookingPolicyModal.className = 'booking-policy-modal';
  bookingPolicyModal.hidden = true;
  bookingPolicyModal.innerHTML = '<section class="booking-policy-dialog" role="dialog" aria-modal="true" aria-labelledby="booking-policy-title"><header><h2 id="booking-policy-title">Quy định &amp; lưu ý quan trọng</h2><button type="button" class="booking-policy-close" aria-label="Đóng">×</button></header><div class="booking-policy-scroll"></div></section>';
  var bookingPolicyContent = bookingRulesScroll.cloneNode(true);
  bookingPolicyContent.querySelectorAll('.booking-rules-icon, .booking-rules-content>h3, .booking-rules-divider').forEach(function (element) { element.remove(); });
  bookingPolicyModal.querySelector('.booking-policy-scroll').appendChild(bookingPolicyContent);
  document.body.appendChild(bookingPolicyModal);
  var bookingPolicyClose = bookingPolicyModal.querySelector('.booking-policy-close');
  var bookingPrivacyModal = document.createElement('div');
  bookingPrivacyModal.className = 'booking-privacy-modal';
  bookingPrivacyModal.hidden = true;
  bookingPrivacyModal.innerHTML = '<section class="booking-privacy-dialog" role="dialog" aria-modal="true" aria-labelledby="booking-privacy-title"><header><h2 id="booking-privacy-title">Chính sách bảo mật</h2><button type="button" class="booking-privacy-close" aria-label="Đóng">×</button></header><div class="booking-privacy-content"><section><h3>1. Thông tin chúng tôi thu thập</h3><p>Khi quý khách đặt vé, chúng tôi thu thập họ tên, số điện thoại, email (nếu có), điểm đón/trả và các thông tin cần thiết để phục vụ chuyến đi. Trường hợp quý khách yêu cầu xuất hóa đơn, chúng tôi thu thập thêm mã số thuế, tên và địa chỉ công ty.</p></section><section><h3>2. Mục đích sử dụng</h3><p>Thông tin chỉ được dùng để: xác nhận và quản lý đơn vé; liên hệ với quý khách về chuyến đi; xuất hóa đơn hoặc vé điện tử theo yêu cầu; xử lý khiếu nại, hoàn/hủy vé.</p></section><section><h3>3. Chia sẻ thông tin</h3><p>Chúng tôi chỉ chia sẻ thông tin cần thiết cho nhà xe vận chuyển chuyến đi của quý khách để họ thực hiện dịch vụ. Ngoài ra, chúng tôi không bán, không trao đổi thông tin của quý khách cho bên thứ ba, trừ khi có yêu cầu của cơ quan nhà nước có thẩm quyền.</p></section><section><h3>4. Lưu trữ và bảo mật</h3><p>Thông tin được lưu trên hệ thống của chúng tôi trong thời gian cần thiết cho việc chăm sóc khách hàng và nghĩa vụ lưu trữ chứng từ theo quy định. Chúng tôi áp dụng các biện pháp kỹ thuật hợp lý để bảo vệ dữ liệu khỏi truy cập trái phép.</p></section><section><h3>5. Quyền của quý khách</h3><p>Quý khách có quyền yêu cầu xem, chỉnh sửa hoặc xóa thông tin cá nhân của mình bằng cách liên hệ tổng đài hỗ trợ. Một số thông tin gắn với chứng từ đã phát hành có thể phải giữ lại theo quy định của pháp luật.</p></section><p class="booking-privacy-note"><em>Bằng việc tích vào ô đồng ý, quý khách xác nhận đã đọc và chấp thuận nội dung trên.</em></p></div><footer><button type="button" class="booking-privacy-acknowledge">Đã hiểu</button></footer></section>';
  document.body.appendChild(bookingPrivacyModal);
  var bookingPrivacyClose = bookingPrivacyModal.querySelector('.booking-privacy-close');
  function closeBookingPrivacy() {
    bookingPrivacyModal.hidden = true;
  }
  var bookingSuccessModal = document.createElement('div');
  bookingSuccessModal.className = 'booking-success-modal';
  bookingSuccessModal.hidden = true;
  bookingSuccessModal.innerHTML = '<section class="booking-success-dialog" role="dialog" aria-modal="true" aria-labelledby="booking-success-title"><div class="booking-success-mark" aria-hidden="true">✓</div><h2 id="booking-success-title">Đặt chỗ thành công</h2><p class="booking-success-subtitle">Nhân viên sẽ liên hệ xác nhận trong ít phút</p><p class="booking-success-reference">Mã tra cứu: <strong></strong></p><div class="booking-success-details"><div><span>Hành khách</span><strong data-success="name"></strong></div><div><span>Điện thoại</span><strong data-success="phone"></strong></div><div><span>Tuyến</span><strong data-success="route"></strong></div><div><span>Khởi hành</span><strong data-success="departure"></strong></div><div><span>Loại xe</span><strong data-success="vehicle"></strong></div><div><span>Loại vé</span><strong data-success="ticket"></strong></div><div><span>Điểm đón</span><strong data-success="pickup"></strong></div><div><span>Điểm trả</span><strong data-success="dropoff"></strong></div><div class="booking-success-total"><span>Tổng tiền</span><strong data-success="total"></strong></div></div><div class="booking-success-actions"><button type="button" class="booking-success-return">Đặt vé khứ hồi</button><a href="tel:1900575725" class="booking-success-lookup">Gọi hỗ trợ</a><a class="booking-success-home"></a></div></section>';
  document.body.appendChild(bookingSuccessModal);
  var bookingSuccessReference = bookingSuccessModal.querySelector('.booking-success-reference strong');
  var bookingSuccessPending = null;
  var bookingSubmitInProgress = false;
  var bookingSubmitTimer = 0;
  var bookingSuccessHome = bookingSuccessModal.querySelector('.booking-success-home');
  bookingSuccessHome.href = window.vanMinhBookingConfig && window.vanMinhBookingConfig.homeUrl ? window.vanMinhBookingConfig.homeUrl : '/';
  bookingSuccessHome.textContent = 'Về trang chủ';
  function bookingOrderDetails() {
    var heading = document.querySelector('.results-content > h1');
    var routeText = heading ? heading.textContent.trim() : '';
    var routeMatch = routeText.match(/Từ\s+(.+?)\s+Đi\s+(.+?)(?:\s+-\s+Nhà Xe|$)/i);
    var form = bookingPassenger.querySelector('form');
    var vehicleHeading = bookingSelectedCard && bookingSelectedCard.querySelector('.bus-result-heading h2');
    var priceNode = bookingSelectedCard && bookingSelectedCard.querySelector('.bus-result-price strong');
    var unitPrice = priceNode ? parseInt(priceNode.textContent.replace(/[^\d]/g, ''), 10) || 0 : 0;
    var departureDate = new Date(bookingCalendarSelected + 'T12:00:00');
    var weekday = Number.isNaN(departureDate.getTime()) ? '' : new Intl.DateTimeFormat('vi-VN', { weekday: 'long' }).format(departureDate);
    var pickup = form.elements.pickup.selectedOptions[0];
    var dropoff = form.elements.dropoff.selectedOptions[0];
    var random = new Uint32Array(1);
    if (window.crypto && window.crypto.getRandomValues) window.crypto.getRandomValues(random);
    else random[0] = Math.floor(Math.random() * 0xffffffff);
    var reference = 'VM' + String(random[0] % 1000000).padStart(6, '0');
    return {
      reference: reference,
      name: form.elements.name.value.trim(),
      phone: form.elements.phone.value.trim(),
      route: routeMatch ? routeMatch[1] + ' → ' + routeMatch[2] : routeText,
      departure: bookingSelectedTime + ' · ' + (weekday ? weekday.charAt(0).toUpperCase() + weekday.slice(1) + ', ' : '') + formatBookingDate(bookingCalendarSelected),
      vehicle: vehicleHeading ? vehicleHeading.textContent.trim() : '',
      ticket: 'Giường Đơn × ' + bookingPassengerCount,
      pickup: pickup ? pickup.textContent.trim() : '',
      dropoff: dropoff ? dropoff.textContent.trim() : '',
      total: (unitPrice * bookingPassengerCount).toLocaleString('vi-VN') + 'đ',
      invoice: invoiceCheckbox.checked ? {
        taxId: invoiceFields.querySelector('[name="tax_id"]').value.trim(),
        company: invoiceFields.querySelector('[name="company"]').value.trim(),
        address: invoiceFields.querySelector('[name="company_address"]').value.trim(),
        buyer: invoiceFields.querySelector('[name="buyer"]').value.trim(),
        email: invoiceFields.querySelector('[name="invoice_email"]').value.trim()
      } : null
    };
  }
  function bookingOrderMessage(details) {
    return [
      'Mã tra cứu: ' + details.reference,
      'Hành khách: ' + details.name,
      'Điện thoại: ' + details.phone,
      'Tuyến: ' + details.route,
      'Khởi hành: ' + details.departure,
      'Loại xe: ' + details.vehicle,
      'Loại vé: ' + details.ticket,
      'Điểm đón: ' + details.pickup,
      'Điểm trả: ' + details.dropoff,
      'Tổng tiền: ' + details.total,
      details.invoice ? 'Thông tin hóa đơn: MST ' + details.invoice.taxId + '; ' + details.invoice.company + '; ' + details.invoice.address + '; người mua ' + details.invoice.buyer + '; email ' + details.invoice.email : ''
    ].filter(Boolean).join('\n');
  }
  function showBookingSubmitFeedback(message, isError) {
    bookingSubmitInProgress = false;
    window.clearTimeout(bookingSubmitTimer);
    var feedback = bookingPassenger.querySelector('.booking-submit-feedback');
    feedback.textContent = message;
    feedback.hidden = false;
    feedback.classList.toggle('is-error', Boolean(isError));
    var button = bookingRulesFooter.querySelector('.booking-passenger-order');
    if (button) {
      button.disabled = false;
      button.textContent = 'Đặt Chỗ';
    }
  }
  function populateContactFormField(field, value) {
    if (!value || field.disabled || /submit|button|file|hidden/i.test(field.type || '')) return;
    if (field.type === 'checkbox' || field.type === 'radio') {
      field.checked = field.value === value;
    } else if (field.tagName === 'SELECT') {
      var option = Array.from(field.options).find(function (item) { return item.value === value || item.textContent.trim() === value; });
      if (option) field.value = option.value;
    } else {
      field.value = value;
    }
    field.dispatchEvent(new Event('input', { bubbles: true }));
    field.dispatchEvent(new Event('change', { bubbles: true }));
  }
  function submitBookingToContactForm7() {
    var wrapper = document.querySelector('#booking-cf7-transport');
    var contactForm = wrapper && wrapper.querySelector('.wpcf7 form');
    var configuredFormId = window.vanMinhBookingConfig && Number(window.vanMinhBookingConfig.cf7FormId);
    var button = bookingRulesFooter.querySelector('.booking-passenger-order');
    var status = wrapper && wrapper.querySelector('.wpcf7-response-output');
    if (!configuredFormId || !contactForm) {
      showBookingSubmitFeedback('Chưa cấu hình biểu mẫu Contact Form 7 đặt vé. Vui lòng chọn biểu mẫu trong Cài đặt → Tổng quan.', true);
      return;
    }
    var details = bookingOrderDetails();
    var message = bookingOrderMessage(details);
    var aliases = [
      [/^(your-)?name$|full.?name|customer|passenger|ho.?ten|ten.?khach/i, details.name],
      [/^(your-)?(tel|phone)$|mobile|dien.?thoai/i, details.phone],
      [/^(your-)?email$|mail/i, details.invoice ? details.invoice.email : ''],
      [/message|content|note|description|noi.?dung/i, message],
      [/^(your-)?subject$|title|chu.?de/i, 'Đặt vé ' + details.route],
      [/route|tuyen/i, details.route],
      [/pickup|boarding|diem.?don/i, details.pickup],
      [/drop.?off|destination|diem.?tra/i, details.dropoff],
      [/vehicle|bus|loai.?xe/i, details.vehicle],
      [/departure.?time|trip.?time|gio.?di/i, bookingSelectedTime],
      [/departure.?date|travel.?date|ngay.?di/i, bookingCalendarSelected],
      [/quantity|ticket.?count|so.?ve/i, String(bookingPassengerCount)],
      [/total|amount|tong.?tien/i, details.total],
      [/reference|order.?id|ma.?tra.?cuu/i, details.reference],
      [/tax.?id|tax|ma.?so.?thue/i, details.invoice ? details.invoice.taxId : ''],
      [/company.?address|address|dia.?chi/i, details.invoice ? details.invoice.address : ''],
      [/company|organization|cong.?ty/i, details.invoice ? details.invoice.company : ''],
      [/buyer|purchaser|nguoi.?mua/i, details.invoice ? details.invoice.buyer : '']
    ];
    contactForm.querySelectorAll('input[name],textarea[name],select[name]').forEach(function (field) {
      var fieldName = field.name.replace(/^.*\[([^\]]+)\]$/, '$1');
      var match = aliases.find(function (alias) { return alias[0].test(fieldName); });
      if (match) populateContactFormField(field, match[1]);
    });
    if (status) status.textContent = '';
    contactForm.noValidate = true;
    bookingSuccessPending = details;
    bookingSubmitInProgress = true;
    if (button) {
      button.disabled = true;
      button.textContent = 'Đang gửi…';
    }
    bookingPassenger.querySelector('.booking-submit-feedback').hidden = true;
    var submit = contactForm.querySelector('[type="submit"]');
    if (typeof contactForm.requestSubmit === 'function') contactForm.requestSubmit(submit || undefined);
    else if (submit) submit.click();
    else contactForm.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
    window.clearTimeout(bookingSubmitTimer);
    bookingSubmitTimer = window.setTimeout(function () {
      if (bookingSubmitInProgress) showBookingSubmitFeedback('Chưa nhận được phản hồi từ Contact Form 7. Vui lòng thử lại sau.', true);
    }, 20000);
  }
  function showBookingSuccess() {
    if (!bookingSuccessPending) return;
    bookingSubmitInProgress = false;
    window.clearTimeout(bookingSubmitTimer);
    var details = bookingSuccessPending;
    bookingSuccessReference.textContent = details.reference;
    bookingSuccessModal.querySelectorAll('[data-success]').forEach(function (field) {
      field.textContent = details[field.dataset.success] || '';
    });
    bookingSuccessModal.hidden = false;
    bookingSuccessModal.querySelector('.booking-success-return').focus();
  }
  var bookingCalendar = document.createElement('section');
  bookingCalendar.className = 'booking-calendar-stage';
  bookingCalendar.hidden = true;
  bookingCalendar.innerHTML = '<div class="booking-calendar-steps" aria-label="Bước 1 trên 4"><span class="is-current">1</span><i></i><span>2</span><i></i><span>3</span><i></i><span>4</span></div><h3>Chọn ngày đi</h3><div class="booking-calendar-panel"><div class="booking-calendar-monthbar"><button type="button" class="booking-calendar-prev" aria-label="Tháng trước">‹</button><strong></strong><button type="button" class="booking-calendar-next" aria-label="Tháng sau">›</button></div><div class="booking-calendar-weekdays"><span>T2</span><span>T3</span><span>T4</span><span>T5</span><span>T6</span><span>T7</span><span>CN</span></div><div class="booking-calendar-days" role="group" aria-label="Chọn ngày"></div></div>';
  bookingRulesDialog.insertBefore(bookingCalendar, bookingRulesFooter);
  var bookingConfirm = document.createElement('section');
  bookingConfirm.className = 'booking-confirm-stage';
  bookingConfirm.hidden = true;
  bookingConfirm.innerHTML = '<div class="booking-calendar-steps" aria-label="Bước 2 trên 4"><span class="is-done">1</span><i></i><span class="is-current">2</span><i></i><span>3</span><i></i><span>4</span></div><h3>Xác nhận chuyến đi</h3><div class="booking-confirm-panel"><article><small>Hãng Xe</small><strong class="booking-confirm-carrier">Văn Minh</strong></article><article><small>Tuyến Đường</small><strong class="booking-confirm-route"></strong></article><article><small>Loại Xe</small><strong class="booking-confirm-vehicle"></strong></article><article><small>Ngày đi</small><strong class="booking-confirm-date"></strong><button class="booking-confirm-change" type="button">Thay đổi</button></article></div>';
  bookingRulesDialog.insertBefore(bookingConfirm, bookingRulesFooter);
  var bookingTrips = document.createElement('section');
  bookingTrips.className = 'booking-trips-stage';
  bookingTrips.hidden = true;
  bookingTrips.innerHTML = '<div class="booking-calendar-steps" aria-label="Bước 3 trên 4"><span class="is-done">1</span><i></i><span class="is-done">2</span><i></i><span class="is-current">3</span><i></i><span>4</span></div><h3>Chọn giờ xuất bến</h3><div class="booking-trips-list"></div>';
  bookingRulesDialog.insertBefore(bookingTrips, bookingRulesFooter);
  var bookingTripsList = bookingTrips.querySelector('.booking-trips-list');
  var bookingPassenger = document.createElement('section');
  bookingPassenger.className = 'booking-passenger-stage';
  bookingPassenger.hidden = true;
  bookingPassenger.innerHTML = '<div class="booking-calendar-steps" aria-label="Bước 4 trên 4"><span class="is-done">1</span><i></i><span class="is-done">2</span><i></i><span class="is-done">3</span><i></i><span class="is-current">4</span></div><h3>Nhập thông tin</h3><form class="booking-passenger-form"><div class="booking-passenger-notice"><strong><span aria-hidden="true">!</span>Lưu ý quan trọng</strong><button type="button" class="booking-passenger-notice-toggle">Xem chi tiết</button><p hidden>Tất cả thời gian trên hệ thống là dự kiến. Hành khách vui lòng kiểm tra kỹ thông tin chuyến, điểm đón và điểm trả trước khi đặt vé. Tài xế sẽ liên hệ trước giờ đón.</p></div><div class="booking-passenger-quantity"><div><strong>Giường Đơn</strong><b class="booking-passenger-unit-price"></b></div><div class="booking-passenger-stepper"><button type="button" class="booking-passenger-minus" aria-label="Giảm số vé">−</button><output>0</output><button type="button" class="booking-passenger-plus" aria-label="Tăng số vé">+</button></div></div><div class="booking-passenger-total"><strong>Tổng thanh toán</strong><b>0 đ</b></div><div class="booking-passenger-fields"><label><span class="screen-reader-text">Điểm đón</span><select name="pickup" required><option value="">Chọn điểm đón *</option></select></label><label><span class="screen-reader-text">Điểm trả</span><select name="dropoff" required><option value="">Chọn điểm trả *</option></select></label><label class="booking-phone-field"><span class="screen-reader-text">Số điện thoại</span><input name="phone" type="tel" inputmode="numeric" autocomplete="tel" maxlength="10" placeholder="Nhập số điện thoại *" required pattern="[0-9]{10}" aria-describedby="booking-phone-error"><small id="booking-phone-error" class="booking-phone-error" hidden>Số điện thoại phải là 10 số</small></label><label><span class="screen-reader-text">Họ tên</span><input name="name" type="text" autocomplete="name" placeholder="Nhập họ tên *" required></label></div><label class="booking-passenger-check"><input type="checkbox" name="e_invoice"><span>Xuất vé điện tử</span></label><label class="booking-passenger-check booking-passenger-consent"><input type="checkbox" name="privacy" required><span>Tôi đã đọc, hiểu rõ <a href="#privacy-policy">Chính sách bảo mật</a> và đồng ý cho phép xử lý các thông tin cần thiết nhằm phục vụ việc cung cấp dịch vụ.</span></label></form>';
  bookingPassenger.querySelector('.booking-passenger-form').insertAdjacentHTML('beforeend', '<p class="booking-submit-feedback" role="status" hidden></p>');
  bookingPassenger.querySelector('.booking-passenger-consent a').addEventListener('click', function (event) {
    event.preventDefault();
    bookingPrivacyModal.hidden = false;
    bookingPrivacyModal.querySelector('.booking-privacy-close').focus();
  });
  bookingPassenger.querySelector('[name="e_invoice"] + span').textContent = 'Xuất hóa đơn VAT';
  bookingPassenger.querySelector('[name="e_invoice"]').closest('label').insertAdjacentHTML('afterend', '<div class="booking-invoice-fields" hidden><div class="booking-invoice-tax"><input name="tax_id" type="text" inputmode="numeric" autocomplete="off" placeholder="Mã số thuế *"><button type="button" aria-label="Tra cứu mã số thuế"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.3"></circle><path d="m16 16 4.5 4.5"></path></svg></button></div><input name="company" type="text" autocomplete="organization" placeholder="Tên công ty *"><input name="company_address" type="text" autocomplete="street-address" placeholder="Địa chỉ công ty *"><div class="booking-invoice-extra"><input name="buyer" type="text" placeholder="Tên người mua hàng"><input name="invoice_email" type="email" autocomplete="email" placeholder="Email nhận hóa đơn *"></div></div>');
  var invoiceCheckbox = bookingPassenger.querySelector('[name="e_invoice"]');
  var invoiceFields = bookingPassenger.querySelector('.booking-invoice-fields');
  invoiceCheckbox.addEventListener('change', function () {
    invoiceFields.hidden = !invoiceCheckbox.checked;
    invoiceFields.querySelectorAll('input').forEach(function (input) {
      input.required = invoiceCheckbox.checked && input.name !== 'buyer';
    });
    updatePassengerTotal();
  });
  bookingRulesDialog.insertBefore(bookingPassenger, bookingRulesFooter);
  var bookingStopsModal = document.createElement('div');
  bookingStopsModal.className = 'booking-stops-modal';
  bookingStopsModal.hidden = true;
  bookingStopsModal.innerHTML = '<section class="booking-stops-dialog" role="dialog" aria-modal="true" aria-labelledby="booking-stops-title"><header><h2 id="booking-stops-title">Xem trước điểm đón &amp; trả</h2><button type="button" class="booking-stops-close" aria-label="Đóng">×</button></header><div class="booking-stops-tabs"><button type="button" class="is-active" data-stop-kind="pickup">Điểm đón</button><button type="button" data-stop-kind="dropoff">Điểm trả</button></div><ul class="booking-stops-list"></ul></section>';
  document.body.appendChild(bookingStopsModal);
  var bookingStopsList = bookingStopsModal.querySelector('.booking-stops-list');
  var bookingStopsClose = bookingStopsModal.querySelector('.booking-stops-close');
  var bookingSelectedCard = null;
  var bookingSelectedTime = '';
  var bookingSelectedTrip = null;
  var bookingPassengerCount = 0;
  var bookingCalendarMonth = bookingCalendar.querySelector('.booking-calendar-monthbar strong');
  var bookingCalendarDays = bookingCalendar.querySelector('.booking-calendar-days');
  var bookingCalendarMonthDate;
  var bookingCalendarSelected = '';
  var bookingCalendarMode = false;
  var bookingRulesReturnFocus = null;
  var bookingRulesTarget = '';
  var bookingRulesAction = null;
  function closeBookingRules() {
    bookingRulesModal.hidden = true;
    document.body.classList.remove('booking-rules-open');
    bookingCalendarMode = false;
    bookingRulesDialog.classList.remove('is-calendar');
    bookingRulesScroll.hidden = false;
    bookingCalendar.hidden = true;
    bookingConfirm.hidden = true;
    bookingTrips.hidden = true;
    bookingPassenger.hidden = true;
    bookingRulesHeaderTitle.textContent = 'Quy định khi đặt vé';
    bookingRulesFooter.innerHTML = '<button class="booking-rules-continue" type="button"><span aria-hidden="true">✓</span>Tôi đã đọc và tiếp tục đặt vé</button>';
    bookingRulesContinue = bookingRulesFooter.querySelector('.booking-rules-continue');
    if (bookingRulesReturnFocus) bookingRulesReturnFocus.focus();
  }
  function localDateString(dateValue) {
    return dateValue.getFullYear() + '-' + String(dateValue.getMonth() + 1).padStart(2, '0') + '-' + String(dateValue.getDate()).padStart(2, '0');
  }
  function renderBookingCalendar() {
    var year = bookingCalendarMonthDate.getFullYear();
    var month = bookingCalendarMonthDate.getMonth();
    bookingCalendarMonth.textContent = 'Tháng ' + String(month + 1).padStart(2, '0') + '/' + year;
    bookingCalendarDays.innerHTML = '';
    var firstWeekday = (new Date(year, month, 1).getDay() + 6) % 7;
    var daysInMonth = new Date(year, month + 1, 0).getDate();
    for (var blank = 0; blank < firstWeekday; blank += 1) {
      var emptyDay = document.createElement('span');
      emptyDay.className = 'booking-calendar-empty';
      bookingCalendarDays.appendChild(emptyDay);
    }
    var minimumDate = localDateString(new Date());
    for (var day = 1; day <= daysInMonth; day += 1) {
      var dateValue = year + '-' + String(month + 1).padStart(2, '0') + '-' + String(day).padStart(2, '0');
      var dayButton = document.createElement('button');
      dayButton.type = 'button';
      dayButton.className = 'booking-calendar-day';
      dayButton.textContent = String(day);
      dayButton.dataset.date = dateValue;
      dayButton.disabled = dateValue < minimumDate;
      if (dateValue === bookingCalendarSelected) dayButton.classList.add('is-selected');
      bookingCalendarDays.appendChild(dayButton);
    }
    bookingCalendar.querySelector('.booking-calendar-prev').disabled = year < new Date().getFullYear() || (year === new Date().getFullYear() && month <= new Date().getMonth());
  }
  function showBookingCalendar() {
    if (!bookingCalendarMode) {
      var today = new Date();
      var queryDate = new URLSearchParams(window.location.search).get('ngay');
      var dateInput = document.querySelector('.results-search-form [name="departure"]');
      var candidate = queryDate || (dateInput && dateInput.value) || localDateString(today);
      var parsedDate = /^\d{4}-\d{2}-\d{2}$/.test(candidate) ? new Date(candidate + 'T00:00:00') : today;
      if (candidate < localDateString(today)) candidate = localDateString(today);
      bookingCalendarSelected = candidate;
      bookingCalendarMonthDate = new Date(parsedDate.getFullYear(), parsedDate.getMonth(), 1);
      if (bookingCalendarSelected === localDateString(today) && parsedDate < today) bookingCalendarMonthDate = new Date(today.getFullYear(), today.getMonth(), 1);
      bookingCalendarMode = true;
    }
    bookingRulesScroll.hidden = true;
    bookingCalendar.hidden = false;
    bookingConfirm.hidden = true;
    bookingTrips.hidden = true;
    bookingRulesHeaderTitle.textContent = '';
    bookingRulesDialog.classList.add('is-calendar');
    bookingRulesFooter.innerHTML = '<button class="booking-calendar-cancel" type="button">Hủy</button><button class="booking-calendar-continue" type="button">Tiếp tục</button>';
    renderBookingCalendar();
    bookingRulesModal.querySelector('.booking-calendar-continue').focus();
  }
  function formatBookingDate(dateValue) {
    var parts = dateValue.split('-');
    return parts.length === 3 ? parts[2] + '/' + parts[1] + '/' + parts[0] : dateValue;
  }
  function showBookingConfirmation() {
    var routeHeading = document.querySelector('.results-content > h1');
    var routeText = routeHeading ? routeHeading.textContent.trim() : '';
    var routeMatch = routeText.match(/Từ\s+(.+?)\s+Đi\s+(.+?)(?:\s+-\s+Nhà Xe|$)/i);
    var vehicleHeading = bookingSelectedCard && bookingSelectedCard.querySelector('.bus-result-heading h2');
    bookingConfirm.querySelector('.booking-confirm-route').textContent = routeMatch ? routeMatch[1] + ' → ' + routeMatch[2] : routeText;
    bookingConfirm.querySelector('.booking-confirm-vehicle').textContent = vehicleHeading ? vehicleHeading.textContent.trim() : '';
    bookingConfirm.querySelector('.booking-confirm-date').textContent = formatBookingDate(bookingCalendarSelected);
    bookingCalendar.hidden = true;
    bookingConfirm.hidden = false;
    bookingTrips.hidden = true;
    bookingRulesFooter.innerHTML = '<button class="booking-confirm-back" type="button">Quay lại</button><button class="booking-confirm-continue" type="button">Tiếp tục</button>';
    bookingRulesModal.querySelector('.booking-confirm-continue').focus();
  }
  function showBookingTrips(preserveSelected) {
    if (!bookingSelectedCard) return;
    if (!preserveSelected) {
      bookingSelectedTime = '';
      bookingSelectedTrip = null;
    }
    bookingTripsList.innerHTML = '';
    var metadataText = bookingSelectedCard.querySelector('.bus-result-meta').textContent;
    var countMatch = metadataText.match(/(\d+)\s+chuyến/i);
    var timeMatch = metadataText.match(/(\d{1,2}:\d{2})\s*[–-]\s*(\d{1,2}:\d{2})/);
    var routeTitle = document.querySelector('.results-content > h1');
    var vehicleTitle = bookingSelectedCard.querySelector('.bus-result-heading h2');
    var isHanoiNgheAn38 = routeTitle && vehicleTitle && /Từ\s+Hà Nội\s+Đi\s+Nghệ An/i.test(routeTitle.textContent) && /Giường Nằm 38 Chỗ/i.test(vehicleTitle.textContent);
    var isHanoiNgheAn21 = routeTitle && vehicleTitle && /Từ\s+Hà Nội\s+Đi\s+Nghệ An/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isHanoiNgheAn32 = routeTitle && vehicleTitle && /Từ\s+Hà Nội\s+Đi\s+Nghệ An/i.test(routeTitle.textContent) && /Giường Nằm 32 Chỗ/i.test(vehicleTitle.textContent);
    var isHanoiNgheAn34 = routeTitle && vehicleTitle && /Từ\s+Hà Nội\s+Đi\s+Nghệ An/i.test(routeTitle.textContent) && /Giường Nằm 34 Chỗ/i.test(vehicleTitle.textContent);
    var isHanoiHaTinh21 = routeTitle && vehicleTitle && /Từ\s+Hà Nội\s+Đi\s+Hà Tĩnh/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isHanoiHaTinh38 = routeTitle && vehicleTitle && /Từ\s+Hà Nội\s+Đi\s+Hà Tĩnh/i.test(routeTitle.textContent) && /Giường Nằm 38 Chỗ/i.test(vehicleTitle.textContent);
    var isHanoiHaTinh32 = routeTitle && vehicleTitle && /Từ\s+Hà Nội\s+Đi\s+Hà Tĩnh/i.test(routeTitle.textContent) && /Giường Nằm 32 Chỗ/i.test(vehicleTitle.textContent);
    var isHanoiHaTinh34 = routeTitle && vehicleTitle && /Từ\s+Hà Nội\s+Đi\s+Hà Tĩnh/i.test(routeTitle.textContent) && /Giường Nằm 34 Chỗ/i.test(vehicleTitle.textContent);
    var isHanoiKyAnh21 = routeTitle && vehicleTitle && /Từ\s+Hà Nội\s+Đi\s+Kỳ Anh/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isKyAnhHanoi21 = routeTitle && vehicleTitle && /Từ\s+Kỳ Anh\s+Đi\s+Hà Nội/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isKyAnhHanoi38 = routeTitle && vehicleTitle && /Từ\s+Kỳ Anh\s+Đi\s+Hà Nội/i.test(routeTitle.textContent) && /Giường Nằm 38 Chỗ/i.test(vehicleTitle.textContent);
    var isKyAnhDaNang21 = routeTitle && vehicleTitle && /Từ\s+Kỳ Anh\s+Đi\s+Đà Nẵng/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isHanoiKyAnh38 = routeTitle && vehicleTitle && /Từ\s+Hà Nội\s+Đi\s+Kỳ Anh/i.test(routeTitle.textContent) && /Giường Nằm 38 Chỗ/i.test(vehicleTitle.textContent);
    var isHanoiQuangBinh21 = routeTitle && vehicleTitle && /Từ\s+Hà Nội\s+Đi\s+Quảng Bình/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isQuangBinhHanoi21 = routeTitle && vehicleTitle && /Từ\s+Quảng Bình\s+Đi\s+Hà Nội/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isQuangBinhNgheAn21 = routeTitle && vehicleTitle && /Từ\s+Quảng Bình\s+Đi\s+Nghệ An/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isQuangBinhHaTinh21 = routeTitle && vehicleTitle && /Từ\s+Quảng Bình\s+Đi\s+Hà Tĩnh/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isHanoiDaNang21 = routeTitle && vehicleTitle && /Từ\s+Hà Nội\s+Đi\s+Đà Nẵng/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isDaNangHanoi21 = routeTitle && vehicleTitle && /Từ\s+Đà Nẵng\s+Đi\s+Hà Nội/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isDaNangNgheAn21 = routeTitle && vehicleTitle && /Từ\s+Đà Nẵng\s+Đi\s+Nghệ An/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isDaNangHaTinh21 = routeTitle && vehicleTitle && /Từ\s+Đà Nẵng\s+Đi\s+Hà Tĩnh/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isDaNangKyAnh21 = routeTitle && vehicleTitle && /Từ\s+Đà Nẵng\s+Đi\s+Kỳ Anh/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isHaTinhHanoi21 = routeTitle && vehicleTitle && /Từ\s+Hà Tĩnh\s+Đi\s+Hà Nội/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isHaTinhHanoi38 = routeTitle && vehicleTitle && /Từ\s+Hà Tĩnh\s+Đi\s+Hà Nội/i.test(routeTitle.textContent) && /Giường Nằm 38 Chỗ/i.test(vehicleTitle.textContent);
    var isHaTinhHanoi34 = routeTitle && vehicleTitle && /Từ\s+Hà Tĩnh\s+Đi\s+Hà Nội/i.test(routeTitle.textContent) && /Giường Nằm 34 Chỗ/i.test(vehicleTitle.textContent);
    var isHaTinhHanoi32 = routeTitle && vehicleTitle && /Từ\s+Hà Tĩnh\s+Đi\s+Hà Nội/i.test(routeTitle.textContent) && /Giường Nằm 32 Chỗ/i.test(vehicleTitle.textContent);
    var isNgheAnHanoi21 = routeTitle && vehicleTitle && /Từ\s+Nghệ An\s+Đi\s+Hà Nội/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isNgheAnHanoi38 = routeTitle && vehicleTitle && /Từ\s+Nghệ An\s+Đi\s+Hà Nội/i.test(routeTitle.textContent) && /Giường Nằm 38 Chỗ/i.test(vehicleTitle.textContent);
    var isNgheAnHanoi34 = routeTitle && vehicleTitle && /Từ\s+Nghệ An\s+Đi\s+Hà Nội/i.test(routeTitle.textContent) && /Giường Nằm 34 Chỗ/i.test(vehicleTitle.textContent);
    var isNgheAnHanoi32 = routeTitle && vehicleTitle && /Từ\s+Nghệ An\s+Đi\s+Hà Nội/i.test(routeTitle.textContent) && /Giường Nằm 32 Chỗ/i.test(vehicleTitle.textContent);
    var isNgheAnHaTinh38 = routeTitle && vehicleTitle && /Từ\s+Nghệ An\s+Đi\s+Hà Tĩnh/i.test(routeTitle.textContent) && /Giường Nằm 38 Chỗ/i.test(vehicleTitle.textContent);
    var isNgheAnHaTinh34 = routeTitle && vehicleTitle && /Từ\s+Nghệ An\s+Đi\s+Hà Tĩnh/i.test(routeTitle.textContent) && /Giường Nằm 34 Chỗ/i.test(vehicleTitle.textContent);
    var isNgheAnHaTinh32 = routeTitle && vehicleTitle && /Từ\s+Nghệ An\s+Đi\s+Hà Tĩnh/i.test(routeTitle.textContent) && /Giường Nằm 32 Chỗ/i.test(vehicleTitle.textContent);
    var isHaTinhNgheAn38 = routeTitle && vehicleTitle && /Từ\s+Hà Tĩnh\s+Đi\s+Nghệ An/i.test(routeTitle.textContent) && /Giường Nằm 38 Chỗ/i.test(vehicleTitle.textContent);
    var isHaTinhNgheAn34 = routeTitle && vehicleTitle && /Từ\s+Hà Tĩnh\s+Đi\s+Nghệ An/i.test(routeTitle.textContent) && /Giường Nằm 34 Chỗ/i.test(vehicleTitle.textContent);
    var isHaTinhNgheAn32 = routeTitle && vehicleTitle && /Từ\s+Hà Tĩnh\s+Đi\s+Nghệ An/i.test(routeTitle.textContent) && /Giường Nằm 32 Chỗ/i.test(vehicleTitle.textContent);
    var isHaTinhQuangBinh21 = routeTitle && vehicleTitle && /Từ\s+Hà Tĩnh\s+Đi\s+Quảng Bình/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isHaTinhDaNang21 = routeTitle && vehicleTitle && /Từ\s+Hà Tĩnh\s+Đi\s+Đà Nẵng/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isNgheAnQuangBinh21 = routeTitle && vehicleTitle && /Từ\s+Nghệ An\s+Đi\s+Quảng Bình/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var isNgheAnDaNang21 = routeTitle && vehicleTitle && /Từ\s+Nghệ An\s+Đi\s+Đà Nẵng/i.test(routeTitle.textContent) && /Limousine 21 Phòng VIP/i.test(vehicleTitle.textContent);
    var exactSchedule = isHanoiNgheAn38 ? [
      { time: '08:00', pickup: 'Bến Xe Nước Ngầm' },
      { time: '09:45', pickup: 'Bến Xe Nước Ngầm' },
      { time: '10:55', pickup: 'Bến Xe Yên Nghĩa' },
      { time: '12:00', pickup: 'Bến Xe Nước Ngầm' },
      { time: '12:45', pickup: 'Bến Xe Nước Ngầm' },
      { time: '13:40', pickup: 'Bến Xe Nước Ngầm' },
      { time: '15:35', pickup: 'Bến Xe Nước Ngầm' },
      { time: '17:05', pickup: 'Bến Xe Nước Ngầm' },
      { time: '19:20', pickup: 'Bến Xe Nước Ngầm' },
      { time: '22:10', pickup: 'Bến Xe Nước Ngầm' },
      { time: '22:11', pickup: 'Bến Xe Nước Ngầm' },
      { time: '22:30', pickup: 'Bến Xe Nước Ngầm' },
      { time: '23:15', pickup: 'Bến Xe Nước Ngầm' },
      { time: '23:16', pickup: 'Bến Xe Nước Ngầm' },
      { time: '23:18', pickup: 'Bến Xe Nước Ngầm' }
    ] : isHanoiNgheAn21 ? [
      '08:30', '08:50', '09:20', '09:30', '10:00', '10:15', '11:00', '11:30', '11:45',
      '12:15', '12:15', '12:30', '13:00', '13:30', '13:45', '14:00', '14:30', '15:20',
      '15:25', '15:30', '15:40', '17:35', '18:00', '18:05', '19:00', '21:11', '22:00',
      '22:20', '22:25', '22:30', '23:10', '23:11', '23:12', '23:13', '23:15', '23:20'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Nước Ngầm' }; }) : isHanoiNgheAn32 ? [
      '09:00', '10:15', '11:30', '13:15', '14:25', '19:10', '22:15'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Nước Ngầm' }; }) : isHanoiNgheAn34 ? [
      '10:30', '11:30', '13:40', '14:20', '15:00', '18:00', '21:10', '22:35', '23:14', '23:15'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Nước Ngầm' }; }) : isHanoiHaTinh21 ? [
      '07:45', '08:50', '09:20', '09:30', '10:00', '10:15', '11:00', '12:30', '13:00',
      '14:00', '14:40', '15:25', '15:30', '16:30', '17:35', '18:00', '18:05', '19:00',
      '21:11', '22:00', '22:20', '23:10', '23:11', '23:12', '23:20', '23:25'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Nước Ngầm' }; }) : isHanoiHaTinh38 ? [
      '08:20', '09:45', '10:55', '12:00', '19:20', '22:10', '22:11'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Nước Ngầm' }; }) : isHanoiHaTinh32 ? [
      '09:00', '12:25', '15:45', '19:10'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Nước Ngầm' }; }) : isHanoiHaTinh34 ? [
      '09:00', '11:30', '14:25', '19:10'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Nước Ngầm' }; }) : isHanoiKyAnh21 ? [
      '08:50', '10:00', '15:30', '17:35', '18:05', '21:11', '23:20'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Nước Ngầm' }; }) : isHanoiKyAnh38 ? [
      '09:45', '22:10'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Nước Ngầm' }; }) : isHanoiQuangBinh21 ? [
      '08:50', '10:00', '17:35', '21:11', '23:20'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Nước Ngầm' }; }) : isHanoiDaNang21 ? [
      '09:30', '15:30', '17:35', '18:05', '22:00'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Nước Ngầm' }; }) : isNgheAnHanoi38 ? [
      { time: '00:30', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '06:45', pickup: 'Văn Phòng Cửa Lò' },
      { time: '07:35', pickup: 'Văn Phòng Cửa Lò' },
      { time: '07:40', pickup: 'Văn Phòng Cửa Lò' },
      { time: '08:15', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '11:35', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '12:30', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '13:30', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '14:15', pickup: 'Văn Phòng Cửa Lò' },
      { time: '15:30', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '22:45', pickup: 'Văn Phòng Cửa Lò' },
      { time: '22:45', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '23:00', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '23:05', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '23:30', pickup: 'Văn Phòng Cửa Lò' }
    ] : isNgheAnHanoi32 ? [
      { time: '09:30', pickup: 'Văn Phòng Cửa Lò' },
      { time: '10:15', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '22:45', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '23:00', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '23:00', pickup: 'Văn Phòng Cửa Lò' }
    ] : isNgheAnHanoi34 ? [
      { time: '00:45', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '06:45', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '08:15', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '10:05', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '10:10', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '11:05', pickup: 'Ngã Ba Hạnh Lâm - THC' },
      { time: '12:30', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '14:30', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '16:30', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '20:20', pickup: 'Ngã Ba Hạnh Lâm - THC' },
      { time: '23:30', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '23:30', pickup: 'Văn Phòng Cửa Lò' },
      { time: '23:45', pickup: 'Bến Xe Phía Đông - NA' }
    ] : isDaNangKyAnh21 ? [
      '12:30', '14:15', '14:30', '21:40', '21:45', '22:45'
    ].map(function (time) { return { time: time, pickup: 'BX Trung Tâm Đà Nẵng' }; }) : isDaNangHaTinh21 ? [
      '09:30', '12:30', '14:15', '14:30', '18:00', '21:40', '21:45', '22:45'
    ].map(function (time) { return { time: time, pickup: 'BX Trung Tâm Đà Nẵng' }; }) : isDaNangNgheAn21 ? [
      '09:30', '14:30', '18:00', '21:45', '22:45'
    ].map(function (time) { return { time: time, pickup: 'BX Trung Tâm Đà Nẵng' }; }) : isDaNangHanoi21 ? [
      '09:30', '12:30', '14:15', '14:30', '18:00', '21:40', '21:45', '22:45'
    ].map(function (time) { return { time: time, pickup: 'BX Trung Tâm Đà Nẵng' }; }) : isQuangBinhHaTinh21 ? [
      '12:00', '13:00', '20:50', '21:00'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe TP Đồng Hới - QB' }; }) : isQuangBinhNgheAn21 ? [
      '12:00', '13:00', '20:50', '21:00'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe TP Đồng Hới - QB' }; }) : isQuangBinhHanoi21 ? [
      '10:15', '12:00', '13:00', '20:50', '21:00'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe TP Đồng Hới - QB' }; }) : isKyAnhDaNang21 ? [
      '00:35', '01:35', '01:40', '02:10', '03:50', '23:15'
    ].map(function (time) { return { time: time, pickup: 'ĐL Formosa - KA' }; }) : isKyAnhHanoi38 ? [
      '08:30', '20:00'
    ].map(function (time) { return { time: time, pickup: 'ĐL Formosa - KA' }; }) : isKyAnhHanoi21 ? [
      { time: '03:40', pickup: 'ĐL Formosa - KA' },
      { time: '03:45', pickup: 'ĐL Formosa - KA' },
      { time: '04:45', pickup: 'ĐL Formosa - KA' },
      { time: '13:20', pickup: 'ĐL Formosa - KA' },
      { time: '14:20', pickup: 'ĐL Formosa - KA' },
      { time: '19:50', pickup: 'VP Kỳ Anh - KA' },
      { time: '20:45', pickup: 'ĐL Formosa - KA' },
      { time: '21:00', pickup: 'ĐL Formosa - KA' },
      { time: '22:10', pickup: 'ĐL Formosa - KA' },
      { time: '22:20', pickup: 'ĐL Formosa - KA' }
    ] : isHaTinhHanoi32 ? [
      '08:30', '21:20', '23:10'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Hà Tĩnh - HT' }; }) : isHaTinhHanoi38 ? [
      { time: '06:45', pickup: 'Bến Xe Hà Tĩnh - HT' },
      { time: '08:30', pickup: 'Bến Xe Hà Tĩnh - HT' },
      { time: '08:35', pickup: 'Bến Xe Hà Tĩnh - HT' },
      { time: '11:00', pickup: 'Bến Xe Hà Tĩnh - HT' },
      { time: '14:00', pickup: 'Bến Xe Hà Tĩnh - HT' },
      { time: '15:30', pickup: 'Bến Xe Hà Tĩnh - HT' },
      { time: '20:00', pickup: 'ĐL Formosa - KA' },
      { time: '21:30', pickup: 'Bến Xe Hà Tĩnh - HT' },
      { time: '22:00', pickup: 'Bến Xe Hà Tĩnh - HT' },
      { time: '22:15', pickup: 'Bến Xe Hà Tĩnh - HT' }
    ] : isHaTinhHanoi34 ? [
      '06:50', '08:35', '11:00', '12:00', '13:00', '15:00', '22:00', '22:15', '23:15'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Hà Tĩnh - HT' }; }) : isHaTinhHanoi21 ? [
      '01:45', '04:55', '05:00', '06:00', '07:00', '08:40', '10:00', '12:00', '12:00',
      '12:10', '13:05', '14:00', '14:25', '14:30', '15:10', '15:30', '21:20', '22:00',
      '22:15', '22:30', '23:20', '21:20', '23:30'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Hà Tĩnh - HT' }; }) : isHaTinhDaNang21 ? [
      '00:15', '00:20', '00:50', '02:20', '03:45', '15:45', '22:00', '23:15', '23:40'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Hà Tĩnh - HT' }; }) : isHaTinhQuangBinh21 ? [
      '03:35', '04:25', '14:35', '15:30'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Hà Tĩnh - HT' }; }) : isHaTinhNgheAn32 ? [
      '08:30', '21:30'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Hà Tĩnh - HT' }; }) : isHaTinhNgheAn34 ? [
      '06:50', '11:00', '15:00', '22:15', '23:15'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Hà Tĩnh - HT' }; }) : isHaTinhNgheAn38 ? [
      '06:45', '12:00', '12:05', '14:00', '15:30', '22:00', '22:15'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Hà Tĩnh - HT' }; }) : isNgheAnDaNang21 ? [
      '01:20', '02:30', '14:30', '20:30', '21:45', '22:45', '22:50', '23:20'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Phía Đông - NA' }; }) : isNgheAnQuangBinh21 ? [
      '02:45', '03:35', '13:30', '14:05'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Phía Đông - NA' }; }) : isNgheAnHaTinh32 ? [
      '09:00', '10:15', '18:05', '19:10'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Phía Đông - NA' }; }) : isNgheAnHaTinh34 ? [
      '07:35', '12:20', '13:40', '15:00', '15:05', '22:11', '23:14'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Phía Đông - NA' }; }) : isNgheAnHaTinh38 ? [
      '07:30', '09:45', '12:00', '15:10', '18:10', '21:10', '22:10', '22:14', '23:12', '23:19'
    ].map(function (time) { return { time: time, pickup: 'Bến Xe Phía Đông - NA' }; }) : isNgheAnHanoi21 ? [
      { time: '00:05', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '00:20', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '00:50', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '01:00', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '03:30', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '06:10', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '06:15', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '07:30', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '08:30', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '09:40', pickup: 'Cây Xăng Rạng - THC' },
      { time: '10:10', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '10:40', pickup: 'Cây Xăng Rạng - THC' },
      { time: '11:05', pickup: 'Ngã 3 Hạnh Lâm - THC' },
      { time: '11:30', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '12:30', pickup: 'Văn Phòng Cửa Lò' },
      { time: '13:40', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '13:45', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '14:00', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '15:30', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '15:55', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '16:00', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '17:00', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '18:15', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '21:20', pickup: 'Cây Răng Rạng - THC' },
      { time: '22:45', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '22:45', pickup: 'Văn Phòng Cửa Lò' },
      { time: '23:00', pickup: 'Bến Xe Phía Đông - NA' },
      { time: '23:00', pickup: 'Văn Phòng Cửa Lò' },
      { time: '23:30', pickup: 'Bến Xe Phía Đông - NA' }
    ] : null;
    var count = countMatch ? Math.max(1, parseInt(countMatch[1], 10)) : 1;
    var times = exactSchedule ? exactSchedule.map(function (trip) { return trip.time; }) : (timeMatch ? [timeMatch[1]] : ['08:00']);
    if (!exactSchedule && timeMatch && count > 1) {
      var start = parseInt(timeMatch[1].slice(0, 2), 10) * 60 + parseInt(timeMatch[1].slice(3), 10);
      var end = parseInt(timeMatch[2].slice(0, 2), 10) * 60 + parseInt(timeMatch[2].slice(3), 10);
      for (var i = 1; i < count; i += 1) {
        var minute = Math.round((start + (end - start) * i / (count - 1)) / 5) * 5;
        times.push(String(Math.floor(minute / 60) % 24).padStart(2, '0') + ':' + String(minute % 60).padStart(2, '0'));
      }
      times[times.length - 1] = timeMatch[2];
    }
    var pickups = Array.from(document.querySelectorAll('.route-pickup-list li strong')).map(function (node) { return node.textContent.trim(); });
    var dropoffs = Array.from(document.querySelectorAll('.route-dropoff-list li strong')).map(function (node) { return node.textContent.trim(); });
    var priceNode = bookingSelectedCard.querySelector('.bus-result-price strong');
    var price = priceNode ? priceNode.textContent.replace(/^Từ\s*/i, '').trim() : '';
    times.forEach(function (time, index) {
      var option = document.createElement('article');
      option.className = 'booking-trip-option';
      option.tabIndex = 0;
      option.setAttribute('aria-label', 'Chọn chuyến lúc ' + time);
      var row = document.createElement('div');
      row.className = 'booking-trip-row';
      var select = document.createElement('button');
      select.type = 'button';
      select.className = 'booking-trip-select';
      select.textContent = time;
      select.setAttribute('aria-pressed', 'false');
      var stopsToggle = document.createElement('button');
      stopsToggle.type = 'button';
      stopsToggle.className = 'booking-trip-stops-toggle';
      stopsToggle.textContent = 'Xem điểm đón trả';
      stopsToggle.setAttribute('aria-expanded', 'false');
      var fare = document.createElement('span');
      fare.className = 'booking-trip-fare';
      fare.textContent = 'Giường Đơn　' + price;
      row.append(select, stopsToggle, fare);
      var pickup = exactSchedule ? exactSchedule[index].pickup : (pickups.length ? pickups[index % pickups.length] : 'Điểm đón theo thông tin nhà xe');
      var stop = document.createElement('p');
      stop.className = 'booking-trip-stop';
      var pinIcon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
      pinIcon.setAttribute('viewBox', '0 0 24 24');
      pinIcon.setAttribute('aria-hidden', 'true');
      var pinPath = document.createElementNS('http://www.w3.org/2000/svg', 'path');
      pinPath.setAttribute('d', 'M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z');
      var pinCircle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
      pinCircle.setAttribute('cx', '12');
      pinCircle.setAttribute('cy', '10');
      pinCircle.setAttribute('r', '2.5');
      pinIcon.append(pinPath, pinCircle);
      stop.append(pinIcon, document.createTextNode(pickup));
      function selectTrip() {
        bookingTripsList.querySelectorAll('.booking-trip-option').forEach(function (item) {
          item.classList.remove('is-selected');
          item.setAttribute('aria-selected', 'false');
          item.querySelector('.booking-trip-select').setAttribute('aria-pressed', 'false');
        });
        option.classList.add('is-selected');
        option.setAttribute('aria-selected', 'true');
        select.setAttribute('aria-pressed', 'true');
        bookingSelectedTime = time;
        bookingSelectedTrip = { time: time, pickup: pickup, index: index };
        bookingRulesFooter.querySelector('.booking-trip-continue').disabled = false;
        bookingRulesFooter.querySelector('.booking-trip-message').textContent = 'Đã chọn chuyến ' + time;
      }
      select.addEventListener('click', selectTrip);
      option.addEventListener('click', function (event) {
        if (event.target.closest('button')) return;
        selectTrip();
      });
      option.addEventListener('keydown', function (event) {
        if ((event.key === 'Enter' || event.key === ' ') && !event.target.closest('button')) {
          event.preventDefault();
          selectTrip();
        }
      });
      stopsToggle.addEventListener('click', function () {
        renderBookingStops('pickup');
        bookingStopsModal.hidden = false;
        bookingStopsClose.focus();
      });
      option.append(row, stop);
      bookingTripsList.appendChild(option);
      if (bookingSelectedTrip && bookingSelectedTrip.index === index && bookingSelectedTrip.time === time) {
        option.classList.add('is-selected');
        option.setAttribute('aria-selected', 'true');
        select.setAttribute('aria-pressed', 'true');
      } else {
        option.setAttribute('aria-selected', 'false');
      }
    });
    bookingConfirm.hidden = true;
    bookingTrips.hidden = false;
    bookingPassenger.hidden = true;
    bookingRulesFooter.innerHTML = '<div class="booking-trip-footer-info"><span>Ngày đi: <strong>' + formatBookingDate(bookingCalendarSelected) + '</strong> <button class="booking-trip-change-date" type="button">✎ Sửa</button></span><b class="booking-trip-message">Vui lòng chọn chuyến</b></div><div class="booking-trip-footer-actions"><button class="booking-trip-back" type="button">Quay lại</button><button class="booking-trip-continue" type="button" disabled>Tiếp tục</button></div>';
    var tripContinue = bookingRulesModal.querySelector('.booking-trip-continue');
    tripContinue.disabled = !bookingSelectedTime;
    if (bookingSelectedTime) bookingRulesFooter.querySelector('.booking-trip-message').textContent = 'Đã chọn chuyến ' + bookingSelectedTime;
    tripContinue.focus();
  }
  function updatePassengerTotal() {
    var priceNode = bookingSelectedCard && bookingSelectedCard.querySelector('.bus-result-price strong');
    var price = priceNode ? parseInt(priceNode.textContent.replace(/[^\d]/g, ''), 10) || 0 : 0;
    bookingPassenger.querySelector('.booking-passenger-stepper output').textContent = String(bookingPassengerCount);
    bookingPassenger.querySelector('.booking-passenger-unit-price').textContent = price.toLocaleString('vi-VN') + ' đ';
    bookingPassenger.querySelector('.booking-passenger-total b').textContent = (price * bookingPassengerCount).toLocaleString('vi-VN') + ' đ';
    var orderButton = bookingRulesFooter.querySelector('.booking-passenger-order');
    if (orderButton) orderButton.disabled = bookingPassengerCount < 1 || !bookingPassenger.querySelector('form').checkValidity();
  }
  function renderStopPickerTrigger(trigger, entry, placeholder) {
    trigger.replaceChildren();
    if (!entry) {
      trigger.textContent = placeholder;
      trigger.setAttribute('aria-label', placeholder);
      return;
    }
    var icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    icon.setAttribute('viewBox', '0 0 24 24');
    icon.setAttribute('aria-hidden', 'true');
    var pin = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    pin.setAttribute('d', 'M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z');
    var center = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
    center.setAttribute('cx', '12');
    center.setAttribute('cy', '10');
    center.setAttribute('r', '2.5');
    icon.append(pin, center);
    var name = document.createElement('span');
    name.className = 'booking-stop-picker-name';
    name.textContent = entry.name;
    var kind = document.createElement('span');
    kind.className = 'booking-stop-picker-kind';
    kind.textContent = /^Bến Xe Nước Ngầm$/i.test(entry.name) ? '(Xuất bến)' : '(Trung chuyển)';
    trigger.append(icon, name, kind);
    trigger.setAttribute('aria-label', entry.name + ' ' + kind.textContent);
  }
  function fillPassengerStops(select, selector, placeholder, initialValue) {
    var previousValue = select.value;
    select.innerHTML = '';
    var first = document.createElement('option');
    first.value = '';
    first.textContent = placeholder;
    select.appendChild(first);
    var entries = Array.from(document.querySelectorAll(selector)).map(function (item) {
      var name = item.querySelector('strong');
      var address = item.querySelector('small');
      return { name: name ? name.textContent.trim() : item.textContent.trim(), address: address ? address.textContent.trim() : '' };
    }).filter(function (entry) { return entry.name; });
    entries.forEach(function (entry) {
      var option = document.createElement('option');
      option.value = entry.name;
      option.textContent = entry.name + (entry.address ? ' · ' + entry.address : '');
      option.selected = option.value === previousValue;
      select.appendChild(option);
    });
    if (initialValue && Array.from(select.options).some(function (option) { return option.value === initialValue; })) {
      select.value = initialValue;
    }
    var field = select.closest('label');
    if (!field) return;
    field.classList.add('booking-stop-picker');
    var trigger = field.querySelector('.booking-stop-picker-trigger');
    var list = field.querySelector('.booking-stop-picker-list');
    if (!trigger) {
      trigger = document.createElement('button');
      trigger.type = 'button';
      trigger.className = 'booking-stop-picker-trigger';
      trigger.setAttribute('aria-haspopup', 'listbox');
      trigger.setAttribute('aria-expanded', 'false');
      list = document.createElement('div');
      list.className = 'booking-stop-picker-list';
      list.setAttribute('role', 'listbox');
      field.append(trigger, list);
      trigger.addEventListener('click', function () {
        var opening = !field.classList.contains('is-open');
        document.querySelectorAll('.booking-stop-picker.is-open').forEach(function (openField) {
          openField.classList.remove('is-open');
          openField.querySelector('.booking-stop-picker-trigger').setAttribute('aria-expanded', 'false');
          openField.querySelector('.booking-stop-picker-list').hidden = true;
        });
        if (!opening) return;
        field.classList.add('is-open');
        trigger.setAttribute('aria-expanded', 'true');
        list.hidden = false;
        var rect = trigger.getBoundingClientRect();
        var maxHeight = Math.min(240, window.innerHeight - 24);
        var below = window.innerHeight - rect.bottom - 12;
        var above = rect.top - 12;
        list.style.left = Math.max(8, rect.left) + 'px';
        list.style.width = Math.min(rect.width, window.innerWidth - 16) + 'px';
        if (below >= Math.min(180, maxHeight) || below >= above) {
          list.style.top = (rect.bottom + 6) + 'px';
          list.style.maxHeight = Math.max(100, Math.min(maxHeight, below - 6)) + 'px';
        } else {
          var height = Math.max(100, Math.min(maxHeight, above - 6));
          list.style.top = Math.max(8, rect.top - height - 6) + 'px';
          list.style.maxHeight = height + 'px';
        }
      });
      list.addEventListener('click', function (event) { event.stopPropagation(); });
      document.addEventListener('click', function (event) {
        if (!field.contains(event.target)) {
          field.classList.remove('is-open');
          trigger.setAttribute('aria-expanded', 'false');
          list.hidden = true;
        }
      });
    }
    renderStopPickerTrigger(trigger, entries.find(function (entry) { return entry.name === select.value; }), placeholder);
    list.innerHTML = '';
    if (!entries.length) entries.push({ name: 'Liên hệ nhà xe để xác nhận điểm', address: '' });
    entries.forEach(function (entry) {
      var choice = document.createElement('button');
      choice.type = 'button';
      choice.className = 'booking-stop-picker-option';
      choice.setAttribute('role', 'option');
      choice.setAttribute('aria-selected', String(select.value === entry.name));
      var icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
      icon.setAttribute('viewBox', '0 0 24 24');
      icon.setAttribute('aria-hidden', 'true');
      var pin = document.createElementNS('http://www.w3.org/2000/svg', 'path');
      pin.setAttribute('d', 'M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z');
      var center = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
      center.setAttribute('cx', '12');
      center.setAttribute('cy', '10');
      center.setAttribute('r', '2.5');
      icon.append(pin, center);
      var text = document.createElement('span');
      var title = document.createElement('strong');
      title.textContent = entry.name;
      text.appendChild(title);
      if (entry.address) {
        var address = document.createElement('small');
        address.textContent = entry.address;
        text.appendChild(address);
      }
      choice.append(icon, text);
      choice.addEventListener('click', function () {
        select.value = entry.name;
        renderStopPickerTrigger(trigger, entry, placeholder);
        list.querySelectorAll('[role="option"]').forEach(function (option) { option.setAttribute('aria-selected', String(option === choice)); });
        field.classList.remove('is-open');
        trigger.setAttribute('aria-expanded', 'false');
        list.hidden = true;
        select.dispatchEvent(new Event('change', { bubbles: true }));
      });
      list.appendChild(choice);
    });
    list.hidden = true;
  }
  function showBookingPassenger() {
    if (!bookingSelectedTime) return;
    var passengerForm = bookingPassenger.querySelector('form');
    fillPassengerStops(passengerForm.elements.pickup, '.route-pickup-list li', 'Chọn điểm đón *', bookingSelectedTrip && bookingSelectedTrip.pickup);
    fillPassengerStops(passengerForm.elements.dropoff, '.route-dropoff-list li', 'Chọn điểm trả *');
    bookingPassenger.hidden = false;
    bookingTrips.hidden = true;
    bookingConfirm.hidden = true;
    bookingRulesFooter.innerHTML = '<div class="booking-passenger-summary"><span>Ngày đi: <strong></strong></span><span>Giờ xuất bến: <strong></strong></span></div><div class="booking-trip-footer-actions booking-passenger-footer"><button class="booking-passenger-back" type="button">Quay lại</button><button class="booking-passenger-order" type="button" disabled>Đặt Chỗ</button></div>';
    bookingRulesFooter.querySelectorAll('.booking-passenger-summary strong')[0].textContent = formatBookingDate(bookingCalendarSelected);
    bookingRulesFooter.querySelectorAll('.booking-passenger-summary strong')[1].textContent = bookingSelectedTime;
    updatePassengerTotal();
    bookingRulesFooter.querySelector('.booking-passenger-order').focus();
  }
  bookingPassenger.querySelector('form').addEventListener('input', updatePassengerTotal);
  bookingPassenger.querySelector('form').addEventListener('change', updatePassengerTotal);
  var passengerPhone = bookingPassenger.querySelector('input[name="phone"]');
  var passengerPhoneError = bookingPassenger.querySelector('.booking-phone-error');
  function validatePassengerPhone(showError) {
    var digits = passengerPhone.value.replace(/\D/g, '').slice(0, 10);
    if (passengerPhone.value !== digits) passengerPhone.value = digits;
    var valid = digits.length === 10;
    passengerPhone.setCustomValidity(valid ? '' : 'Số điện thoại phải là 10 số');
    passengerPhoneError.hidden = valid || !showError;
    passengerPhone.setAttribute('aria-invalid', String(!valid && showError));
    updatePassengerTotal();
  }
  passengerPhone.addEventListener('input', function () { validatePassengerPhone(passengerPhone.dataset.touched === 'true'); });
  passengerPhone.addEventListener('blur', function () {
    passengerPhone.dataset.touched = 'true';
    validatePassengerPhone(true);
  });
  bookingPassenger.querySelector('.booking-passenger-minus').addEventListener('click', function () {
    bookingPassengerCount = Math.max(0, bookingPassengerCount - 1);
    updatePassengerTotal();
  });
  bookingPassenger.querySelector('.booking-passenger-plus').addEventListener('click', function () {
    bookingPassengerCount += 1;
    updatePassengerTotal();
  });
  bookingPassenger.querySelector('.booking-passenger-notice-toggle').addEventListener('click', function () {
    bookingPolicyModal.hidden = false;
    bookingPolicyClose.focus();
  });
  function renderBookingStops(kind) {
    var selector = kind === 'dropoff' ? '.route-dropoff-list li' : '.route-pickup-list li';
    var entries = Array.from(document.querySelectorAll(selector)).map(function (item) {
      var name = item.querySelector('strong');
      var address = item.querySelector('small');
      return { name: name ? name.textContent.trim() : item.textContent.trim(), address: address ? address.textContent.trim() : '' };
    }).filter(function (entry) { return entry.name; });
    bookingStopsList.innerHTML = '';
    if (!entries.length) entries.push({ name: 'Liên hệ nhà xe để xác nhận điểm ' + (kind === 'dropoff' ? 'trả' : 'đón'), address: '' });
    entries.forEach(function (entry) {
      var item = document.createElement('li');
      var icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
      icon.setAttribute('viewBox', '0 0 24 24');
      icon.setAttribute('aria-hidden', 'true');
      var path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
      path.setAttribute('d', 'M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z');
      var circle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
      circle.setAttribute('cx', '12');
      circle.setAttribute('cy', '10');
      circle.setAttribute('r', '2.5');
      icon.append(path, circle);
      var text = document.createElement('span');
      var title = document.createElement('strong');
      title.textContent = entry.name;
      text.appendChild(title);
      if (entry.address) {
        var detail = document.createElement('small');
        detail.textContent = entry.address;
        text.appendChild(detail);
      }
      item.append(icon, text);
      bookingStopsList.appendChild(item);
    });
    bookingStopsModal.querySelectorAll('.booking-stops-tabs button').forEach(function (tab) {
      var active = tab.dataset.stopKind === kind;
      tab.classList.toggle('is-active', active);
      tab.setAttribute('aria-selected', String(active));
    });
  }
  function openBookingRules(trigger, action) {
    bookingRulesReturnFocus = trigger;
    bookingRulesTarget = trigger.href || '';
    bookingRulesAction = action || null;
    bookingRulesModal.hidden = false;
    document.body.classList.add('booking-rules-open');
    bookingRulesClose.focus();
  }
  bookingRulesClose.addEventListener('click', closeBookingRules);
  bookingRulesModal.addEventListener('click', function (event) {
    if (event.target === bookingRulesModal) closeBookingRules();
  });
  document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;
    if (!bookingSuccessModal.hidden) {
      bookingSuccessModal.hidden = true;
    } else if (!bookingPrivacyModal.hidden) {
      closeBookingPrivacy();
    } else if (!bookingPolicyModal.hidden) {
      bookingPolicyModal.hidden = true;
    } else if (!bookingStopsModal.hidden) {
      bookingStopsModal.hidden = true;
      bookingStopsClose.blur();
    } else if (!bookingRulesModal.hidden) closeBookingRules();
  });
  bookingPolicyClose.addEventListener('click', function () { bookingPolicyModal.hidden = true; });
  bookingPolicyModal.addEventListener('click', function (event) {
    if (event.target === bookingPolicyModal) bookingPolicyModal.hidden = true;
  });
  bookingPrivacyClose.addEventListener('click', closeBookingPrivacy);
  bookingPrivacyModal.querySelector('.booking-privacy-acknowledge').addEventListener('click', closeBookingPrivacy);
  bookingPrivacyModal.addEventListener('click', function (event) {
    if (event.target === bookingPrivacyModal) closeBookingPrivacy();
  });
  document.addEventListener('wpcf7mailsent', function (event) {
    var wrapper = document.querySelector('#booking-cf7-transport');
    if (!wrapper || !wrapper.contains(event.target)) return;
    closeBookingRules();
    showBookingSuccess();
  });
  ['wpcf7invalid', 'wpcf7mailfailed', 'wpcf7spam', 'wpcf7aborted'].forEach(function (eventName) {
    document.addEventListener(eventName, function (event) {
      var wrapper = document.querySelector('#booking-cf7-transport');
      if (!wrapper || !wrapper.contains(event.target)) return;
      var message = eventName === 'wpcf7invalid' ? 'Vui lòng kiểm tra lại biểu mẫu Contact Form 7.' : 'Chưa gửi được thông tin đặt vé. Vui lòng thử lại hoặc liên hệ tổng đài.';
      showBookingSubmitFeedback(message, true);
    });
  });
  bookingSuccessModal.querySelector('.booking-success-return').addEventListener('click', function () {
    if (!bookingSuccessPending) return;
    var route = bookingSuccessPending.route.split(' → ');
    var routeForm = document.querySelector('.booking-form');
    if (!routeForm || route.length !== 2) return;
    routeForm.elements.from.value = route[1];
    routeForm.elements.to.value = route[0];
    bookingSuccessModal.hidden = true;
    if (typeof routeForm.requestSubmit === 'function') routeForm.requestSubmit();
    else routeForm.submit();
  });
  bookingStopsClose.addEventListener('click', function () { bookingStopsModal.hidden = true; });
  bookingStopsModal.addEventListener('click', function (event) {
    if (event.target === bookingStopsModal) bookingStopsModal.hidden = true;
  });
  bookingStopsModal.querySelectorAll('.booking-stops-tabs button').forEach(function (tab) {
    tab.addEventListener('click', function () { renderBookingStops(tab.dataset.stopKind); });
  });
  bookingRulesFooter.addEventListener('click', function (event) {
    if (event.target.closest('.booking-rules-continue')) {
      showBookingCalendar();
      return;
    }
    if (event.target.closest('.booking-calendar-cancel')) {
      closeBookingRules();
      return;
    }
    if (event.target.closest('.booking-calendar-continue')) {
      showBookingConfirmation();
      return;
    }
    if (event.target.closest('.booking-confirm-continue')) {
      showBookingTrips();
      return;
    }
    if (event.target.closest('.booking-trip-back')) {
      showBookingConfirmation();
      return;
    }
    if (event.target.closest('.booking-trip-change-date')) {
      showBookingCalendar();
      return;
    }
    if (event.target.closest('.booking-passenger-back')) {
      showBookingTrips(true);
      return;
    }
    if (event.target.closest('.booking-trip-continue')) {
      showBookingPassenger();
      return;
    }
    if (event.target.closest('.booking-confirm-back') || event.target.closest('.booking-confirm-change')) {
      showBookingCalendar();
      return;
    }
    if (!event.target.closest('.booking-passenger-order')) return;
    passengerPhone.dataset.touched = 'true';
    validatePassengerPhone(true);
    if (bookingPassengerCount < 1 || !bookingPassenger.querySelector('form').checkValidity()) {
      bookingPassenger.querySelector('form').reportValidity();
      return;
    }
    submitBookingToContactForm7();
  });
  bookingCalendar.querySelector('.booking-calendar-prev').addEventListener('click', function () {
    if (bookingCalendarMonthDate.getMonth() === 0) bookingCalendarMonthDate = new Date(bookingCalendarMonthDate.getFullYear() - 1, 11, 1);
    else bookingCalendarMonthDate = new Date(bookingCalendarMonthDate.getFullYear(), bookingCalendarMonthDate.getMonth() - 1, 1);
    renderBookingCalendar();
  });
  bookingCalendar.querySelector('.booking-calendar-next').addEventListener('click', function () {
    bookingCalendarMonthDate = new Date(bookingCalendarMonthDate.getFullYear(), bookingCalendarMonthDate.getMonth() + 1, 1);
    renderBookingCalendar();
  });
  bookingCalendarDays.addEventListener('click', function (event) {
    var dayButton = event.target.closest('.booking-calendar-day:not(:disabled)');
    if (!dayButton) return;
    bookingCalendarSelected = dayButton.dataset.date;
    renderBookingCalendar();
  });
  bookingConfirm.querySelector('.booking-confirm-change').addEventListener('click', showBookingCalendar);
  var busReviewSamples = [
    { name: 'Tâm', rating: 5, text: 'Mình về trễ chuyến nhưng nhân viên tư vấn hỗ trợ đổi vé hoàn tiền nhân viên nhiệt tình chu đáo xe đi an toàn xin chân thành cảm ơn nhà xe ạ!' },
    { name: 'Trường Đường Đức', rating: 5, text: 'Xe đi ok ngủ rất ngon' },
    { name: 'Nguyễn Đình Anh Quân', rating: 5, text: 'Tuyệt vời' },
    { name: 'NAM DO', rating: 4, text: 'Xe chạy đúng giờ, lái xe êm ái không gây cảm giác khó chịu mặc dù nằm ở cabin cuối cùng' }
  ];
  document.querySelectorAll('.bus-result-card').forEach(function (card) {
    var bookingLink = card.querySelector('.bus-result-price a');
    if (bookingLink) bookingLink.addEventListener('click', function (event) {
      event.preventDefault();
      event.stopPropagation();
      bookingSelectedCard = card;
      bookingPassengerCount = 0;
      bookingPassenger.querySelector('form').reset();
      var noticeDetails = bookingPassenger.querySelector('.booking-passenger-notice p');
      noticeDetails.hidden = true;
      bookingPassenger.querySelector('.booking-passenger-notice-toggle').textContent = 'Xem chi tiết';
      openBookingRules(bookingLink);
    });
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
