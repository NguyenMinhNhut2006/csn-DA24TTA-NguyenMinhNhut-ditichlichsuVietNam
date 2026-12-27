<?php
/**
 * Thông tin về đồ án và người thực hiện.
 * Sửa tại đây là thay đổi ở mọi nơi trên trang web (chân trang, trang Giới thiệu, trang quản trị).
 */
const SITE_INFO = [
    'ten_web'   => 'Di Sản Việt',
    'de_tai'    => 'Website giới thiệu di tích lịch sử – văn hóa Việt Nam',
    'loai'      => 'Đồ án cơ sở ngành',
    'ho_ten'    => '',  // Điền họ tên người thực hiện vào đây, ví dụ: 'Nguyễn Văn A'
    'chuc_vu'   => 'Sinh viên',
    'don_vi'    => 'Trường Đại học Trà Vinh',
    'zalo'      => '09769452171',
    'email'     => 'nguyennhut.dh2021@gmail.com',
];

/** Đường dẫn mở Zalo theo số điện thoại. */
function zalo_link(): string
{
    return 'https://zalo.me/' . preg_replace('/\D/', '', SITE_INFO['zalo']);
}
