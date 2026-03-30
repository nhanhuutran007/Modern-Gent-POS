<?php $currentPage = 'users'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-user-plus"></i> Đăng ký người dùng mới</h1>
    <a href="/modern-gent/index.php?route=admin-users" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Quay lại danh sách
    </a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle"></i> <?= $success ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-user-plus"></i> Thông tin người dùng mới</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="/modern-gent/index.php?route=register">
                    <input type="hidden" name="csrf_token" value="<?= generateCSRFToken() ?>">
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        <strong>Lưu ý:</strong> Hệ thống sẽ tự động tạo username từ email và gửi link kích hoạt tài khoản.
                        Mật khẩu mặc định là: <strong>52300265</strong>
                    </div>
                    
                    <div class="mb-3">
                        <label for="fullname" class="form-label">
                            Họ và tên <span class="text-danger">*</span>
                        </label>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="fullname" 
                            name="fullname" 
                            placeholder="Nhập họ và tên đầy đủ"
                            required 
                            autofocus
                        >
                        <div class="form-text">Ví dụ: Nguyễn Văn A</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Email (Gmail) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input 
                                type="email" 
                                class="form-control" 
                                id="email" 
                                name="email" 
                                placeholder="example@gmail.com"
                                pattern="[a-zA-Z0-9._%+-]+@gmail\.com$"
                                required
                            >
                        </div>
                        <div class="form-text">
                            <i class="fas fa-exclamation-triangle text-warning"></i> 
                            Chỉ chấp nhận địa chỉ Gmail (@gmail.com)
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Vai trò</label>
                        <div class="form-check">
                            <input 
                                class="form-check-input" 
                                type="radio" 
                                name="role" 
                                id="role_staff" 
                                value="staff" 
                                checked
                            >
                            <label class="form-check-label" for="role_staff">
                                <span class="badge bg-info">Staff</span> - Nhân viên bán hàng
                            </label>
                        </div>
                        <div class="form-check">
                            <input 
                                class="form-check-input" 
                                type="radio" 
                                name="role" 
                                id="role_admin" 
                                value="admin"
                            >
                            <label class="form-check-label" for="role_admin">
                                <span class="badge bg-danger">Admin</span> - Quản trị viên (toàn quyền)
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-user-plus"></i> Tạo tài khoản
                        </button>
                        <a href="/modern-gent/index.php?route=admin-users" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-question-circle"></i> Quy trình đăng ký</h6>
                <ol class="mb-0">
                    <li>Nhập thông tin người dùng và bấm "Tạo tài khoản"</li>
                    <li>Hệ thống tạo username tự động từ email (phần trước @)</li>
                    <li>Gửi link kích hoạt đến email (có hiệu lực 60 giây)</li>
                    <li>Người dùng click link để kích hoạt tài khoản</li>
                    <li>Đăng nhập với username và mật khẩu mặc định: <code>52300265</code></li>
                    <li>Hệ thống yêu cầu đổi mật khẩu lần đầu đăng nhập</li>
                </ol>
            </div>
        </div>
    </div>
</div>
