// Hỏi xác nhận trước khi gửi các form có thuộc tính data-confirm (dùng cho nút Xóa).
// Đây chỉ là tiện ích giao diện; việc kiểm tra quyền và CSRF vẫn thực hiện ở server.
document.addEventListener('submit', function (event) {
    var message = event.target.getAttribute('data-confirm');
    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});
