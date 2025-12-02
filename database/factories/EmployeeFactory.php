<?php

namespace Database\Factories;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EmployeeFactory extends Factory
{
    protected $model = Employee::class;

    // Dữ liệu tên Việt Nam
    private $firstNames = [
        'Nguyễn', 'Trần', 'Lê', 'Phạm', 'Hoàng', 'Huỳnh', 'Phan', 'Vũ', 'Võ', 'Đặng',
        'Bùi', 'Đỗ', 'Hồ', 'Ngô', 'Dương', 'Lý', 'Đinh', 'Triệu', 'Cao', 'Mai',
        'Tô', 'Tạ', 'Trịnh', 'Hà', 'Kiều', 'Lâm', 'La', 'Châu', 'Lưu', 'Thái',
        'Tăng', 'Quách', 'Chu', 'Đoàn', 'Hứa', 'Mạc', 'Lương', 'Nghiêm', 'Vương', 'Khổng'
    ];


    private $middleNames = [
        'Văn', 'Thị', 'Minh', 'Hoàng', 'Quang', 'Anh', 'Hữu', 'Đức', 'Tuấn', 'Thanh',
        'Phương', 'Thu', 'Lan', 'Hương', 'Linh', 'Bảo', 'Khải', 'Thành', 'Thiên', 'Xuân',
        'Gia', 'Thế', 'Hải', 'Việt', 'Nhật', 'Trọng', 'Diệu', 'Thúy', 'Ngọc', 'Tú',
        'Tường', 'Khánh', 'Tâm', 'Trúc', 'Thảo', 'Cẩm', 'Kim', 'Như', 'Quỳnh', 'Tiểu'
    ];


    private $lastNames = [
        'An', 'Bình', 'Cường', 'Dũng', 'Đạt', 'Hải', 'Hùng', 'Khang', 'Long', 'Nam',
        'Phong', 'Quân', 'Sơn', 'Tài', 'Thắng', 'Trung', 'Tùng', 'Vinh', 'Vương', 'Yên',
        'Linh', 'Ngọc', 'Hoa', 'Mai', 'Lan', 'Hương', 'Thảo', 'Trang', 'Nhung', 'Duyên',
        'My', 'Hà', 'Giang', 'Diễm', 'Hạnh', 'Châu', 'Vy', 'Ngân', 'Phúc', 'Lộc',
        'Tuệ', 'Thiện', 'Trúc', 'Hiếu', 'Hào', 'Toàn', 'Nhật', 'Đức', 'Khôi', 'Kiên'
    ];


    private $positions = [
        // Quản lý cấp cao
        'Chủ tịch', 'Tổng giám đốc', 'Phó tổng giám đốc', 'Giám đốc', 'Phó giám đốc', 'Giám đốc điều hành',
        'Giám đốc nhân sự', 'Giám đốc kinh doanh', 'Giám đốc tài chính', 'Giám đốc công nghệ', 'Giám đốc sáng tạo',

        // Trưởng/phó bộ phận
        'Trưởng phòng', 'Phó phòng', 'Trưởng nhóm', 'Phó nhóm', 'Trưởng ban', 'Phó ban',

        // Chuyên môn
        'Kỹ sư phần mềm', 'Kỹ sư hệ thống', 'Chuyên viên nhân sự', 'Chuyên viên pháp lý', 'Chuyên viên kinh doanh',
        'Chuyên viên marketing', 'Chuyên viên kế toán', 'Chuyên viên kiểm thử', 'Chuyên viên thiết kế',
        'Kỹ thuật viên', 'Nhân viên hỗ trợ kỹ thuật', 'Lập trình viên', 'Phân tích hệ thống',

        // Nhân viên khác
        'Nhân viên kinh doanh', 'Nhân viên hành chính', 'Nhân viên kế toán', 'Nhân viên thu mua', 'Nhân viên giao hàng',
        'Nhân viên kho', 'Thư ký', 'Lễ tân', 'Bảo vệ', 'Tài xế', 'Thợ máy', 'Thợ điện', 'Công nhân sản xuất',

        // Tiếng Anh thông dụng
        'Manager', 'Senior Developer', 'Junior Developer', 'Team Leader', 'Supervisor',
        'Business Analyst', 'Project Manager', 'Scrum Master', 'DevOps Engineer', 'QA Tester',

        // Thực tập & học việc
        'Intern', 'Thực tập sinh', 'Cộng tác viên'
    ];


    private $companies = [
        'Công ty TNHH ABC', 'Công ty Cổ phần XYZ', 'Tập đoàn DEF', 'Công ty TNHH MTV 123',
        'Công ty CP Đầu tư Phát triển', 'Công ty TNHH Thương mại Dịch vụ', 'Công ty CP Công nghệ Thông tin',
        'Công ty TNHH Sản xuất Kinh doanh', 'Tổng công ty Xây dựng', 'Công ty CP Bất động sản',
        'Ngân hàng TMCP Á Châu', 'Ngân hàng TMCP Việt Nam Thịnh Vượng', 'Ngân hàng TMCP Sài Gòn',
        'Công ty TNHH Dược phẩm Hoa Sen', 'Công ty CP Vận tải Sao Việt', 'Công ty TNHH Điện tử Sáng Tạo',
        'Công ty CP Thực phẩm Organic', 'Công ty TNHH May mặc An Khang', 'Công ty CP Du lịch Việt Nhật',
        'Tập đoàn Tài chính Đông Dương', 'Công ty TNHH Giáo dục Minh Trí', 'Công ty CP Y tế Việt Mỹ',

        // Các công ty giả tưởng thêm
        'Công ty TNHH Công nghệ Ánh Dương', 'Công ty CP Dịch vụ Số', 'Công ty TNHH Vận tải Hưng Thịnh',
        'Công ty CP Nội thất Hoàng Gia', 'Tập đoàn Viễn thông Toàn Cầu', 'Công ty TNHH Sáng Tạo Trẻ',
        'Công ty CP Logistics 24h', 'Công ty TNHH Giải pháp Xanh', 'Tập đoàn Xây dựng Đại Việt',
        'Công ty CP Dữ liệu & Phân tích Insight', 'Công ty TNHH Truyền thông Số Việt',

        // Tiếng Anh chuyên nghiệp
        'GlobalTech Co., Ltd.', 'NextVision Group', 'Alpha Data Corp.', 'SmartLogistics Vietnam',
        'GreenFuture Education JSC', 'Infinity Software Solutions', 'Apex Fintech Group',
        'Nova Digital Services', 'BrightIdea Tech JSC.', 'FutureMed Corp.'
    ];


    private $regions = [
        'miền nam' => [
            'TP. Hồ Chí Minh' => [
                'Quận 1', 'Quận 2', 'Quận 3', 'Quận 4', 'Quận 5', 'Quận 6', 'Quận 7', 'Quận 8', 'Quận 9', 'Quận 10', 'Quận 11', 'Quận 12',
                'Quận Bình Thạnh', 'Quận Gò Vấp', 'Quận Phú Nhuận', 'Quận Tân Bình', 'Quận Tân Phú', 'Quận Thủ Đức',
                'Huyện Bình Chánh', 'Huyện Cần Giờ', 'Huyện Củ Chi', 'Huyện Hóc Môn', 'Huyện Nhà Bè'
            ],
            'Tỉnh An Giang' => [
                'TP. Long Xuyên', 'TP. Châu Đốc', 'Huyện An Phú', 'Huyện Châu Phú', 'Huyện Châu Thành', 'Huyện Chợ Mới',
                'Huyện Phú Tân', 'Huyện Tân Châu', 'Huyện Thoại Sơn', 'Huyện Tri Tôn', 'Huyện Tịnh Biên'
            ],
            'Tỉnh Bà Rịa - Vũng Tàu' => [
                'TP. Vũng Tàu', 'TP. Bà Rịa', 'Huyện Châu Đức', 'Huyện Côn Đảo', 'Huyện Đất Đỏ', 'Huyện Long Điền',
                'Huyện Tân Thành', 'Huyện Xuyên Mộc'
            ],
            'Tỉnh Bình Dương' => [
                'TP. Thủ Dầu Một', 'TP. Dĩ An', 'TP. Thuận An', 'TX. Tân Uyên', 'TX. Bến Cát',
                'Huyện Bàu Bàng', 'Huyện Bắc Tân Uyên', 'Huyện Phú Giáo', 'Huyện Dầu Tiếng'
            ],
            'Tỉnh Đồng Nai' => [
                'TP. Biên Hòa', 'TP. Long Khánh',
                'Huyện Tân Phú', 'Huyện Định Quán', 'Huyện Thống Nhất', 'Huyện Trảng Bom',
                'Huyện Vĩnh Cửu', 'Huyện Xuân Lộc', 'Huyện Cẩm Mỹ', 'Huyện Nhơn Trạch'
            ],
            'Tỉnh Bình Phước' => [
                'TP. Đồng Xoài', 'TX. Bình Long', 'TX. Phước Long',
                'Huyện Bù Đăng', 'Huyện Bù Đốp', 'Huyện Bù Gia Mập', 'Huyện Chơn Thành',
                'Huyện Đồng Phú', 'Huyện Hớn Quản', 'Huyện Lộc Ninh', 'Huyện Phú Riềng'
            ],
            'Tỉnh Tây Ninh' => [
                'TP. Tây Ninh',
                'Huyện Bến Cầu', 'Huyện Châu Thành', 'Huyện Dương Minh Châu', 'Huyện Gò Dầu',
                'Huyện Hòa Thành', 'Huyện Tân Biên', 'Huyện Tân Châu', 'Huyện Trảng Bàng'
            ],
            'Tỉnh Cần Thơ' => [
                'Quận Ninh Kiều', 'Quận Bình Thủy', 'Quận Cái Răng', 'Quận Ô Môn', 'Quận Thốt Nốt',
                'Huyện Cờ Đỏ', 'Huyện Phong Điền', 'Huyện Thới Lai', 'Huyện Vĩnh Thạnh'
            ],
            'Tỉnh Đồng Tháp' => [
                'TP. Cao Lãnh', 'TP. Sa Đéc', 'TP. Hồng Ngự',
                'Huyện Cao Lãnh', 'Huyện Châu Thành', 'Huyện Hồng Ngự', 'Huyện Lai Vung',
                'Huyện Lấp Vò', 'Huyện Tam Nông', 'Huyện Tân Hồng', 'Huyện Thanh Bình', 'Huyện Tháp Mười'
            ],
            'Tỉnh Tiền Giang' => [
                'TP. Mỹ Tho', 'TX. Cai Lậy', 'TX. Gò Công',
                'Huyện Cái Bè', 'Huyện Cai Lậy', 'Huyện Châu Thành', 'Huyện Chợ Gạo',
                'Huyện Gò Công Đông', 'Huyện Gò Công Tây', 'Huyện Tân Phú Đông', 'Huyện Tân Phước'
            ],
            'Tỉnh Long An' => [
                'TP. Tân An', 'TX. Kiến Tường',
                'Huyện Bến Lức', 'Huyện Cần Đước', 'Huyện Cần Giuộc', 'Huyện Châu Thành',
                'Huyện Đức Hòa', 'Huyện Đức Huệ', 'Huyện Mộc Hóa', 'Huyện Tân Hưng', 'Huyện Tân Thạnh',
                'Huyện Tân Trụ', 'Huyện Thạnh Hóa', 'Huyện Vĩnh Hưng'
            ],
            'Tỉnh Vĩnh Long' => [
                'TP. Vĩnh Long',
                'Huyện Bình Minh', 'Huyện Bình Tân', 'Huyện Long Hồ', 'Huyện Mang Thít',
                'Huyện Tam Bình', 'Huyện Trà Ôn', 'Huyện Vũng Liêm'
            ],
            'Tỉnh Bến Tre' => [
                'TP. Bến Tre',
                'Huyện Ba Tri', 'Huyện Bình Đại', 'Huyện Châu Thành', 'Huyện Giồng Trôm',
                'Huyện Mỏ Cày Bắc', 'Huyện Mỏ Cày Nam', 'Huyện Thạnh Phú'
            ],
            'Tỉnh Trà Vinh' => [
                'TP. Trà Vinh',
                'Huyện Càng Long', 'Huyện Cầu Kè', 'Huyện Cầu Ngang', 'Huyện Châu Thành',
                'Huyện Duyên Hải', 'Huyện Tiểu Cần', 'Huyện Trà Cú', 'TX. Duyên Hải'
            ],
            'Tỉnh Hậu Giang' => [
                'TP. Vị Thanh', 'TP. Ngã Bảy',
                'Huyện Châu Thành', 'Huyện Châu Thành A', 'Huyện Long Mỹ', 'Huyện Phụng Hiệp', 'TX. Long Mỹ', 'Huyện Vị Thủy'
            ],
            'Tỉnh Sóc Trăng' => [
                'TP. Sóc Trăng',
                'Huyện Châu Thành', 'Huyện Cù Lao Dung', 'Huyện Kế Sách', 'Huyện Long Phú',
                'Huyện Mỹ Tú', 'Huyện Mỹ Xuyên', 'Huyện Thạnh Trị', 'Huyện Trần Đề', 'TX. Ngã Năm', 'TX. Vĩnh Châu'
            ],
            'Tỉnh Bạc Liêu' => [
                'TP. Bạc Liêu',
                'Huyện Đông Hải', 'Huyện Giá Rai', 'Huyện Hòa Bình', 'Huyện Hồng Dân',
                'Huyện Phước Long', 'Huyện Vĩnh Lợi'
            ],
            'Tỉnh Cà Mau' => [
                'TP. Cà Mau',
                'Huyện Cái Nước', 'Huyện Đầm Dơi', 'Huyện Năm Căn', 'Huyện Ngọc Hiển',
                'Huyện Phú Tân', 'Huyện Thới Bình', 'Huyện Trần Văn Thời', 'Huyện U Minh'
            ],
            'Tỉnh Kiên Giang' => [
                'TP. Rạch Giá', 'TP. Hà Tiên', 'TP. Phú Quốc',
                'Huyện An Biên', 'Huyện An Minh', 'Huyện Châu Thành', 'Huyện Giang Thành',
                'Huyện Giồng Riềng', 'Huyện Gò Quao', 'Huyện Hòn Đất', 'Huyện Kiên Hải', 'Huyện Kiên Lương', 'Huyện Tân Hiệp', 'Huyện U Minh Thượng', 'Huyện Vĩnh Thuận'
            ]
        ],

        'miền trung' => [
            'TP. Đà Nẵng' => [
                'Quận Cẩm Lệ', 'Quận Hải Châu', 'Quận Liên Chiểu', 'Quận Ngũ Hành Sơn',
                'Quận Sơn Trà', 'Quận Thanh Khê', 'Huyện Hòa Vang', 'Huyện Hoàng Sa'
            ],
            'Tỉnh Bình Định' => [
                'TP. Quy Nhơn', 'TX. An Nhơn',
                'Huyện An Lão', 'Huyện Hoài Ân', 'Huyện Hoài Nhơn', 'Huyện Phù Cát',
                'Huyện Phù Mỹ', 'Huyện Tuy Phước', 'Huyện Vân Canh', 'Huyện Vĩnh Thạnh'
            ],
            'Tỉnh Thừa Thiên Huế' => [
                'TP. Huế',
                'Huyện A Lưới', 'Huyện Nam Đông', 'Huyện Phong Điền', 'Huyện Phú Lộc',
                'Huyện Phú Vang', 'Huyện Quảng Điền', 'TX. Hương Thủy', 'TX. Hương Trà'
            ],
            'Tỉnh Quảng Trị' => [
                'TP. Đông Hà', 'TX. Quảng Trị',
                'Huyện Cam Lộ', 'Huyện Cồn Cỏ', 'Huyện Đa Krông', 'Huyện Gio Linh',
                'Huyện Hải Lăng', 'Huyện Hướng Hóa', 'Huyện Triệu Phong', 'Huyện Vĩnh Linh'
            ],
            'Tỉnh Quảng Bình' => [
                'TP. Đồng Hới',
                'Huyện Bố Trạch', 'Huyện Lệ Thủy', 'Huyện Minh Hóa', 'Huyện Quảng Ninh',
                'Huyện Quảng Trạch', 'TX. Ba Đồn', 'Huyện Tuyên Hóa'
            ],
            'Tỉnh Quảng Nam' => [
                'TP. Tam Kỳ', 'TP. Hội An',
                'Huyện Bắc Trà My', 'Huyện Đại Lộc', 'Huyện Điện Bàn', 'Huyện Đông Giang',
                'Huyện Duy Xuyên', 'Huyện Hiệp Đức', 'Huyện Nam Giang', 'Huyện Nam Trà My',
                'Huyện Nông Sơn', 'Huyện Núi Thành', 'Huyện Phú Ninh', 'Huyện Quế Sơn',
                'Huyện Tây Giang', 'Huyện Thăng Bình', 'Huyện Tiên Phước'
            ],
            'Tỉnh Quảng Ngãi' => [
                'TP. Quảng Ngãi',
                'Huyện Ba Tơ', 'Huyện Bình Sơn', 'Huyện Đức Phổ', 'Huyện Lý Sơn',
                'Huyện Minh Long', 'Huyện Mộ Đức', 'Huyện Nghĩa Hành', 'Huyện Sơn Hà',
                'Huyện Sơn Tây', 'Huyện Sơn Tịnh', 'Huyện Trà Bồng', 'Huyện Tư Nghĩa',
                'Huyện Tây Trà'
            ],
            'Tỉnh Phú Yên' => [
                'TP. Tuy Hòa', 'TX. Sông Cầu',
                'Huyện Đông Hòa', 'Huyện Đồng Xuân', 'Huyện Phú Hòa', 'Huyện Sơn Hòa',
                'Huyện Sông Hinh', 'Huyện Tây Hòa', 'Huyện Tuy An'
            ],
            'Tỉnh Khánh Hòa' => [
                'TP. Nha Trang', 'TP. Cam Ranh', 'TX. Ninh Hòa',
                'Huyện Diên Khánh', 'Huyện Khánh Sơn', 'Huyện Khánh Vĩnh',
                'Huyện Trường Sa', 'Huyện Vạn Ninh', 'Huyện Cam Lâm'
            ],
            'Tỉnh Ninh Thuận' => [
                'TP. Phan Rang - Tháp Chàm',
                'Huyện Bác Ái', 'Huyện Ninh Hải', 'Huyện Ninh Phước',
                'Huyện Ninh Sơn', 'Huyện Thuận Bắc', 'Huyện Thuận Nam'
            ],
            'Tỉnh Hà Tĩnh' => [
                'TP. Hà Tĩnh', 'TX. Hồng Lĩnh', 'TX. Kỳ Anh',
                'Huyện Cẩm Xuyên', 'Huyện Can Lộc', 'Huyện Đức Thọ',
                'Huyện Hương Khê', 'Huyện Hương Sơn', 'Huyện Kỳ Anh',
                'Huyện Lộc Hà', 'Huyện Nghi Xuân', 'Huyện Thạch Hà', 'Huyện Vũ Quang'
            ],
            'Tỉnh Nghệ An' => [
                'TP. Vinh', 'TX. Cửa Lò', 'TX. Hoàng Mai', 'TX. Thái Hòa',
                'Huyện Anh Sơn', 'Huyện Con Cuông', 'Huyện Diễn Châu', 'Huyện Đô Lương',
                'Huyện Hưng Nguyên', 'Huyện Kỳ Sơn', 'Huyện Nam Đàn', 'Huyện Nghi Lộc',
                'Huyện Nghĩa Đàn', 'Huyện Quế Phong', 'Huyện Quỳ Châu', 'Huyện Quỳ Hợp',
                'Huyện Quỳnh Lưu', 'Huyện Tân Kỳ', 'Huyện Thanh Chương', 'Huyện Tương Dương',
                'Huyện Yên Thành'
            ],
            'Tỉnh Thanh Hóa' => [
                'TP. Thanh Hóa', 'TP. Sầm Sơn',
                'Huyện Bá Thước', 'Huyện Cẩm Thủy', 'Huyện Đông Sơn', 'Huyện Hà Trung',
                'Huyện Hậu Lộc', 'Huyện Hoằng Hóa', 'Huyện Lang Chánh', 'Huyện Mường Lát',
                'Huyện Nga Sơn', 'Huyện Ngọc Lặc', 'Huyện Như Thanh', 'Huyện Như Xuân',
                'Huyện Nông Cống', 'Huyện Quan Hóa', 'Huyện Quan Sơn', 'Huyện Quảng Xương',
                'Huyện Thạch Thành', 'Huyện Thiệu Hóa', 'Huyện Thọ Xuân', 'Huyện Thường Xuân',
                'Huyện Tĩnh Gia', 'Huyện Triệu Sơn', 'Huyện Vĩnh Lộc', 'Huyện Yên Định'
            ]
        ],

        'miền bắc' => [
            'TP. Hà Nội' => [
                'Quận Ba Đình', 'Quận Bắc Từ Liêm', 'Quận Cầu Giấy', 'Quận Đống Đa', 'Quận Hà Đông',
                'Quận Hai Bà Trưng', 'Quận Hoàn Kiếm', 'Quận Hoàng Mai', 'Quận Long Biên',
                'Quận Nam Từ Liêm', 'Quận Tây Hồ', 'Quận Thanh Xuân',
                'Huyện Ba Vì', 'Huyện Chương Mỹ', 'Huyện Đan Phượng', 'Huyện Đông Anh',
                'Huyện Gia Lâm', 'Huyện Hoài Đức', 'Huyện Mê Linh', 'Huyện Mỹ Đức',
                'Huyện Phú Xuyên', 'Huyện Phúc Thọ', 'Huyện Quốc Oai', 'Huyện Sóc Sơn',
                'Huyện Thạch Thất', 'Huyện Thanh Oai', 'Huyện Thanh Trì', 'Huyện Thường Tín', 'Huyện Ứng Hòa',
                'TX. Sơn Tây'
            ],
            'TP. Hải Phòng' => [
                'Quận Dương Kinh', 'Quận Hải An', 'Quận Hồng Bàng', 'Quận Kiến An',
                'Quận Lê Chân', 'Quận Ngô Quyền',
                'Huyện An Dương', 'Huyện An Lão', 'Huyện Bạch Long Vĩ', 'Huyện Cát Hải',
                'Huyện Kiến Thụy', 'Huyện Thủy Nguyên', 'Huyện Tiên Lãng', 'Huyện Vĩnh Bảo', 'Huyện Đồ Sơn'
            ],
            'Tỉnh Bắc Ninh' => [
                'TP. Bắc Ninh', 'TP. Từ Sơn',
                'Huyện Gia Bình', 'Huyện Lương Tài', 'Huyện Quế Võ',
                'Huyện Thuận Thành', 'Huyện Tiên Du', 'Huyện Yên Phong'
            ],
            'Tỉnh Bắc Giang' => [
                'TP. Bắc Giang',
                'Huyện Hiệp Hòa', 'Huyện Lạng Giang', 'Huyện Lục Nam', 'Huyện Lục Ngạn',
                'Huyện Sơn Động', 'Huyện Tân Yên', 'Huyện Việt Yên', 'Huyện Yên Dũng', 'Huyện Yên Thế'
            ],
            'Tỉnh Quảng Ninh' => [
                'TP. Hạ Long', 'TP. Cẩm Phả', 'TP. Móng Cái', 'TP. Uông Bí',
                'TX. Đông Triều', 'TX. Quảng Yên',
                'Huyện Ba Chẽ', 'Huyện Bình Liêu', 'Huyện Cô Tô', 'Huyện Đầm Hà',
                'Huyện Hải Hà', 'Huyện Tiên Yên', 'Huyện Vân Đồn'
            ],
            'Tỉnh Thái Bình' => [
                'TP. Thái Bình',
                'Huyện Đông Hưng', 'Huyện Hưng Hà', 'Huyện Kiến Xương',
                'Huyện Quỳnh Phụ', 'Huyện Thái Thụy', 'Huyện Tiền Hải', 'Huyện Vũ Thư'
            ],
            'Tỉnh Nam Định' => [
                'TP. Nam Định',
                'Huyện Giao Thủy', 'Huyện Hải Hậu', 'Huyện Mỹ Lộc', 'Huyện Nam Trực',
                'Huyện Nghĩa Hưng', 'Huyện Trực Ninh', 'Huyện Vụ Bản', 'Huyện Xuân Trường', 'Huyện Ý Yên'
            ],
            'Tỉnh Ninh Bình' => [
                'TP. Ninh Bình', 'TP. Tam Điệp',
                'Huyện Gia Viễn', 'Huyện Hoa Lư', 'Huyện Kim Sơn',
                'Huyện Nho Quan', 'Huyện Yên Khánh', 'Huyện Yên Mô'
            ],
            'Tỉnh Hà Nam' => [
                'TP. Phủ Lý', 'TX. Duy Tiên',
                'Huyện Bình Lục', 'Huyện Kim Bảng', 'Huyện Lý Nhân', 'Huyện Thanh Liêm'
            ],
            'Tỉnh Vĩnh Phúc' => [
                'TP. Vĩnh Yên', 'TP. Phúc Yên',
                'Huyện Bình Xuyên', 'Huyện Lập Thạch', 'Huyện Sông Lô',
                'Huyện Tam Đảo', 'Huyện Tam Dương', 'Huyện Vĩnh Tường', 'Huyện Yên Lạc'
            ],
            'Tỉnh Phú Thọ' => [
                'TP. Việt Trì', 'TX. Phú Thọ',
                'Huyện Cẩm Khê', 'Huyện Đoan Hùng', 'Huyện Hạ Hòa',
                'Huyện Lâm Thao', 'Huyện Phù Ninh', 'Huyện Tam Nông', 'Huyện Tân Sơn',
                'Huyện Thanh Ba', 'Huyện Thanh Sơn', 'Huyện Thanh Thủy', 'Huyện Yên Lập'
            ],
            'Tỉnh Hòa Bình' => [
                'TP. Hòa Bình',
                'Huyện Cao Phong', 'Huyện Đà Bắc', 'Huyện Kim Bôi',
                'Huyện Kỳ Sơn', 'Huyện Lạc Sơn', 'Huyện Lạc Thủy',
                'Huyện Lương Sơn', 'Huyện Mai Châu', 'Huyện Tân Lạc', 'Huyện Yên Thủy'
            ],
            'Tỉnh Lào Cai' => [
                'TP. Lào Cai',
                'Huyện Bảo Thắng', 'Huyện Bảo Yên', 'Huyện Bát Xát', 'Huyện Bắc Hà',
                'Huyện Mường Khương', 'Huyện Sa Pa', 'Huyện Si Ma Cai', 'Huyện Văn Bàn'
            ],
            'Tỉnh Yên Bái' => [
                'TP. Yên Bái', 'TX. Nghĩa Lộ',
                'Huyện Lục Yên', 'Huyện Mù Cang Chải', 'Huyện Trạm Tấu',
                'Huyện Trấn Yên', 'Huyện Văn Chấn', 'Huyện Văn Yên', 'Huyện Yên Bình'
            ],
            'Tỉnh Tuyên Quang' => [
                'TP. Tuyên Quang',
                'Huyện Chiêm Hóa', 'Huyện Hàm Yên', 'Huyện Lâm Bình',
                'Huyện Na Hang', 'Huyện Sơn Dương', 'Huyện Yên Sơn'
            ],
            'Tỉnh Hà Giang' => [
                'TP. Hà Giang',
                'Huyện Bắc Mê', 'Huyện Bắc Quang', 'Huyện Đồng Văn', 'Huyện Hoàng Su Phì',
                'Huyện Mèo Vạc', 'Huyện Quản Bạ', 'Huyện Quang Bình', 'Huyện Vị Xuyên', 'Huyện Xín Mần', 'Huyện Yên Minh'
            ],
            'Tỉnh Cao Bằng' => [
                'TP. Cao Bằng',
                'Huyện Bảo Lạc', 'Huyện Bảo Lâm', 'Huyện Hà Quảng',
                'Huyện Hạ Lang', 'Huyện Hòa An', 'Huyện Nguyên Bình', 'Huyện Quảng Hòa',
                'Huyện Thạch An', 'Huyện Trùng Khánh'
            ],
            'Tỉnh Bắc Kạn' => [
                'TP. Bắc Kạn',
                'Huyện Ba Bể', 'Huyện Bạch Thông', 'Huyện Chợ Đồn', 'Huyện Chợ Mới',
                'Huyện Na Rì', 'Huyện Ngân Sơn', 'Huyện Pác Nặm'
            ],
            'Tỉnh Lạng Sơn' => [
                'TP. Lạng Sơn',
                'Huyện Bắc Sơn', 'Huyện Bình Gia', 'Huyện Cao Lộc',
                'Huyện Chi Lăng', 'Huyện Đình Lập', 'Huyện Hữu Lũng',
                'Huyện Lộc Bình', 'Huyện Tràng Định', 'Huyện Văn Lãng', 'Huyện Văn Quan'
            ],
            'Tỉnh Thái Nguyên' => [
                'TP. Thái Nguyên', 'TP. Sông Công',
                'Huyện Đại Từ', 'Huyện Định Hóa', 'Huyện Đồng Hỷ',
                'Huyện Phú Bình', 'Huyện Phú Lương', 'Huyện Võ Nhai'
            ],
            'Tỉnh Sơn La' => [
                'TP. Sơn La',
                'Huyện Bắc Yên', 'Huyện Mai Sơn', 'Huyện Mộc Châu',
                'Huyện Mường La', 'Huyện Phù Yên', 'Huyện Quỳnh Nhai',
                'Huyện Sông Mã', 'Huyện Sốp Cộp', 'Huyện Thuận Châu', 'Huyện Vân Hồ', 'Huyện Yên Châu'
            ],
            'Tỉnh Điện Biên' => [
                'TP. Điện Biên Phủ', 'TX. Mường Lay',
                'Huyện Điện Biên', 'Huyện Điện Biên Đông', 'Huyện Mường Ảng',
                'Huyện Mường Chà', 'Huyện Mường Nhé', 'Huyện Nậm Pồ', 'Huyện Tủa Chùa', 'Huyện Tuần Giáo'
            ],
            'Tỉnh Lai Châu' => [
                'TP. Lai Châu',
                'Huyện Mường Tè', 'Huyện Nậm Nhùn', 'Huyện Phong Thổ',
                'Huyện Sìn Hồ', 'Huyện Tân Uyên', 'Huyện Tam Đường', 'Huyện Than Uyên'
            ]
        ],

    ];

    private $types = ['nhom_1', 'nhom_2', 'nhom_3', 'nhom_4'];

    public function definition()
    {
        // Tạo tên ngẫu nhiên (3, 4, hoặc 5 chữ)
        $nameParts = [];
        $nameParts[] = $this->faker->randomElement($this->firstNames);
        $numMiddleNames = $this->faker->randomElement([1, 2, 3]); // 1-3 tên lót
        for ($i = 0; $i < $numMiddleNames; $i++) {
            $nameParts[] = $this->faker->randomElement($this->middleNames);
        }
        $nameParts[] = $this->faker->randomElement($this->lastNames);
        $fullName = implode(' ', $nameParts);

        // Tạo email duy nhất bằng cách thêm chuỗi ngẫu nhiên
        $emailBase = Str::slug(implode('', array_slice($nameParts, -2)), '');
        $email = Str::lower($emailBase . '_' . Str::random(8) . '@gmail.com'); // Tăng lên 8 ký tự để giảm khả năng trùng

        // Tạo địa chỉ theo miền
        $region = $this->faker->randomElement(array_keys($this->regions));
        $province = $this->faker->randomElement(array_keys($this->regions[$region]));
        $district = $this->faker->randomElement($this->regions[$region][$province]);
        $address = "$district, $province";

        // Tạo số điện thoại
        $prefixes = ['090', '091', '093', '097', '098' , '099', '032', '033', '034'];
        $phone = $prefixes[array_rand($prefixes)] . $this->faker->numberBetween(1000000, 9999999);

        return [
            'qrcode' => Str::random(16),
            'name' => $fullName,
            'email' => $email,
            'type' => $this->faker->randomElement($this->types),
            'position' => $this->faker->randomElement($this->positions),
            'company' => $this->faker->randomElement($this->companies),
            'region' => $region,
            'phone' => $phone,
            'address' => $address,
        ];
    }
}