# Triển khai Chạm trên gói miễn phí

1. Giải nén gói Cham-Render.zip. Tạo kho GitHub riêng tư tại https://github.com/new và tải nội dung thư mục lên. Dockerfile, artisan và render.yaml phải nằm ngay ở gốc kho. Giữ public/.htaccess và không tải tệp .env hoặc database.sqlite.
2. Tạo dự án Free tại https://console.neon.tech, chọn Connect và sao chép đường dẫn PostgreSQL trực tiếp có sslmode=require. Nếu có channel_binding=require, dùng chuỗi kết nối tương thích với PHP PDO PostgreSQL.
3. Tạo khóa ở https://console.groq.com/keys trên gói Free. Không gửi khóa trong chat hoặc đưa lên GitHub.
4. Vào https://dashboard.render.com chọn New → Blueprint, kết nối kho GitHub, nhập DB_URL từ Neon và AI_API_KEY từ Groq. Xác nhận dịch vụ ở gói Free trước khi triển khai. Giữ nguyên APP_SECRET do Render tự tạo.
5. Khi Render báo Live, mở địa chỉ HTTPS .onrender.com. Đăng ký tài khoản mới. Bản triển khai tạo 20 câu hỏi từ migration, không sao chép người dùng hay bài làm từ máy cá nhân.
6. Để cấp quyền quản trị, đăng ký tài khoản của bạn trước, kiểm tra đúng ID và email trong Neon SQL Editor rồi chạy UPDATE users SET role = 'admin' WHERE id = 123 AND email = 'dia-chi-cua-ban'; thay cả hai giá trị. Đăng xuất và đăng nhập lại.

Gói miễn phí có giới hạn tài nguyên. Máy chủ có thể cần khởi động lại sau thời gian không có truy cập. Nếu AI hết hạn mức, bài đã nộp vẫn lưu và có thể thử lại trong lịch sử. Bản online dùng Groq để xử lý tin nhắn và phân tích bài khảo sát. Chỉ đưa dữ liệu sinh viên thật lên sau khi có sự đồng ý và rà soát quyền riêng tư.