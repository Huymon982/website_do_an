(() => {
  const translations = {
    'Pathwise — Định hướng tương lai': 'Pathwise — Career direction',
    'chạm': 'Cham', 'chạm · Quản trị': 'Cham · Administration',
    'KHÔNG GIAN CỦA BẠN': 'YOUR SPACE', 'Tổng quan': 'Overview',
    'Hồ sơ cá nhân': 'Personal profile', 'Đánh giá năng lực': 'Skills assessment',
    'Định hướng nghề': 'Career guidance', 'Phát triển kỹ năng': 'Skill development',
    'Lộ trình học tập': 'Learning roadmap', 'Tài liệu học tập': 'Learning resources',
    'Theo dõi tiến độ': 'Progress tracking', 'Lịch sử kết quả': 'Results history',
    '✦ Một bước nhỏ mỗi ngày': '✦ One small step every day',
    'Khám phá thế mạnh để tự tin chọn con đường của riêng bạn.': 'Discover your strengths and choose your own path with confidence.',
    'Sinh viên': 'Student', 'Chào bạn,': 'Hello,',
    'Mỗi khám phá hôm nay đưa bạn gần hơn tới phiên bản tốt nhất của mình.': 'Every discovery brings you closer to your best self.',
    '✦ HÀNH TRÌNH KHÁM PHÁ BẢN THÂN': '✦ YOUR SELF-DISCOVERY JOURNEY',
    'Con đường phù hợp bắt đầu từ việc hiểu chính mình.': 'The right path starts with understanding yourself.',
    'Hoàn thành bài đánh giá để xem câu trả lời đã ghi nhận và nội dung nghề nghiệp có trong thư viện.': 'Complete the assessment to review your answers and explore career resources in the library.',
    'Bắt đầu khám phá  →': 'Start exploring →', 'Bắt đầu khám phá →': 'Start exploring →',
    'Bài đánh giá': 'Assessment', 'Điểm tự đánh giá đã ghi': 'Self-assessment score',
    'Chưa có': 'None yet', 'Chuỗi học tập': 'Learning streak', 'Chưa ghi nhận': 'Not recorded',
    'Tiến độ khảo sát': 'Assessment progress', 'Tiếp tục hành trình': 'Continue your journey',
    'Xem lộ trình →': 'View roadmap →', 'Khám phá năng lực & sở thích': 'Explore your strengths and interests',
    '20 câu hỏi · khoảng 7 phút': '20 questions · about 7 minutes', 'Chưa bắt đầu': 'Not started',
    'Gợi ý hôm nay': 'Today’s suggestion', 'Danh mục nghề nghiệp': 'Career library',
    'Khám phá tất cả →': 'Explore all →', 'Không gian của bạn': 'Your space',
    'Chia sẻ một chút về bản thân để nhận gợi ý phù hợp hơn.': 'Tell us a little about yourself to get more relevant suggestions.',
    'Thông tin cơ bản': 'Basic information', 'Họ và tên': 'Full name', 'Email': 'Email',
    'Trường học': 'School', 'Ngành học': 'Field of study', 'Sinh viên năm': 'Year of study',
    'Năm nhất': 'First year', 'Năm hai': 'Second year', 'Năm ba': 'Third year', 'Năm tư': 'Fourth year',
    'Khác': 'Other', 'Sở thích': 'Interests', 'Lưu hồ sơ': 'Save profile',
    'Đánh giá năng lực · 7 phút': 'Skills assessment · 7 minutes',
    'Bản đồ khám phá bản thân': 'Self-discovery map',
    'Không có câu trả lời đúng hay sai. Hãy chọn điều giống bạn nhất.': 'There are no right or wrong answers. Choose what feels most like you.',
    '← Quay lại': '← Back', 'Tiếp theo →': 'Next →', 'Xem kết quả →': 'View results →',
    'Kết quả đánh giá': 'Assessment results', 'Tổng hợp câu trả lời': 'Answer summary',
    'Các câu trả lời bạn đã lưu và điểm tự đánh giá theo thang điểm.': 'Your saved answers and self-assessment ratings.',
    '✦ BẢN TỔNG HỢP CÂU TRẢ LỜI': '✦ ANSWER SUMMARY',
    'Bạn đang trên hành trình khám phá': 'You are on a journey of discovery',
    'Kết quả hiển thị trực tiếp câu trả lời đã ghi nhận, không suy đoán mức độ phù hợp nghề nghiệp.': 'Results show your recorded answers directly and do not infer career suitability.',
    'Điểm tự đánh giá': 'Self-assessment score', 'Câu trả lời đã ghi nhận': 'Recorded answers',
    'Câu trả lời và điểm thang đo sẽ hiển thị tại đây.': 'Your answers and rating scores will appear here.',
    'Khám phá tương lai': 'Explore your future', 'Định hướng nghề nghiệp': 'Career guidance',
    'Danh mục nghề nghiệp do quản trị viên công bố.': 'Career options published by the administrator.',
    'Phát triển bản thân': 'Personal development', 'Kỹ năng của bạn': 'Your skills',
    'Theo dõi thế mạnh hiện tại và chọn kỹ năng muốn rèn luyện tiếp theo.': 'Track your current strengths and choose the next skills to develop.',
    'Kỹ năng nên ưu tiên trong tháng này': 'Skills to focus on this month',
    'Kế hoạch phát triển': 'Development plan',
    'Lộ trình được xây dựng từ dữ liệu quản trị và kế hoạch bạn đã lưu.': 'Your roadmap is based on administrator resources and your saved plans.',
    'Lộ trình đang hoạt động': 'Active roadmap', 'Mục tiêu của mình': 'My goal',
    'Mục tiêu học tập': 'Learning goal', 'Lưu mục tiêu': 'Save goal',
    'Thư viện của bạn': 'Your library', 'Nguồn tham khảo để mở rộng hiểu biết và bắt đầu rèn luyện.': 'Resources to broaden your knowledge and start practicing.',
    'Những bước tiến của bạn': 'Your progress', 'Chỉ số lấy từ câu trả lời và hoạt động đã được ghi nhận.': 'Metrics based on your answers and recorded activity.',
    'Câu đã trả lời': 'Questions answered', 'Bài đánh giá hoàn tất': 'Assessments completed',
    'Khảo sát định hướng nghề nghiệp': 'Career guidance survey', 'Hoạt động đã ghi nhận': 'Recorded activity',
    'Chưa có hoạt động được ghi nhận.': 'No activity recorded yet.', 'Dữ liệu cá nhân': 'Personal data',
    'Thông tin hiển thị lấy từ lần đánh giá gần nhất đã được lưu.': 'Information shown comes from your latest saved assessment.',
    'Ngày thực hiện': 'Date', 'Tiến độ': 'Progress', 'Trạng thái': 'Status',
    'Chưa có kết quả nào. Hãy hoàn thành khảo sát đầu tiên nhé.': 'There are no results yet. Complete your first assessment to get started.',
    'Thông tin cá nhân': 'Personal information', 'Tài khoản': 'Account',
    'Tùy chỉnh giao diện': 'Appearance settings', 'Quyền riêng tư': 'Privacy',
    'Giao diện': 'Appearance', 'Sáng': 'Light', 'Tối': 'Dark',
    'Ngôn ngữ': 'Language', 'Tiếng Việt': 'Vietnamese', 'Đăng xuất': 'Sign out',
    'Đăng nhập': 'Sign in', 'Khách': 'Guest', 'Tin mới nhất': 'Latest update',
    'Chưa có tin mới.': 'No new updates.', 'Bài đánh giá năng lực của bạn đã được hoàn thành.': 'Your skills assessment has been completed.',
    'Chưa có thông báo mới.': 'No new notifications.', 'Đã lưu ngôn ngữ.': 'Language preference saved.',
    'Vui lòng nhập họ tên và email.': 'Please enter your name and email.',
    'Đã lưu hồ sơ trên thiết bị này. Đăng nhập để đồng bộ giữa các thiết bị.': 'Profile saved on this device. Sign in to sync across devices.',
    'Bạn đã trả lời': 'You answered', 'Hãy trả lời đủ câu trong phần này trước khi tiếp tục.': 'Please answer every question in this section before continuing.',
    'Còn câu hỏi chưa trả lời. Kiểm tra lại trước khi hoàn tất.': 'Some questions are unanswered. Review them before finishing.',
    'Lưu thay đổi': 'Save changes', 'Hủy': 'Cancel', 'Đóng': 'Close',
    'Phân tích bằng văn bản': 'Text analysis', 'Phân tích bằng giọng nói': 'Voice analysis',
    'Nghe đọc kết quả': 'Listen to results', 'Dừng đọc': 'Stop reading',
    'TỔNG QUAN': 'OVERVIEW', 'Dashboard': 'Dashboard', 'QUẢN LÝ NỘI DUNG': 'CONTENT MANAGEMENT',
    'Câu hỏi': 'Questions', 'Bài đánh giá': 'Assessments', 'Năng lực & tiêu chí': 'Competencies & criteria',
    'Ngành nghề': 'Careers', 'Kỹ năng': 'Skills', 'Khóa học & tài liệu': 'Courses & resources',
    'Cấu hình AI': 'AI configuration', 'Lộ trình học tập': 'Learning roadmaps', 'HỆ THỐNG': 'SYSTEM',
    'Thống kê & báo cáo': 'Analytics & reports', 'Quản trị hệ thống': 'System administration',
    'Tài khoản quản trị': 'Administrator accounts', 'Không gian quản trị chạm': 'Cham administration',
    'Quản lý nội dung định hướng nghề nghiệp và dữ liệu sinh viên.': 'Manage career guidance content and student data.',
    'chạm /': 'Cham /', 'QUẢN LÝ': 'MANAGEMENT', 'Nội dung': 'Content', 'Xuất CSV': 'Export CSV',
    '＋ Thêm mới': '＋ Add new', 'PHÂN TÍCH DỮ LIỆU': 'DATA ANALYTICS',
    'Tổng hợp lượt đánh giá hoàn thành và phân bố sinh viên theo ngành học.': 'Summary of completed assessments and students by field of study.',
    'Lượt đánh giá hoàn thành': 'Completed assessments', 'Nhóm nghề đang hoạt động': 'Active career groups',
    'Sinh viên theo ngành học': 'Students by field of study', 'Lượt đánh giá theo tháng': 'Assessments by month',
    'BẢO MẬT & CẤU HÌNH': 'SECURITY & CONFIGURATION',
    'Thiết lập chung và các nguyên tắc vận hành cho trang quản trị.': 'General settings and administration policies.',
    'Thông tin triển khai': 'Deployment information', 'Tên ứng dụng': 'Application name',
    'Đăng nhập quản trị': 'Administrator sign-in', 'Phân quyền theo vai trò tài khoản': 'Access is controlled by account role.',
    'Bảo vệ thông tin AI': 'AI data protection', 'API key được mã hóa khi lưu': 'API keys are encrypted when stored.',
    'Cơ sở dữ liệu': 'Database', 'Laravel Eloquent · SQLite hiện tại': 'Laravel Eloquent · SQLite',
    'Tạo tài khoản admin đầu tiên bằng cách đăng ký tài khoản bình thường, sau đó chạy': 'Create the first administrator account by registering normally, then run',
    'trong thư mục dự án. Không có mật khẩu quản trị mặc định.': 'in the project directory. There is no default administrator password.',
    'TỔNG QUAN HỆ THỐNG': 'SYSTEM OVERVIEW',
    'Theo dõi hoạt động và quản lý nội dung trên chạm.': 'Monitor activity and manage Cham content.',
    'Bài đánh giá hoàn thành': 'Completed assessments', 'Nội dung đang hoạt động': 'Active content',
    'Truy cập nhanh': 'Quick access', 'Quản lý sinh viên': 'Manage students', 'Tài khoản và hồ sơ': 'Accounts and profiles',
    'Ngân hàng câu hỏi': 'Question bank', 'Nội dung khảo sát': 'Assessment content',
    'Gợi ý hướng nghiệp': 'Career suggestions', 'Tài liệu học tập': 'Learning resources',
    'Khóa học và liên kết': 'Courses and links', 'Nhà cung cấp và mô hình': 'Providers and models',
    'Báo cáo': 'Reports', 'Thống kê dữ liệu': 'Data analytics', 'Tình trạng nội dung': 'Content status',
    'Đang tải thống kê…': 'Loading statistics…',
    'Câu hỏi và nội dung được lưu trong cơ sở dữ liệu. Chỉ tài khoản có quyền quản trị mới truy cập được màn hình này.': 'Questions and content are stored in the database. Only administrator accounts can access this page.',
    'Thêm nội dung': 'Add content', 'Thông tin sẽ được lưu vào cơ sở dữ liệu.': 'Information will be saved to the database.',
    'Chỉnh sửa ': 'Edit ', 'Tên': 'Name', 'Thứ tự hiển thị': 'Display order',
    'Đang hoạt động / hiển thị': 'Active / visible', 'Tìm kiếm…': 'Search…',
    'Tìm kiếm': 'Search', 'Chưa có dữ liệu. Nhấn “Thêm mới” để bắt đầu.': 'No data yet. Select “Add new” to get started.',
    'Không có dữ liệu để xuất.': 'There is no data to export.', 'Ít nhất 8 ký tự': 'At least 8 characters',
    'Mật khẩu': 'Password', 'Mật khẩu mới (để trống nếu giữ nguyên)': 'New password (leave blank to keep current)',
    'Câu trả lời đã ghi nhận': 'Recorded answers', 'Trạng thái nội dung': 'Content status',
    'Bài đánh giá': 'Assessments', 'Sinh viên theo ngành học': 'Students by field of study',
    'Câu hỏi đánh giá': 'Assessment questions', 'Năng lực': 'Competencies', 'Lộ trình': 'Roadmap',
    'Khóa học': 'Courses', 'Tài liệu': 'Resources', 'Mục tiêu': 'Goal', 'Mô tả': 'Description',
    'Chi tiết': 'Details', 'Trạng thái': 'Status', 'THAO TÁC': 'ACTIONS',
    'Tên nội dung': 'Content title', 'Ngày thực hiện': 'Date completed', 'Thao tác': 'Actions',
    'Đã lưu': 'Saved', 'Đã cập nhật': 'Updated', 'Đã xóa': 'Deleted',
    'Không thể kết nối máy chủ.': 'Could not connect to the server.', 'Đã xảy ra lỗi.': 'An error occurred.',
    'Vui lòng thử lại.': 'Please try again.', 'Không tìm thấy dữ liệu.': 'Data not found.',
    'Quản trị viên': 'Administrator', 'Chưa có tin mới.': 'No new updates.',
    'Hiểu rõ bản thân.': 'Understand yourself.', 'Vững bước tương lai.': 'Step confidently into the future.',
    'Đăng nhập để khám phá năng lực, xem kết quả đánh giá và tiếp tục lộ trình phát triển của bạn.': 'Sign in to explore your strengths, view assessment results, and continue your development path.',
    '✦ Khám phá thế mạnh': '✦ Discover your strengths', 'Định hướng nghề nghiệp': 'Career guidance',
    'CHẠM · KHÔNG GIAN CÁ NHÂN': 'CHAM · YOUR PERSONAL SPACE', 'Chào mừng bạn': 'Welcome',
    'Đăng nhập để vào giao diện sinh viên.': 'Sign in to enter the student area.',
    'Nhập lại mật khẩu': 'Confirm password', 'Chưa có tài khoản? Đăng ký': 'New here? Create an account',
    'Đã có tài khoản? Đăng nhập': 'Already have an account? Sign in',
    'Email hoặc mật khẩu chưa chính xác.': 'The email or password is incorrect.',
    'Email này đã được đăng ký.': 'This email is already registered.',
    'Mật khẩu xác nhận chưa khớp.': 'The password confirmation does not match.',
    'Tạo tài khoản thành công.': 'Account created successfully.', 'Đăng nhập thành công.': 'Signed in successfully.',
    'Bạn đã đăng xuất.': 'You have signed out.', 'Vui lòng nhập họ tên.': 'Please enter your full name.',
    'Email không hợp lệ.': 'Please enter a valid email address.', 'Mật khẩu cần có ít nhất 8 ký tự.': 'Password must be at least 8 characters.',
    'Đang đăng nhập…': 'Signing in…', 'Đang tạo tài khoản…': 'Creating account…',
    'Tiếp theo →': 'Next →', 'Hoàn tất': 'Finish', 'Quay lại Dashboard': 'Back to dashboard',
    'Mỗi câu trả lời mở ra một góc nhìn mới.': 'Each answer opens up a new perspective.',
    'Trả lời theo cảm nhận thật của bạn. Hoàn thành từng chặng để mở khóa chặng tiếp theo.': 'Answer honestly. Complete each stage to unlock the next one.',
    'Khoảng 5–7 phút': 'About 5–7 minutes', '5 chặng · 20 câu hỏi': '5 stages · 20 questions',
    'Có thể lưu và tiếp tục': 'Save and continue later', 'Bắt đầu làm bài': 'Start assessment',
    'THỜI GIAN LÀM BÀI': 'TIME ELAPSED', 'SẴN SÀNG': 'READY', 'HOÀN TẤT': 'COMPLETE',
    'ĐANG TÍNH': 'RUNNING', 'TẠM DỪNG': 'PAUSED', 'LỘ TRÌNH KHÁM PHÁ': 'DISCOVERY ROADMAP',
    'Chọn câu trả lời phù hợp nhất với bạn.': 'Choose the answer that fits you best.',
    'Chọn câu trả lời phù hợp nhất với bản thân.': 'Choose the answer that fits you best.',
    'Phần': 'Section', 'đã trả lời': 'answered', 'câu': 'questions',
    'Mỗi câu trả lời mở ra một góc nhìn mới.': 'Each answer opens up a new perspective.',
    'Điểm mạnh': 'Strengths', 'Cần phát triển': 'Areas to develop',
    'Đã ghi nhận': 'Recorded', 'Câu trả lời': 'Answer', 'Điểm': 'Score',
    'Không có dữ liệu để hiển thị.': 'There is no data to display.',
    'Tạo, cập nhật, tìm kiếm và xóa tài khoản sinh viên.': 'Create, update, search, and delete student accounts.',
    'Quản lý tài khoản có quyền quản trị.': 'Manage administrator accounts.',
    'Quản lý câu hỏi, lựa chọn và nhóm khảo sát.': 'Manage questions, answer choices, and assessment groups.',
    'Quản lý bài kiểm tra và hướng dẫn đánh giá.': 'Manage assessments and assessment guidance.',
    'Quản lý nhóm năng lực và tiêu chí chấm.': 'Manage competency groups and scoring criteria.',
    'Quản lý ngành nghề, mô tả và yêu cầu.': 'Manage careers, descriptions, and requirements.',
    'Quản lý kỹ năng chuyên môn và kỹ năng mềm.': 'Manage technical and soft skills.',
    'Quản lý tài liệu, khóa học và liên kết tham khảo.': 'Manage resources, courses, and reference links.',
    'Cấu hình nhà cung cấp, mô hình và hướng dẫn phân tích.': 'Configure providers, models, and analysis instructions.',
    'Quản lý lộ trình phát triển theo từng giai đoạn.': 'Manage development roadmaps by stage.',
    'Quản lý mục cấu hình hệ thống.': 'Manage system configuration.',
    'Tài khoản': 'Account', 'Trường / ngành': 'School / field', 'Đánh giá': 'Assessment',
    'Tên nội dung': 'Content title', 'Mô tả': 'Description', 'Đang tải…': 'Loading…',
    'Chưa cập nhật': 'Not updated', 'Đã đánh giá': 'Assessed', 'Chưa đánh giá': 'Not assessed',
    'Đang dùng': 'Active', 'Đã ẩn': 'Hidden', 'Chỉnh sửa': 'Edit', 'Xóa': 'Delete',
    'Xóa “': 'Delete “', '”?': '”?', 'Chưa có dữ liệu đánh giá.': 'No assessment data yet.',
    'API key được mã hóa. Để trống key khi sửa nếu muốn giữ key đã lưu.': 'API keys are encrypted. Leave the key blank when editing to keep the saved key.',
    'Họ và tên': 'Full name', 'Thứ tự hiển thị': 'Display order', 'Dữ liệu chi tiết (JSON)': 'Details (JSON)',
    'Câu hỏi cần có': 'A question must include', 'dạng danh sách.': 'as a list.',
    'Dữ liệu chi tiết cần đúng định dạng JSON.': 'Details must be valid JSON.',
    'Không có dữ liệu để xuất.': 'There is no data to export.', 'Đã tải bản sao lưu.': 'Backup downloaded.',
    'Không thể tạo bản sao lưu.': 'Could not create the backup.', 'API key được mã hóa khi lưu': 'API keys are encrypted when stored.',
    'Bạn hãy trả lời đủ câu hỏi trong phần này rồi hãy tiếp tục.': 'Answer every question in this section before continuing.',
    'Bạn hãy trả lời đủ câu trong phần này trước khi tiếp tục.': 'Answer every question in this section before continuing.',
    'Hãy trả lời đủ câu hỏi trong phần này rồi hãy tiếp tục.': 'Answer every question in this section before continuing.',
    'Bạn hãy trả lời đủ câu hỏi trong phần này rồi hãy tiếp tục.': 'Answer every question in this section before continuing.',
    'Vui lòng nhập họ tên và email.': 'Please enter your name and email.',
    'Đăng nhập để lưu kết quả khảo sát.': 'Sign in to save your assessment results.',
    'Đăng nhập để lưu hồ sơ và tiếp tục hành trình.': 'Sign in to save your profile and continue your journey.',
    'Chào mừng bạn trở lại': 'Welcome back', 'Tạo tài khoản sinh viên': 'Create a student account',
    'Tạo tài khoản': 'Create account', 'Chưa có tài khoản? Đăng ký': 'New here? Sign up',
    'Đã có tài khoản? Đăng nhập': 'Already have an account? Sign in', 'Nhập lại mật khẩu': 'Confirm password',
    'Mật khẩu': 'Password', 'Trường': 'School', 'Ngành': 'Major',
    'Chọn cách xem kết quả.': 'Choose how to view your results.',
    'Bài viết luôn hiển thị bên dưới. Có thể bật giọng đọc bằng nút phía trên.': 'The written analysis is always shown below. Start voice playback with the button above.',
    'Bạn có thể nghe lại kết quả sau khi hoàn thành.': 'You can listen to your results again after completing the assessment.',
    'Bạn có kết quả khảo sát đang lưu.': 'You have a saved assessment result.',
    'Thông tin hồ sơ và kết quả chỉ dùng để cá nhân hóa gợi ý cho bạn.': 'Your profile and results are used only to personalize suggestions.',
    'Dữ liệu quản trị chỉ hiển thị với tài khoản có quyền.': 'Administration data is visible only to authorized accounts.',
    'Bạn chưa đăng nhập.': 'You are not signed in.', 'Chưa có kết quả nào.': 'There are no results yet.',
    'Mục tiêu đã được lưu.': 'Goal saved.', 'Đã lưu hồ sơ.': 'Profile saved.',
    'Câu hỏi đánh giá': 'Assessment questions', 'Khảo sát định hướng': 'Career guidance assessment',
    'Bản đồ khám phá bản thân': 'Self-discovery map', 'Kết quả đánh giá': 'Assessment results',
    'Điểm tự đánh giá': 'Self-assessment score', 'Câu trả lời đã ghi nhận': 'Recorded answers',
    'Năng lực & sở thích': 'Strengths & interests', 'Bạn đang trên hành trình khám phá': 'You are on a journey of discovery',
    'Chặng': 'Stage', 'Câu': 'Question', 'câu': 'questions', 'phút': 'minutes',
    'Số câu trả lời': 'Answers', 'Xem kết quả': 'View results', 'Bắt đầu làm bài': 'Start assessment',
    'Lưu và tiếp tục': 'Save and continue', 'Hoàn thành': 'Complete', 'Đang thực hiện': 'In progress',
    'Đã hoàn thành': 'Completed', 'Quay lại': 'Back', 'Tin mới nhất': 'Latest update',
    'Bản đồ học tập': 'Learning roadmap', 'Gợi ý phát triển': 'Development suggestions',
    'Tìm trong ngành nghề…': 'Search careers…', 'Tìm kiếm…': 'Search…', 'Tìm trong sinh viên…': 'Search students…', 'Tìm trong sinh viên...': 'Search students...', 'Tìm trong câu hỏi...': 'Search questions...', 'Tìm trong tài liệu...': 'Search resources...',
    'Tìm trong câu hỏi…': 'Search questions…', 'Tìm trong tài liệu…': 'Search resources…',
    'Trang': 'Page', 'mục': 'items', 'Chọn': 'Select', 'Lưu': 'Save', 'Thêm mới': 'Add new',
    'Tất cả': 'All', 'Đang hoạt động': 'Active', 'Không hoạt động': 'Inactive',
    'Hãy chọn điều giống bạn nhất.': 'Choose what feels most like you.',
    'Không có câu trả lời đúng hay sai.': 'There are no right or wrong answers.',
    'Khám phá thế mạnh của bạn': 'Discover your strengths', 'Phân tích kết quả': 'Analyze results',
    'Tổng quan hệ thống': 'System overview', 'Sinh viên': 'Students',
    'Trang 1/1 · 0 mục': 'Page 1/1 · 0 items', 'Chưa có dữ liệu.': 'No data available.',
    'Phân tích năng lực': 'Skills analysis', 'Hiểu rõ điểm mạnh, điểm cần rèn': 'Understand your strengths and areas to improve',
    'Định hướng nghề nghiệp': 'Career guidance', 'Tìm nhóm nghề để khám phá': 'Find career groups to explore',
    'Lộ trình phát triển': 'Development roadmap', 'Nâng cao bản thân mỗi ngày': 'Improve yourself every day',
    'Xem lại kết quả đã phân tích': 'Review analyzed results', 'Phân tích bằng giọng nói': 'Voice analysis',
    'Nói lên suy nghĩ của bạn, Chạm sẽ lắng nghe và định hướng!': 'Share your thoughts. Cham will listen and guide you.',
    'Trả lời nhanh, nhận kết quả ngay!': 'Answer quickly and get your results.',
    'Bắt đầu phân tích': 'Start assessment', 'Bắt đầu nói': 'Start speaking',
    'Hãy nói rõ ràng, tự nhiên nhé!': 'Speak clearly and naturally.',
    'Bài đánh giá gồm 20 câu hỏi': 'The assessment has 20 questions.',
    'Hoàn thành bài đánh giá rồi nghe phần phân tích tiếng Việt về kết quả và các chặng năng lực.': 'Complete the assessment, then listen to a Vietnamese analysis of your results and skill stages.',
    'Trả lời các câu hỏi về bản thân để xem phần phân tích năng lực và gợi ý phát triển.': 'Answer questions about yourself to see your skills analysis and development suggestions.',
    'Kết quả của bạn': 'Your results', 'Tóm tắt kết quả': 'Results summary',
    'Kết quả khảo sát': 'Assessment results', 'Bạn đã hoàn thành bài đánh giá.': 'You have completed the assessment.',
    'Đã ghi nhận câu trả lời': 'Answers recorded', 'Câu trả lời dạng thang điểm': 'Rating scale answers',
    'Chưa có câu trả lời dạng thang điểm để tính điểm tự đánh giá.': 'There are no rating-scale answers to calculate a self-assessment score.',
    'Mức tự đánh giá cao nhất': 'Highest self-rating', 'Mức tự đánh giá thấp nhất': 'Lowest self-rating',
    'Đây là tự đánh giá của bạn, không phải phép đo khách quan.': 'This is your self-assessment, not an objective measurement.',
    'Bạn có thể lưu và tiếp tục sau.': 'You can save and continue later.',
    'Bạn hãy trả lời đủ các câu hỏi trước khi hoàn tất.': 'Please answer all questions before finishing.',
    'Còn câu hỏi chưa trả lời. Kiểm tra lại trước khi hoàn tất.': 'Some questions are unanswered. Review them before finishing.',
    'Chưa có kết quả khảo sát.': 'No assessment results yet.', 'Chưa có lộ trình học tập.': 'No learning roadmap yet.',
    'Chưa có kỹ năng nào trong kế hoạch.': 'No skills are in your plan yet.',
    'Gợi ý sẽ xuất hiện từ kết quả tự đánh giá của bạn.': 'Suggestions will appear based on your self-assessment results.',
    'Chưa có điểm tự đánh giá. Hãy trả lời các câu hỏi dạng thang điểm.': 'No self-assessment score yet. Answer the rating-scale questions.',
    'Chưa có điểm tự đánh giá. Hãy trả lời câu hỏi dạng thang điểm.': 'No self-assessment score yet. Answer the rating-scale questions.',
    'Luyện tập thêm:': 'Practice more:', 'Thêm +': 'Add +',
    'Gợi ý sẽ xuất hiện khi có kết quả đánh giá.': 'Suggestions will appear after an assessment is completed.',
    'Tài liệu đang được cập nhật.': 'Resources are being updated.', 'Mở tài liệu →': 'Open resource →',
    'Lưu tài liệu ＋': 'Save resource +', 'Đã lưu ✓': 'Saved ✓',
    'Không tìm thấy tài liệu phù hợp.': 'No matching resources found.',
    'Chưa có tài liệu đang hoạt động. Hãy thêm khóa học hoặc tài liệu trong mục Quản trị → Khóa học.': 'No active resources. Add a course or resource under Administration → Courses.',
    'Chưa có gợi ý nghề nghiệp. Hãy hoàn thành bài đánh giá năng lực trước nhé.': 'No career suggestions yet. Complete the skills assessment first.',
    'Thời gian làm bài': 'Time elapsed', 'SẴN SÀNG': 'READY', 'ĐANG TÍNH': 'RUNNING',
    'TẠM DỪNG': 'PAUSED', 'HOÀN TẤT': 'COMPLETE', 'LỘ TRÌNH KHÁM PHÁ': 'DISCOVERY ROADMAP',
    'Chặng tiếp theo đã được mở khóa.': 'The next stage is unlocked.',
    'Bạn hãy hoàn thành phần hiện tại để mở chặng tiếp theo.': 'Complete this section to unlock the next stage.',
    'Email này đã được đăng ký.': 'This email is already registered.',
    'Mật khẩu cần có ít nhất 8 ký tự.': 'Password must be at least 8 characters.',
    'Mật khẩu xác nhận chưa khớp.': 'The password confirmation does not match.',
    'Máy chủ trả về dữ liệu không hợp lệ.': 'The server returned invalid data.', 'Có lỗi xảy ra.': 'Something went wrong.',
    'Bạn không có quyền quản trị.': 'You do not have administrator access.',
    'Đang lưu…': 'Saving…', 'Đang tải…': 'Loading…', 'Đang xử lý…': 'Processing…',
    'Tìm trong ngành nghề...': 'Search careers...', 'Tìm nhóm nghề...': 'Search career groups...',
    'Tìm tài liệu...': 'Search resources...', 'Tìm trong ngành nghề…': 'Search careers…',
    'Hồ sơ đã được cập nhật.': 'Profile updated.', 'Đã lưu tiến độ khảo sát.': 'Assessment progress saved.',
    'Đã lưu mục tiêu học tập.': 'Learning goal saved.', 'Mục tiêu học tập đã được lưu': 'Learning goal saved.',
    'Dữ liệu cá nhân': 'Personal data', 'Kế hoạch kỹ năng của bạn': 'Your skills plan',
    'Kỹ năng nên ưu tiên trong tháng này': 'Skills to prioritize this month',
    'Tùy chỉnh giao diện': 'Appearance settings', 'Giao diện sáng': 'Light theme', 'Giao diện tối': 'Dark theme',
    'Chọn giao diện': 'Choose a theme', 'Chọn ngôn ngữ': 'Choose a language'
  };

  const originals = new WeakMap();
  const normalize = value => value.replace(/\u00a0/g, ' ').trim();
  const normalizedTranslations = new Map(Object.entries(translations).map(([vi,en]) => [normalize(vi),en]));
  const englishToVietnamese = new Map(Object.entries(translations).map(([vi,en]) => [normalize(en),vi]));
  const phraseTranslations = Object.entries(translations)
    .map(([vi,en]) => [normalize(vi),en])
    .filter(([vi]) => vi.length >= 6)
    .sort((a,b) => b[0].length-a[0].length);
  const language = () => localStorage.getItem('chamLanguage') || 'vi';
  const translated = (original, lang) => {
    const value = normalize(original);
    if (lang !== 'en') return original;
    let english = normalizedTranslations.get(value);
    if (!english) {
      let match = value.match(/^Chào mừng trở lại,\s*(.+)$/);
      if (match) english = `Welcome back, ${match[1]}`;
      match ||= value.match(/^Chào bạn,\s*(.+)!$/);
      if (match && english === undefined) english = `Hello, ${match[1]}!`;
      match ||= value.match(/^Xin chào,\s*(.+)!$/);
      if (match && english === undefined) english = `Hello, ${match[1]}!`;
      match ||= value.match(/^(\d+)\/(\d+) câu$/);if(match&&english===undefined)english=`${match[1]}/${match[2]} questions`;
      match ||= value.match(/^Trang (\d+)\/(\d+) · (\d+) mục$/);if(match&&english===undefined)english=`Page ${match[1]}/${match[2]} · ${match[3]} items`;
      match ||= value.match(/^(\d+) câu đã hoàn thành$/);if(match&&english===undefined)english=`${match[1]} questions completed`;
      match ||= value.match(/^Câu (\d+)\. (.+)$/);if(match&&english===undefined)english=`Question ${match[1]}. ${normalizedTranslations.get(normalize(match[2]))||match[2]}`;
    }
    if (!english) {
      english = value;
      for (const [vietnamese, translatedPhrase] of phraseTranslations) {
        if (english.includes(vietnamese)) english = english.split(vietnamese).join(translatedPhrase);
      }
      if (english === value) return original;
    }
    const leading = original.match(/^\s*/)?.[0] || '';
    const trailing = original.match(/\s*$/)?.[0] || '';
    return leading + english + trailing;
  };
  const translateTree = root => {
    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
      acceptNode(node) {
        if (!node.nodeValue.trim() || node.parentElement?.closest('script,style,textarea,[data-no-translate]')) return NodeFilter.FILTER_REJECT;
        return NodeFilter.FILTER_ACCEPT;
      }
    });
    const nodes = [];
    while (walker.nextNode()) nodes.push(walker.currentNode);
    nodes.forEach(node => {
      if (!originals.has(node)) originals.set(node, englishToVietnamese.get(normalize(node.nodeValue)) || node.nodeValue);
      node.nodeValue = translated(originals.get(node), language());
    });
    root.querySelectorAll?.('input[placeholder],textarea[placeholder],img[alt],[aria-label],[title]').forEach(element => {
      for (const attr of ['placeholder','alt','aria-label','title']) {
        if (!element.hasAttribute(attr)) continue;
        const key = `data-i18n-original-${attr}`;
        if (!element.hasAttribute(key)) element.setAttribute(key, element.getAttribute(attr));
        element.setAttribute(attr, translated(element.getAttribute(key), language()));
      }
    });
  };
  const applyTheme = () => document.body.classList.toggle('cham-dark', localStorage.getItem('chamTheme') === 'dark');
  const syncControls = () => {
    const lang = language();
    document.documentElement.lang = lang;
    const greeting=document.querySelector('#todayGreeting');if(greeting)greeting.textContent=new Intl.DateTimeFormat(lang==='en'?'en-US':'vi-VN',{weekday:'long',day:'numeric',month:'long'}).format(new Date());
    if(lang==='en'&&document.querySelector('#history.active'))window.renderHistory?.();
    document.querySelectorAll('#accountLanguage,#adminLanguage,#authLanguage').forEach(select => { if (select.value !== lang) select.value = lang; });
    document.querySelectorAll('#accountTheme,#adminTheme').forEach(select => {
      const theme = localStorage.getItem('chamTheme') || 'light';
      if (select.value !== theme) select.value = theme;
    });
    applyTheme();
    window.setAssessmentLanguage?.(lang);
    window.setPublicContentLanguage?.(lang);
    window.setAdminContentLanguage?.(lang);
    translateTree(document.body);
  };

  document.addEventListener('change', event => {
    if (event.target.matches('#accountLanguage,#adminLanguage,#authLanguage')) {
      localStorage.setItem('chamLanguage', event.target.value);
      syncControls();
    }
    if (event.target.matches('#accountTheme,#adminTheme')) {
      localStorage.setItem('chamTheme', event.target.value);
      applyTheme();
    }
  });
  const observer = new MutationObserver(records => {
    records.forEach(record => record.addedNodes.forEach(node => {
      if (node.nodeType === Node.TEXT_NODE) translateTree(node.parentElement || document.body);
      else if (node.nodeType === Node.ELEMENT_NODE) translateTree(node);
    }));
  });
  observer.observe(document.body, {subtree:true,childList:true,characterData:true});
  const style = document.createElement('style');
  style.textContent = `
    body.cham-dark{filter:none!important;background:linear-gradient(135deg,#111b38,#182441 58%,#241d3c)!important;color:#e6edff!important}
    body.cham-dark .card,body.cham-dark .home-shortcuts,body.cham-dark .nav,body.cham-dark .user,body.cham-dark .account-trigger,body.cham-dark .admin-account-trigger,body.cham-dark .admin-top-nav{background:rgba(34,48,79,.94)!important;color:#e6edff!important;border-color:#40547d!important}
    body.cham-dark .account-pop,body.cham-dark .admin-account-pop,body.cham-dark .account-notice,body.cham-dark .admin-notice,body.cham-dark .modal{background:#202d4b!important;color:#e6edff!important;border-color:#40547d!important}
    body.cham-dark .account-pop button,body.cham-dark .admin-account-pop button,body.cham-dark .account-settings label,body.cham-dark .admin-account-settings label{color:#e6edff!important}
    body.cham-dark .page h1,body.cham-dark .page h2,body.cham-dark .page h3,body.cham-dark .page p,body.cham-dark .page label,body.cham-dark .page small{color:#d9e4ff}
    body.cham-dark input,body.cham-dark textarea,body.cham-dark select{background:#263657!important;color:#edf2ff!important;border-color:#52658d!important}
    body.cham-dark .auth-shell,body.cham-dark .intro,body.cham-dark .form-side{background:#202d4b!important;color:#e6edff!important;border-color:#40547d!important}
    body.cham-dark .intro h1,body.cham-dark .intro p,body.cham-dark .form-wrap h2,body.cham-dark .form-wrap label,body.cham-dark .form-wrap .switch{color:#e6edff!important}
  `;
  document.head.append(style);
  syncControls();
})();
