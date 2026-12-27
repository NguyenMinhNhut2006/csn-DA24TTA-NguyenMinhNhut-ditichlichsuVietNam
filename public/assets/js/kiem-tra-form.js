// Thông báo kiểm tra dữ liệu form bằng tiếng Việt (thay cho thông báo mặc định của trình duyệt)
(function () {
  function message(el) {
    const v = el.validity;
    if (v.valueMissing) {
      if (el.type === 'file') return 'Vui lòng chọn tệp.';
      if (el.tagName === 'SELECT') return 'Vui lòng chọn một mục trong danh sách.';
      if (el.type === 'radio' || el.type === 'checkbox') return 'Vui lòng chọn mục này.';
      return 'Vui lòng nhập thông tin vào ô này.';
    }
    if (v.typeMismatch) {
      if (el.type === 'email') return 'Địa chỉ email chưa đúng, ví dụ: ten@gmail.com';
      if (el.type === 'url') return 'Đường dẫn chưa đúng, cần bắt đầu bằng http:// hoặc https://';
      return 'Giá trị nhập vào chưa đúng định dạng.';
    }
    if (v.tooShort) return 'Cần nhập ít nhất ' + el.minLength + ' ký tự (hiện có ' + el.value.length + ').';
    if (v.tooLong) return 'Chỉ được nhập tối đa ' + el.maxLength + ' ký tự.';
    if (v.patternMismatch) return el.title || 'Giá trị nhập vào chưa đúng yêu cầu.';
    if (v.rangeUnderflow) return 'Giá trị phải lớn hơn hoặc bằng ' + el.min + '.';
    if (v.rangeOverflow) return 'Giá trị phải nhỏ hơn hoặc bằng ' + el.max + '.';
    if (v.badInput || v.stepMismatch) return 'Vui lòng nhập một số hợp lệ.';
    return '';
  }

  document.addEventListener('invalid', function (ev) {
    const el = ev.target;
    el.setCustomValidity('');
    if (!el.validity.valid) el.setCustomValidity(message(el));
  }, true);

  ['input', 'change'].forEach(function (type) {
    document.addEventListener(type, function (ev) {
      if (ev.target.setCustomValidity) ev.target.setCustomValidity('');
    }, true);
  });
})();
