# Hệ thống Quản lý Sinh viên (CodeIgniter 4)

![PHP](https://img.shields.io/badge/PHP-%5E8.2-777BB4?logo=php&logoColor=white)
![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.7-EF4223?logo=codeigniter&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-InnoDB-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.0-7952B3?logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

Ứng dụng web **Quản lý Sinh viên & Học vụ** được xây dựng trên nền tảng **CodeIgniter 4**, **MySQL** và **Bootstrap 5**. Dự án cung cấp đầy đủ các phân hệ quản trị đào tạo từ quản lý giảng viên, lớp hành chính, hồ sơ sinh viên, danh mục môn học, mở lớp học phần cho đến đăng ký học phần, nhập điểm và tự động tính **GPA tích lũy hệ 4.0**.

---

## Mục lục

- [Tính năng chính](#tính-năng-chính)
- [Quy tắc tính điểm & GPA](#quy-tắc-tính-điểm--gpa)
- [Công nghệ sử dụng](#công-nghệ-sử-dụng)
- [Thiết kế cơ sở dữ liệu](#thiết-kế-cơ-sở-dữ-liệu)
- [Cấu trúc thư mục](#cấu-trúc-thư-mục)
- [Yêu cầu hệ thống](#yêu-cầu-hệ-thống)
- [Hướng dẫn cài đặt](#hướng-dẫn-cài-đặt)
- [Danh sách đường dẫn chính](#danh-sách-đường-dẫn-chính)
- [Kiểm thử](#kiểm-thử)
- [Giấy phép](#giấy-phép)

---

## Tính năng chính

Hệ thống gồm **6 phân hệ quản trị** được bố trí qua thanh điều hướng Sidebar trực quan:

1. **Quản lý Giảng viên (`/giang-vien`)**
   - Thêm, sửa, xóa và tìm kiếm giảng viên theo mã giảng viên, họ tên, email hoặc khoa.
   - Quản lý học vị (`ThS.`, `TS.`, `PGS.TS.`, `GS.TS.`), chuyên môn và trạng thái công tác (`Đang công tác`, `Nghỉ phép`, `Đã nghỉ việc`).
   - Tự động thống kê số lớp hành chính làm cố vấn và số lớp học phần đang phụ trách.

2. **Quản lý Lớp hành chính (`/lop-hanh-chinh`)**
   - Quản lý mã lớp, tên lớp, khoa, niên khóa và phân công giảng viên cố vấn học tập (CVHT).
   - Tìm kiếm theo mã lớp, tên lớp, khoa, niên khóa hoặc tên cố vấn; tự động đếm sĩ số sinh viên thuộc từng lớp.

3. **Quản lý Sinh viên (`/sinh-vien`)**
   - Quản lý hồ sơ sinh viên (mã SV, họ tên, giới tính, ngày sinh, email, SĐT, địa chỉ, lớp hành chính, trạng thái học tập).
   - Hiển thị thông tin lớp hành chính, giảng viên cố vấn học tập và **GPA tích lũy hệ 4.0** được đồng bộ tự động từ bảng điểm.
   - Tìm kiếm và lọc kết hợp theo từ khóa, lớp hành chính và trạng thái (`Đang học`, `Bảo lưu`, `Đã tốt nghiệp`, `Thôi học`).

4. **Quản lý Môn học (`/mon-hoc`)**
   - Quản lý danh mục môn học (mã môn, tên môn, số tín chỉ từ 1–15, khoa phụ trách).
   - Thống kê số lớp học phần đã mở theo từng môn và kiểm tra ràng buộc toàn vẹn (ngăn xóa môn học đang có lớp học phần sử dụng).

5. **Quản lý Lớp học phần (`/lop-hoc-phan`)**
   - Mở lớp học phần theo môn học và học kỳ, phân công giảng viên giảng dạy, phòng học, lịch học, sĩ số tối đa và trạng thái (`Đang mở`, `Đang học`, `Đã kết thúc`, `Hủy`).
   - Theo dõi sĩ số đăng ký thực tế (`đã đăng ký / tối đa`) và lọc đa tiêu chí theo từ khóa, môn học, giảng viên và học kỳ.

6. **Bảng điểm & Đăng ký học phần (`/bang-diem`)**
   - Đăng ký sinh viên vào lớp học phần (có kiểm tra chống đăng ký trùng lặp trong cùng một lớp học phần).
   - Hỗ trợ lưu đăng ký khi chưa có điểm (trạng thái `Đang học`), hủy học phần (`Đã hủy`), hoặc nhập 3 đầu điểm thành phần (chuyên cần, giữa kỳ, cuối kỳ).
   - Khi nhập đủ 3 đầu điểm hợp lệ, hệ thống tự động tính điểm tổng kết, điểm chữ, điểm hệ 4.0, xác định trạng thái `Đạt` / `Không đạt` và **cập nhật lại GPA tích lũy** của sinh viên ngay lập tức (kể cả khi sửa hoặc xóa bản ghi điểm).
   - Lọc bảng điểm theo từ khóa, lớp học phần, học kỳ và trạng thái.

- **Bảo vệ & Xác thực dữ liệu**: Toàn bộ Model tích hợp Validation tiếng Việt (kiểm tra khóa duy nhất, khóa ngoại tồn tại, miền giá trị hợp lệ); các biểu mẫu sử dụng `csrf_field()` (có thể bật bộ lọc `csrf` toàn cục trong `app/Config/Filters.php`).

---

## Quy tắc tính điểm & GPA

Logic học vụ được cài đặt tập trung tại [`app/Helpers/hoc_vu_helper.php`](app/Helpers/hoc_vu_helper.php) và [`app/Models/BangDiemModel.php`](app/Models/BangDiemModel.php).

### 1. Điểm tổng kết học phần (hệ 10)

```text
Điểm tổng kết = Chuyên cần × 10% + Giữa kỳ × 30% + Cuối kỳ × 60%   (làm tròn 2 chữ số thập phân)
```

### 2. Bảng quy đổi điểm chữ & hệ 4.0

| Điểm tổng kết (hệ 10) | Điểm chữ | Điểm hệ 4.0 | Trạng thái |
| :---: | :---: | :---: | :---: |
| 8.50 – 10.00 | **A** | 4.00 | Đạt |
| 8.00 – 8.49 | **B+** | 3.50 | Đạt |
| 7.00 – 7.99 | **B** | 3.00 | Đạt |
| 6.50 – 6.99 | **C+** | 2.50 | Đạt |
| 5.50 – 6.49 | **C** | 2.00 | Đạt |
| 5.00 – 5.49 | **D+** | 1.50 | Đạt |
| 4.00 – 4.99 | **D** | 1.00 | Đạt |
| < 4.00 | **F** | 0.00 | Không đạt |

### 3. Tính GPA tích lũy (hệ 4.0) & Xếp loại học lực

```text
GPA tích lũy = Σ (Điểm hệ 4.0 cao nhất của từng môn × Số tín chỉ) / Σ (Số tín chỉ)
```

- Chỉ tính các học phần đã có điểm và không ở trạng thái `Đã hủy`.
- Nếu sinh viên học lại / học cải thiện cùng một môn học ở nhiều lớp học phần khác nhau, hệ thống tự động lấy **điểm hệ 4.0 cao nhất** của môn đó.
- Xếp loại học lực (hàm `xepLoaiHocLuc()`):
  - **Xuất sắc**: `GPA ≥ 3.60`
  - **Giỏi**: `3.20 ≤ GPA < 3.60`
  - **Khá**: `2.50 ≤ GPA < 3.20`
  - **Trung bình**: `2.00 ≤ GPA < 2.50`
  - **Yếu**: `GPA < 2.00`

---

## Công nghệ sử dụng

- **Backend**: PHP `^8.2`, [CodeIgniter 4](https://codeigniter.com/) (`^4.7`)
- **Cơ sở dữ liệu**: MySQL (Engine `InnoDB`, charset `utf8mb4`)
- **Frontend**: Bootstrap `5.0.2`, Bootstrap Icons, HTML5 / CSS3
- **Công cụ**: Composer, Spark CLI, PHPUnit `^10.5`

---

## Thiết kế cơ sở dữ liệu

Cơ sở dữ liệu gồm **6 bảng** có ràng buộc khóa ngoại chặt chẽ, được khởi tạo thông qua Migration của CodeIgniter 4:

```mermaid
erDiagram
    giang_vien ||--o{ lop_hanh_chinh : "co_van (SET NULL)"
    giang_vien ||--o{ lop_hoc_phan : "giang_day (SET NULL)"
    lop_hanh_chinh ||--o{ sinh_vien : "thuoc_lop (SET NULL)"
    mon_hoc ||--o{ lop_hoc_phan : "mo_lop (RESTRICT)"
    sinh_vien ||--o{ bang_diem : "dang_ky (CASCADE)"
    lop_hoc_phan ||--o{ bang_diem : "co_diem (CASCADE)"
```

| Bảng | Mô tả | Khóa ngoại & Ràng buộc chính |
| :--- | :--- | :--- |
| `giang_vien` | Thông tin giảng viên, học vị, khoa, trạng thái | `UNIQUE(ma_giang_vien)`, `UNIQUE(email)` |
| `lop_hanh_chinh` | Danh sách lớp hành chính, niên khóa | `UNIQUE(ma_lop)`, `id_co_van → giang_vien.id` (`ON DELETE SET NULL`) |
| `sinh_vien` | Hồ sơ sinh viên và `diem_tb_tich_luy` | `UNIQUE(ma_sinh_vien)`, `UNIQUE(email)`, `id_lop_hanh_chinh → lop_hanh_chinh.id` (`ON DELETE SET NULL`) |
| `mon_hoc` | Danh mục môn học và số tín chỉ | `UNIQUE(ma_mon_hoc)` |
| `lop_hoc_phan` | Lớp học phần mở theo kỳ, phòng & lịch học | `UNIQUE(ma_lop_hp)`, `id_mon_hoc → mon_hoc.id` (`ON DELETE RESTRICT`), `id_giang_vien → giang_vien.id` (`ON DELETE SET NULL`) |
| `bang_diem` | Đăng ký học phần và điểm chi tiết | `UNIQUE(id_sinh_vien, id_lop_hoc_phan)`, `id_sinh_vien → sinh_vien.id` (`ON DELETE CASCADE`), `id_lop_hoc_phan → lop_hoc_phan.id` (`ON DELETE CASCADE`) |

---

## Cấu trúc thư mục

```text
ci4-quan-ly-sinh-vien/
├── app/
│   ├── Config/
│   │   ├── Autoload.php               # Nạp sẵn helper url, form, hoc_vu
│   │   ├── Database.php               # Cấu hình kết nối CSDL
│   │   └── Routes.php                 # Định nghĩa tuyến đường cho 6 phân hệ
│   ├── Controllers/
│   │   ├── GiangVienController.php
│   │   ├── LopHanhChinhController.php
│   │   ├── SinhVienController.php
│   │   ├── MonHocController.php
│   │   ├── LopHocPhanController.php
│   │   └── BangDiemController.php
│   ├── Database/
│   │   ├── Migrations/                # 6 file migration tạo 6 bảng InnoDB
│   │   └── Seeds/
│   │       └── DatabaseSeeder.php     # Seeder tạo dữ liệu mẫu cho cả 6 bảng
│   ├── Helpers/
│   │   └── hoc_vu_helper.php          # Hàm tinhKetQuaMonHoc() & xepLoaiHocLuc()
│   ├── Models/
│   │   ├── GiangVienModel.php
│   │   ├── LopHanhChinhModel.php
│   │   ├── SinhVienModel.php
│   │   ├── MonHocModel.php
│   │   ├── LopHocPhanModel.php
│   │   └── BangDiemModel.php
│   └── Views/
│       ├── layouts/main.php           # Layout quản trị chung (Sidebar + Alerts)
│       ├── giang_vien/                # index.php, form.php
│       ├── lop_hanh_chinh/            # index.php, form.php
│       ├── sinh_vien/                 # index.php, form.php
│       ├── mon_hoc/                   # index.php, form.php
│       ├── lop_hoc_phan/              # index.php, form.php
│       └── bang_diem/                 # index.php, form.php
├── public/
│   ├── index.php                      # Entry point của ứng dụng (DocumentRoot)
│   └── assets/                        # Bootstrap 5 CSS/JS và CSS tùy chỉnh
├── tests/                             # Bộ kiểm thử PHPUnit
├── composer.json
└── spark                              # Công cụ dòng lệnh CodeIgniter 4
```

---

## Yêu cầu hệ thống

- **PHP** `>= 8.2` với các extension:
  - `intl`
  - `mbstring`
  - `json`
  - `mysqli` / `mysqlnd`
- **Composer** `>= 2.x`
- **MySQL** `>= 5.7` / `8.0` (hoặc MariaDB tương đương)
- Web server (Laragon, XAMPP, Apache, Nginx) hoặc PHP built-in server thông qua `php spark serve`.

---

## Hướng dẫn cài đặt

### Bước 1: Clone mã nguồn

```bash
git clone https://github.com/Duc-Minhh/quan-ly-sinh-vien-ci4.git
cd quan-ly-sinh-vien-ci4
```

### Bước 2: Cài đặt thư viện PHP

```bash
composer install
```

### Bước 3: Tạo cơ sở dữ liệu MySQL

Tạo một database mới trong MySQL (ví dụ: `quan_ly_sinh_vien`):

```sql
CREATE DATABASE quan_ly_sinh_vien
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;
```

### Bước 4: Cấu hình môi trường (`.env`)

Tạo file `.env` ở thư mục gốc của dự án với nội dung tham khảo sau (điều chỉnh thông tin phù hợp với máy của bạn):

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = quan_ly_sinh_vien
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = 3306
```

### Bước 5: Chạy Migration và Seed dữ liệu mẫu

```bash
php spark migrate
php spark db:seed DatabaseSeeder
```

> `DatabaseSeeder` sẽ tự động khởi tạo dữ liệu mẫu gồm: **3 giảng viên**, **3 lớp hành chính**, **3 sinh viên**, **3 môn học**, **4 lớp học phần** và **5 bản ghi bảng điểm** (nếu bảng `giang_vien` chưa có dữ liệu).

### Bước 6: Khởi chạy ứng dụng

**Cách 1: Dùng Spark CLI (nhanh nhất)**

```bash
php spark serve
```

Sau đó mở trình duyệt và truy cập: `http://localhost:8080/giang-vien`

**Cách 2: Dùng Laragon / Virtual Host (Apache hoặc Nginx)**

- Trỏ DocumentRoot vào thư mục `public/` của dự án (không trỏ vào thư mục gốc).
- Cập nhật `app.baseURL` trong file `.env` theo tên miền ảo (ví dụ: `http://ci4-quan-ly-sinh-vien.test/`).
- Truy cập `http://ci4-quan-ly-sinh-vien.test/giang-vien`.

---

## Danh sách đường dẫn chính

Mỗi phân hệ đều tuân theo bộ đường dẫn CRUD nhất quán:

| Phân hệ | Danh sách | Thêm mới | Cập nhật | Xóa (`POST`) |
| :--- | :--- | :--- | :--- | :--- |
| **Giảng viên** | `GET /giang-vien` | `GET /giang-vien/them`<br>`POST /giang-vien/luu` | `GET /giang-vien/sua/{id}`<br>`POST /giang-vien/cap-nhat/{id}` | `POST /giang-vien/xoa/{id}` |
| **Lớp hành chính** | `GET /lop-hanh-chinh` | `GET /lop-hanh-chinh/them`<br>`POST /lop-hanh-chinh/luu` | `GET /lop-hanh-chinh/sua/{id}`<br>`POST /lop-hanh-chinh/cap-nhat/{id}` | `POST /lop-hanh-chinh/xoa/{id}` |
| **Sinh viên** | `GET /sinh-vien` | `GET /sinh-vien/them`<br>`POST /sinh-vien/luu` | `GET /sinh-vien/sua/{id}`<br>`POST /sinh-vien/cap-nhat/{id}` | `POST /sinh-vien/xoa/{id}` |
| **Môn học** | `GET /mon-hoc` | `GET /mon-hoc/them`<br>`POST /mon-hoc/luu` | `GET /mon-hoc/sua/{id}`<br>`POST /mon-hoc/cap-nhat/{id}` | `POST /mon-hoc/xoa/{id}` |
| **Lớp học phần** | `GET /lop-hoc-phan` | `GET /lop-hoc-phan/them`<br>`POST /lop-hoc-phan/luu` | `GET /lop-hoc-phan/sua/{id}`<br>`POST /lop-hoc-phan/cap-nhat/{id}` | `POST /lop-hoc-phan/xoa/{id}` |
| **Bảng điểm** | `GET /bang-diem` | `GET /bang-diem/them`<br>`POST /bang-diem/luu` | `GET /bang-diem/sua/{id}`<br>`POST /bang-diem/cap-nhat/{id}` | `POST /bang-diem/xoa/{id}` |

---

## Kiểm thử

Chạy bộ test PHPUnit bằng lệnh:

```bash
composer test
```

---

## Giấy phép

Dự án được phát hành theo giấy phép **MIT**. Xem chi tiết tại file [LICENSE](LICENSE).
