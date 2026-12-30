<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Network cho Laravel"></p>

# Showcase: HiTechCloud Network cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Danh sách IP và reverse DNS trong hệ thống kiểm kê mạng Laravel.

Tải về: [PowerPoint](hitechcloud-network-laravel-vi.pptx) · [PDF](hitechcloud-network-laravel-vi.pdf)

## Một chỗ duy nhất cho client API

| Trước đây | Với dự án này |
| --- | --- |
| Ứng dụng kiểm kê phải nhập tay | Job theo lịch nhập địa chỉ, dải mạng và tên PTR |
| Kiểm thử gọi API thật hoặc bị bỏ qua | Bind HttpSender của bạn, client chạy không cần mạng |
| Nơi nào cần là lại tự khởi tạo client PHP | Một singleton dùng qua dependency injection, facade hoặc container |

## Có gì sau lệnh composer require

<img src="images/features-vi.png" alt="IP được cấp; Reverse DNS; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Gói nằm ở đâu trong ứng dụng

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Từng phần và nhiệm vụ

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/network-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/network-sdk | Client PHP với 17 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-network.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Đưa vào chạy

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/network-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-network-config

# .env
HITECHCLOUD_TOKEN=...
HITECHCLOUD_API_URL=ote      # sandbox, remove for production

php artisan hitechcloud:network:ping
php artisan hitechcloud:network:endpoints
```

## Giới hạn cần tính trước

- **Không cấu hình lưu lượng.** Luật cân bằng tải, peer VPN và cache CDN không nằm trong API này
- **PTR cần bản ghi xuôi.** Hãy tạo bản ghi xuôi trước, nếu không máy chủ thư khác vẫn từ chối
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-network-laravel-vi.pdf)
