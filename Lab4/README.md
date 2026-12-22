# Lab 4

1. **MySQL và phpMyAdmin:** MySQL là hệ quản trị CSDL (server lưu và xử lý dữ liệu). phpMyAdmin là công cụ web để quản lý MySQL bằng giao diện (tạo bảng, chạy SQL, export, import).
2. **Database, Table, Record, Field:** Database là tập hợp các bảng; Table là bảng lưu dữ liệu một đối tượng; Record là một dòng dữ liệu; Field là một cột (thuộc tính).
3. **PRIMARY KEY, AUTO_INCREMENT, UNIQUE:** PRIMARY KEY là khóa chính, định danh duy nhất mỗi dòng, không rỗng. AUTO_INCREMENT là tự tăng giá trị khi thêm dòng. UNIQUE không cho trùng giá trị trong cột (ví dụ studentcode).
4. **MySQLi Procedural và Object-Oriented:** Procedural dùng hàm (mysqli_connect, mysqli_query). Object-Oriented dùng đối tượng và phương thức (new mysqli, $conn->query). Cả hai cùng chức năng, OOP gọn và dễ tổ chức hơn.
5. **fetch_assoc() và fetch_all():** fetch_assoc() lấy từng dòng một dưới dạng mảng kết hợp (dùng trong vòng lặp while). fetch_all() lấy toàn bộ kết quả một lần thành mảng nhiều chiều.
6. **Export và Import:** Export sao lưu CSDL ra file .sql để dự phòng hoặc chuyển máy. Import phục hồi CSDL từ file .sql.

# Lab 5

**Giống nhau:** cùng dùng `new PDO($dsn, ...)`, cùng `query()`, `prepare()/execute()`,
`fetch()/fetchAll()`, cùng xử lý lỗi bằng try...catch với PDOException,
và đóng kết nối bằng cách gán `$conn = null`.

**Khác nhau:**
- DSN khác nhau: `mysql:host=...;dbname=...` và `sqlite:đường_dẫn_file`.
- MySQL cần server chạy, có host, port, username, password; SQLite chỉ là một file, không cần các thông tin này.
- Kiểu dữ liệu và cú pháp SQL hơi khác (AUTO_INCREMENT với AUTOINCREMENT, VARCHAR với TEXT).
- SQLite tự tạo file khi kết nối, MySQL phải tạo database trước.