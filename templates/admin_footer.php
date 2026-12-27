    </div>
    <footer class="admin-foot d-flex justify-content-between flex-wrap gap-2">
        <span>© <?= date('Y') ?> Di Sản Việt · Khu quản trị · <?= e(SITE_INFO['chuc_vu'] . ' ' . SITE_INFO['don_vi']) ?> · Zalo <?= e(SITE_INFO['zalo']) ?> · <?= e(SITE_INFO['email']) ?></span>
        <span class="fst-italic">“Uống nước nhớ nguồn”</span>
    </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/kiem-tra-form.js') ?>"></script>
<script>
// Hỏi lại trước khi thực hiện thao tác nguy hiểm
document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', ev => {
    if (!confirm(f.dataset.confirm)) ev.preventDefault();
}));
// Xem trước ảnh đại diện khi chọn file
document.querySelectorAll('input[data-preview]').forEach(inp => inp.addEventListener('change', () => {
    const box = document.querySelector(inp.dataset.preview);
    if (box && inp.files[0]) box.innerHTML = '<img src="' + URL.createObjectURL(inp.files[0]) + '" alt="">';
}));
// Hiện số file được chọn
document.querySelectorAll('input[data-count-label]').forEach(inp => inp.addEventListener('change', () => {
    document.querySelector(inp.dataset.countLabel).textContent = inp.files.length ? 'Đã chọn ' + inp.files.length + ' ảnh' : '';
}));
setTimeout(() => document.querySelectorAll('.flash-stack .alert').forEach(a => bootstrap.Alert.getOrCreateInstance(a).close()), 5000);
</script>
</body>
</html>
