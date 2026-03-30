<div class="sidebar bg-white" style="width: 200px; box-shadow: 0 4px 20px rgba(170, 169, 184, 0.1);">
    <div class="sidebar-logo" style="padding: 20px; display: flex; align-items: center; gap: 8px;">
        <div class="logo-icon" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
            <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M29.4507 36.1804C27.045 38.5429 23.7471 40 20.109 40C16.4708 40 13.1729 38.5428 10.7672 36.1803C7.5184 35.2781 4.6076 33.1507 2.7886 30C0.9695 26.8492 0.5825 23.2647 1.4256 20C0.5825 16.7353 0.9695 13.1507 2.7886 10C4.6076 6.8492 7.5185 4.7218 10.7673 3.8196C13.1731 1.4571 16.4709 0 20.109 0C23.7472 0 27.045 1.4571 29.4507 3.8196C32.6996 4.7217 35.6105 6.8492 37.4297 10C39.2488 13.1508 39.6357 16.7354 38.7926 20.0001C39.6357 23.2647 39.2487 26.8493 37.4296 30C35.6105 33.1508 32.6996 35.2782 29.4507 36.1804Z" fill="white"/>
                <path d="M33.4424 13.3333C33.4424 20.6971 27.4729 26.6667 20.1091 26.6667C12.7453 26.6667 6.7757 20.6971 6.7757 13.3333C6.7757 5.9695 12.7453 0 20.1091 0C27.4729 0 33.4424 5.9695 33.4424 13.3333Z" fill="#FF7A00" fill-opacity="0.2"/>
                <path d="M33.4424 26.6667C33.4424 34.0305 27.4729 40 20.1091 40C12.7453 40 6.7757 34.0305 6.7757 26.6667C6.7757 19.3029 12.7453 13.3333 20.1091 13.3333C27.4729 13.3333 33.4424 19.3029 33.4424 26.6667Z" fill="#FF7A00" fill-opacity="0.2"/>
                <path d="M21.0022 5.1197C27.3795 8.8016 29.5645 16.9561 25.8826 23.3333C22.2007 29.7106 14.0461 31.8956 7.6689 28.2137C1.2917 24.5318 -0.8933 16.3772 2.7886 10C6.4705 3.6228 14.625 1.4378 21.0022 5.1197Z" fill="#FF7A00" fill-opacity="0.2"/>
                <path d="M32.5492 11.7863C38.9265 15.4682 41.1115 23.6228 37.4296 30C33.7477 36.3772 25.5931 38.5622 19.2159 34.8803C12.8387 31.1984 10.6537 23.0439 14.3356 16.6667C18.0175 10.2894 26.172 8.1044 32.5492 11.7863Z" fill="#FF7A00" fill-opacity="0.2"/>
                <path d="M7.6689 11.7863C14.0462 8.1044 22.2007 10.2894 25.8826 16.6667C29.5645 23.0439 27.3795 31.1984 21.0023 34.8803C14.625 38.5622 6.4705 36.3772 2.7886 30C-0.8933 23.6228 1.2917 15.4682 7.6689 11.7863Z" fill="#FF7A00" fill-opacity="0.2"/>
                <path d="M19.2159 5.1197C25.5932 1.4378 33.7477 3.6228 37.4296 10C41.1115 16.3772 38.9265 24.5318 32.5493 28.2137C26.172 31.8956 18.0175 29.7106 14.3356 23.3333C10.6537 16.9561 12.8387 8.8016 19.2159 5.1197Z" fill="#FF7A00" fill-opacity="0.2"/>
            </svg>
        </div>
        <span style="font-size: 17px; color: #586A84; font-weight: 400;">Modern-gent</span>
    </div>
    
    <nav style="padding: 10px 16px;">
        <a href="/modern-gent/index.php?route=admin-dashboard" class="menu-item <?= (isset($currentPage) && $currentPage === 'dashboard') ? 'active' : '' ?>" style="display: flex; align-items: center; gap: 10px; padding: 12px 10px; border-radius: 6px; color: #586A84; text-decoration: none; font-size: 14px; margin-bottom: 5px; <?= (isset($currentPage) && $currentPage === 'dashboard') ? 'background: #E5F3FF;' : '' ?>">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                <path d="M3.333 13c-.367 0-.681-.13-.942-.391A1.284 1.284 0 0 1 2 11.667V2.333c0-.367.13-.681.391-.942C2.653 1.13 2.967 1 3.333 1H6c.367 0 .681.13.942.391.261.262.391.575.391.942v9.334c0 .366-.13.68-.391.941-.261.261-.575.392-.942.392H3.333zm8 0c-.367 0-.681-.13-.942-.391a1.284 1.284 0 0 1-.391-.942V4.333c0-.367.13-.681.391-.942.261-.261.575-.391.942-.391h2.667c.367 0 .681.13.942.391.261.261.391.575.391.942v7.334c0 .366-.13.68-.391.941-.261.261-.575.392-.942.392h-2.667zm-8-5.333c-.367 0-.681-.13-.942-.392A1.284 1.284 0 0 1 2 6.333V4.333c0-.367.13-.681.391-.942C2.653 3.13 2.967 3 3.333 3H6c.367 0 .681.13.942.391.261.261.391.575.391.942v2c0 .367-.13.681-.391.942-.261.262-.575.392-.942.392H3.333zm8 0c-.367 0-.681-.13-.942-.392a1.284 1.284 0 0 1-.391-.942V2.333c0-.367.13-.681.391-.942C10.653 1.13 10.967 1 11.333 1h2.667c.367 0 .681.13.942.391.261.261.391.575.391.942v3.334c0 .366-.13.68-.391.941-.261.261-.575.392-.942.392h-2.667z"/>
            </svg>
            Tổng quan
        </a>
        
        <a href="/modern-gent/index.php?route=staff-pos" class="menu-item <?= (isset($currentPage) && $currentPage === 'pos') ? 'active' : '' ?>" style="display: flex; align-items: center; gap: 10px; padding: 12px 10px; border-radius: 6px; color: #586A84; text-decoration: none; font-size: 14px; margin-bottom: 5px; <?= (isset($currentPage) && $currentPage === 'pos') ? 'background: #E5F3FF;' : '' ?>">
            <i class="fas fa-cash-register" style="width: 16px; text-align: center;"></i>
            POS
        </a>
        
        <a href="/modern-gent/index.php?route=admin-users" class="menu-item <?= (isset($currentPage) && $currentPage === 'users') ? 'active' : '' ?>" style="display: flex; align-items: center; gap: 10px; padding: 12px 10px; border-radius: 6px; color: #586A84; text-decoration: none; font-size: 14px; margin-bottom: 5px; <?= (isset($currentPage) && $currentPage === 'users') ? 'background: #E5F3FF;' : '' ?>">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                <path d="M8 8c-.722 0-1.34-.26-1.853-.78A2.52 2.52 0 0 1 5.333 5.333c0-.722.26-1.34.78-1.853A2.52 2.52 0 0 1 8 2.667c.722 0 1.34.26 1.853.78.514.513.78 1.131.78 1.853 0 .722-.26 1.34-.78 1.853A2.52 2.52 0 0 1 8 8zm-5.333 5.333v-1.466c0-.356.08-.694.24-1.014.16-.32.373-.58.64-.78.933-.556 1.893-.98 2.88-1.273.987-.293 1.987-.44 3-.44s2.013.147 3 .44c.987.293 1.947.717 2.88 1.273.267.2.48.46.64.78.16.32.24.658.24 1.014v1.466H2.667z"/>
            </svg>
            Người dùng
        </a>
        
        <a href="/modern-gent/index.php?route=staff-customers" class="menu-item <?= (isset($currentPage) && $currentPage === 'customers') ? 'active' : '' ?>" style="display: flex; align-items: center; gap: 10px; padding: 12px 10px; border-radius: 6px; color: #586A84; text-decoration: none; font-size: 14px; margin-bottom: 5px; <?= (isset($currentPage) && $currentPage === 'customers') ? 'background: #E5F3FF;' : '' ?>">
            <i class="fas fa-user-friends" style="width: 16px; text-align: center;"></i>
            Khách hàng
        </a>
        
        <a href="/modern-gent/index.php?route=admin-categories" class="menu-item <?= (isset($currentPage) && $currentPage === 'categories') ? 'active' : '' ?>" style="display: flex; align-items: center; gap: 10px; padding: 12px 10px; border-radius: 6px; color: #586A84; text-decoration: none; font-size: 14px; margin-bottom: 5px; <?= (isset($currentPage) && $currentPage === 'categories') ? 'background: #E5F3FF;' : '' ?>">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                <path d="M11.1 9.383c-.089 0-.172-.014-.25-.042a.483.483 0 0 1-.217-.15l-2.833-2.833a.483.483 0 0 1-.144-.25.963.963 0 0 1 0-.216c0-.089.014-.172.042-.25a.483.483 0 0 1 .15-.217l2.833-2.833a.483.483 0 0 1 .25-.144.963.963 0 0 1 .216 0c.089 0 .172.014.25.042a.483.483 0 0 1 .217.15l2.833 2.833c.067.067.114.139.142.217a.963.963 0 0 1 0 .216c0 .089-.014.172-.042.25a.483.483 0 0 1-.15.217l-2.833 2.833a.483.483 0 0 1-.25.144.963.963 0 0 1-.214.033zM4.667 8.333c-.278 0-.51-.097-.706-.291a.963.963 0 0 1-.294-.709V3.667c0-.278.098-.51.294-.706.196-.196.428-.294.706-.294h3.666c.278 0 .51.098.706.294.196.196.294.428.294.706v3.666c0 .278-.098.51-.294.709a.963.963 0 0 1-.706.291H4.667zm0 6.667c-.278 0-.51-.097-.706-.291a.963.963 0 0 1-.294-.709v-3.667c0-.277.098-.51.294-.706.196-.196.428-.294.706-.294h3.666c.278 0 .51.098.706.294.196.196.294.429.294.706V14c0 .278-.098.51-.294.709a.963.963 0 0 1-.706.291H4.667zm6.666 0c-.277 0-.51-.097-.706-.291a.963.963 0 0 1-.294-.709v-3.667c0-.277.098-.51.294-.706.196-.196.429-.294.706-.294H15c.278 0 .51.098.706.294.196.196.294.429.294.706V14c0 .278-.098.51-.294.709a.963.963 0 0 1-.706.291h-3.667z"/>
            </svg>
            Danh mục
        </a>
        
        <a href="/modern-gent/index.php?route=admin-products" class="menu-item <?= (isset($currentPage) && $currentPage === 'products') ? 'active' : '' ?>" style="display: flex; align-items: center; gap: 10px; padding: 12px 10px; border-radius: 6px; color: #586A84; text-decoration: none; font-size: 14px; margin-bottom: 5px; <?= (isset($currentPage) && $currentPage === 'products') ? 'background: #E5F3FF;' : '' ?>">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                <path d="M12.667 14.333H3.333c-.367 0-.681-.13-.942-.391a1.284 1.284 0 0 1-.391-.942V8c0-.275.098-.51.294-.706.196-.196.431-.294.706-.294.275 0 .51.098.706.294.196.196.294.431.294.706v5h8V8c0-.275.098-.51.294-.706.196-.196.431-.294.706-.294.275 0 .51.098.706.294.196.196.294.431.294.706v5c0 .367-.13.681-.391.942-.261.261-.575.391-.942.391zM5.667 7c-.275 0-.51-.098-.706-.294A.963.963 0 0 1 4.667 6V3c0-.275.098-.51.294-.706.196-.196.431-.294.706-.294h.666V1.5c0-.142.048-.26.144-.356A.483.483 0 0 1 6.833 1c.142 0 .26.048.356.144a.483.483 0 0 1 .144.356V2h1.334V1.5c0-.142.048-.26.144-.356A.483.483 0 0 1 9.167 1c.142 0 .26.048.356.144a.483.483 0 0 1 .144.356V2h.666c.275 0 .51.098.706.294.196.196.294.431.294.706v3c0 .275-.098.51-.294.706A.963.963 0 0 1 10.333 7H5.667zM8 5.333c.367 0 .681-.13.942-.391.261-.261.391-.575.391-.942 0-.367-.13-.681-.391-.942A1.284 1.284 0 0 0 8 2.667c-.367 0-.681.13-.942.391-.261.261-.391.575-.391.942 0 .367.13.681.391.942.261.261.575.391.942.391z"/>
            </svg>
            Sản phẩm
        </a>
        
        <a href="/modern-gent/index.php?route=admin-inventory" class="menu-item <?= (isset($currentPage) && $currentPage === 'inventory') ? 'active' : '' ?>" style="display: flex; align-items: center; gap: 10px; padding: 12px 10px; border-radius: 6px; color: #586A84; text-decoration: none; font-size: 14px; margin-bottom: 5px; <?= (isset($currentPage) && $currentPage === 'inventory') ? 'background: #E5F3FF;' : '' ?>">
            <i class="fas fa-boxes" style="width: 16px; text-align: center;"></i>
            Nhập kho
        </a>
        
        <a href="/modern-gent/index.php?route=admin-reports" class="menu-item <?= (isset($currentPage) && $currentPage === 'reports') ? 'active' : '' ?>" style="display: flex; align-items: center; gap: 10px; padding: 12px 10px; border-radius: 6px; color: #586A84; text-decoration: none; font-size: 14px; margin-bottom: 5px; <?= (isset($currentPage) && $currentPage === 'reports') ? 'background: #E5F3FF;' : '' ?>">
            <i class="fas fa-chart-line" style="width: 16px; text-align: center;"></i>
            Báo cáo
        </a>

        <a href="/modern-gent/index.php?route=admin-activity-log" class="menu-item <?= (isset($currentPage) && $currentPage === 'activity-log') ? 'active' : '' ?>" style="display: flex; align-items: center; gap: 10px; padding: 12px 10px; border-radius: 6px; color: #586A84; text-decoration: none; font-size: 14px; margin-bottom: 5px; <?= (isset($currentPage) && $currentPage === 'activity-log') ? 'background: #E5F3FF;' : '' ?>">
            <i class="fas fa-history" style="width: 16px; text-align: center;"></i>
            Nhật ký
        </a>
   </nav>
</div>

<style>
.menu-item:hover {
    background: #EEF0F4 !important;
}

.menu-item.active {
    background: #E5F3FF !important;
    color: #3B4758 !important;
}
</style>
