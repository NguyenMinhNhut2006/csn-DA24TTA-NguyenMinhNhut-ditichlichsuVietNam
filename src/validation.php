<?php
declare(strict_types=1);

/** Chỉ chấp nhận link http/https (chặn "javascript:" khi in ra thẻ <a>). */
function is_http_url(string $value): bool
{
    $parts = parse_url($value);
    return is_array($parts)
        && in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
        && !empty($parts['host']);
}

/**
 * Kiểm tra dữ liệu form di tích (phía server).
 * Trả về [$data đã chuẩn hóa, $errors theo tên trường].
 */
function validate_site(array $input): array
{
    // tên trường => [bắt buộc?, độ dài tối đa, nhãn hiển thị]
    // TEXT của MySQL chứa tối đa 65.535 byte; 20.000 ký tự tiếng Việt (tối đa 3 byte/ký tự) vẫn vừa.
    $textRules = [
        'name' => [true, 255, 'Tên di tích'],
        'address' => [true, 255, 'Địa chỉ'],
        'summary' => [true, 500, 'Mô tả ngắn'],
        'history' => [false, 20000, 'Lịch sử hình thành'],
        'significance' => [false, 20000, 'Giá trị lịch sử, văn hóa'],
        'description' => [false, 20000, 'Mô tả chi tiết'],
        'visit_info' => [false, 20000, 'Thông tin tham quan'],
        'source_url' => [false, 500, 'Nguồn tham khảo'],
    ];
    $data = [];
    $errors = [];

    foreach ($textRules as $field => [$required, $max, $label]) {
        $data[$field] = input_str($input, $field);
        if ($required && $data[$field] === '') {
            $errors[$field] = "Vui lòng nhập {$label}.";
        } elseif (mb_strlen($data[$field]) > $max) {
            $errors[$field] = "{$label} tối đa {$max} ký tự.";
        }
    }
    if ($data['source_url'] !== '' && !isset($errors['source_url']) && !is_http_url($data['source_url'])) {
        $errors['source_url'] = 'Nguồn tham khảo phải là đường link bắt đầu bằng http:// hoặc https://.';
    }
    $data['source_url'] = $data['source_url'] === '' ? null : $data['source_url'];

    $data['province_id'] = input_int($input, 'province_id');
    if (province_find($data['province_id']) === null) {
        $errors['province_id'] = 'Vui lòng chọn tỉnh/thành phố.';
    }
    $data['type_id'] = input_int($input, 'type_id');
    if (type_find($data['type_id']) === null) {
        $errors['type_id'] = 'Vui lòng chọn loại di tích.';
    }

    // Tọa độ: không bắt buộc, nhưng nếu nhập thì phải nhập đủ cả hai và đúng phạm vi.
    $lat = input_str($input, 'latitude');
    $lng = input_str($input, 'longitude');
    $data['latitude'] = $lat === '' ? null : $lat;
    $data['longitude'] = $lng === '' ? null : $lng;
    if (($lat === '') !== ($lng === '')) {
        $errors['latitude'] = 'Cần nhập đủ cả vĩ độ và kinh độ, hoặc để trống cả hai.';
    } elseif ($lat !== '') {
        $latOk = is_numeric($lat) && abs((float) $lat) <= 90;
        $lngOk = is_numeric($lng) && abs((float) $lng) <= 180;
        if (!$latOk || !$lngOk) {
            $errors['latitude'] = 'Vĩ độ phải từ -90 đến 90, kinh độ từ -180 đến 180.';
        }
    }

    $data['is_featured'] = isset($input['is_featured']) ? 1 : 0;
    return [$data, $errors];
}

/** Kiểm tra tên cho địa phương / loại di tích. */
function validate_name(string $name, string $label, int $max, bool $taken): ?string
{
    if ($name === '') {
        return "Vui lòng nhập {$label}.";
    }
    if (mb_strlen($name) > $max) {
        return "{$label} tối đa {$max} ký tự.";
    }
    return $taken ? "{$label} \"{$name}\" đã tồn tại." : null;
}
