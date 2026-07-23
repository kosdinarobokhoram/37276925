<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>داشبورد کاربری | مستر وام</title>

    <link rel="stylesheet" href="{{ asset('cdn/Vazirmatn-font-face.css') }}">
    <link rel="stylesheet" href="{{ asset('cdn/toastify.min.css') }}">
    <script src="{{ asset('cdn/toastify.min.js') }}"></script>
    @vite(['resources/css/app.css', 'resources/css/landing.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Vazirmatn', sans-serif; }
        [x-cloak] { display: none !important; }
        .stagger > * { animation: fadeUp .55s cubic-bezier(.22,1,.36,1) both; }
        .stagger > *:nth-child(1){animation-delay:.02s} .stagger > *:nth-child(2){animation-delay:.06s}
        .stagger > *:nth-child(3){animation-delay:.10s} .stagger > *:nth-child(4){animation-delay:.14s}
        .stagger > *:nth-child(5){animation-delay:.18s} .stagger > *:nth-child(6){animation-delay:.22s}
        .card-hover { transition: transform .3s cubic-bezier(.22,1,.36,1), box-shadow .3s ease; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 16px 32px -16px rgba(15,156,140,.25); }
        .skeleton { background: linear-gradient(90deg,#eef4f3 25%,#f7fbfa 37%,#eef4f3 63%); background-size:400px 100%; animation: shimmer 1.4s infinite linear; }
        .sidebar-scroll::-webkit-scrollbar { width: 5px; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: #d7ece8; border-radius: 8px; }
        ::-webkit-scrollbar { width: 7px; }
        ::-webkit-scrollbar-thumb { background: #cdeee8; border-radius: 8px; }
    </style>
</head>

<body class="bg-gray-50/60 text-ink-900 antialiased" x-data="dashboardApp()" x-init="init()">

<div class="flex h-screen overflow-hidden">
    @include('components.ads.dashboard.sidebar')

    <div class="flex-1 flex flex-col min-w-0">
        @include('components.ads.dashboard.topbar')

        <main class="flex-1 overflow-y-auto p-5 sm:p-7">
            @include('components.ads.dashboard.overview')
            @include('components.ads.dashboard.placeholder')
        </main>
    </div>
</div>

<script>
function dashboardApp() {
  return {
    sidebarOpen: false,
    loadingUser: true,
    loadingStats: true,
    loadingActivity: true,
    notificationsCount: 3,
    currentUserId: 0,
    isSuperAdmin: false,
    currentUserRoles: [],
    chatRooms: [],
    archivedRooms: [],
    selectedChatRoom: null,
    messages: [],
    messageDraft: '',
    attachmentFile: null,
    loadingChatRooms: false,
    loadingMessages: false,
    brokerRegistrationEnabled: true,
    togglingBrokerRegistration: false,

    sidebarMenuConfig: {},
    sidebarMenuConfigText: '{}',
    sidebarMenuEditing: {},

    activeGroupId: 'dashboard',
    activeItem: 'نمای کلی',

    openGroups: {
      dashboard: true,
      users: false,
      account: false,
      kyc: false,
      ads: false,
      search: false,
      negotiations: false,
      orders: false,
      wallet: false,
      escrow: false,
      contracts: false,
      messages: false,
      ratings: false,
      disputes: false,
      documents: false,
      notifications: false,
      support: false,
    },
    activeSidebarRoleKey: null,

    user: { name: '', email: '', avatarInitial: '', verified: false, vip: false, score: 0, walletBalance: 0 },
    stats: [],
    activity: [],

    navGroups: [],
    availableRoles: [],
    availablePermissions: [],
    selectedRoles: [],
    selectedPermissions: [],
    sidebarPreviewRole: '',
    selectedUserProfileId: null,
    userProfileOpen: false,
    userProfileLoading: false,
    userProfileTab: 'details',
    userProfileDetails: null,
    userProfileActivity: [],
    userProfileWallet: null,
    users: [],
    usersLoading: false,
    userPage: 1,
    userLastPage: 1,
    usersPerPage: 15,
    usersTotal: 0,
    userSearch: '',
    userSearchTimer: null,
    userFormOpen: false,
    userFormMode: 'create',
    userFormTab: 'general',
    userForm: {
      id: null,
      name: '',
      email: '',
      mobile: '',
      password: '',
      password_confirmation: '',
      status: 'active',
      is_verified: false,
      is_suspended: false,
      moderation_note: '',
    },
    roleMenus: {
      'super-admin': [
        { id: 'dashboard', icon: '🏠', label: 'داشبورد', items: ['نمای کلی', 'آمار و گزارش', 'فعالیت‌های اخیر'] },
        { id: 'users', icon: '👥', label: 'کاربران', items: ['کاربران'] },
        { id: 'ads', icon: '📢', label: 'آگهی‌ها', items: ['همه آگهی‌ها', 'تأیید آگهی‌ها', 'آگهی‌های معلق'] },
        { id: 'orders', icon: '📦', label: 'سفارش‌ها', items: ['همه سفارش‌ها', 'در حال انجام', 'تکمیل‌شده'] },
        { id: 'wallet', icon: '💰', label: 'کیف پول', items: ['تراکنش‌ها', 'درخواست‌های برداشت', 'اعتبار'] },
        { id: 'messages', icon: '💬', label: 'پیام‌ها', items: ['گفتگوها', 'آرشیو پیام‌ها'] },
        { id: 'support', icon: '❓', label: 'پشتیبانی', items: ['تیکت‌ها', 'سوالات متداول'] },
      ],
      admin: [
        { id: 'dashboard', icon: '🏠', label: 'داشبورد', items: ['نمای کلی', 'آمار و گزارش', 'فعالیت‌های اخیر'] },
        { id: 'ads', icon: '📢', label: 'آگهی‌ها', items: ['همه آگهی‌ها', 'تأیید آگهی‌ها', 'آگهی‌های معلق'] },
        { id: 'orders', icon: '📦', label: 'سفارش‌ها', items: ['همه سفارش‌ها', 'در حال انجام', 'تکمیل‌شده'] },
        { id: 'wallet', icon: '💰', label: 'کیف پول', items: ['تراکنش‌ها', 'درخواست‌های برداشت', 'اعتبار'] },
        { id: 'messages', icon: '💬', label: 'پیام‌ها', items: ['گفتگوها', 'آرشیو پیام‌ها'] },
        { id: 'support', icon: '❓', label: 'پشتیبانی', items: ['تیکت‌ها', 'سوالات متداول'] },
      ],
      operator: [
        { id: 'dashboard', icon: '🏠', label: 'داشبورد', items: ['نمای کلی', 'فعالیت‌های اخیر'] },
        { id: 'ads', icon: '📢', label: 'آگهی‌ها', items: ['همه آگهی‌ها', 'تأیید آگهی‌ها'] },
        { id: 'messages', icon: '💬', label: 'پیام‌ها', items: ['گفتگوها', 'آرشیو پیام‌ها'] },
        { id: 'support', icon: '❓', label: 'پشتیبانی', items: ['تیکت‌ها'] },
      ],
      finance: [
        { id: 'dashboard', icon: '🏠', label: 'داشبورد', items: ['نمای کلی', 'آمار و گزارش'] },
        { id: 'orders', icon: '📦', label: 'سفارش‌ها', items: ['همه سفارش‌ها', 'در حال انجام'] },
        { id: 'wallet', icon: '💰', label: 'کیف پول', items: ['تراکنش‌ها', 'درخواست‌های برداشت'] },
        { id: 'contracts', icon: '📄', label: 'قراردادها', items: ['قراردادهای فعال', 'قراردادهای تکمیل‌شده'] },
        { id: 'support', icon: '❓', label: 'پشتیبانی', items: ['تیکت‌ها'] },
      ],
      user: [
        { id: 'dashboard', icon: '🏠', label: 'داشبورد', items: ['نمای کلی', 'فعالیت‌های اخیر', 'آمار حساب'] },
        { id: 'account', icon: '👤', label: 'حساب کاربری', items: ['پروفایل', 'اطلاعات شخصی', 'حساب‌های بانکی', 'تنظیمات حساب', 'امنیت حساب'] },
        { id: 'kyc', icon: '🪪', label: 'احراز هویت', items: ['وضعیت احراز هویت', 'ارسال مدارک', 'امضا و اقرارنامه', 'تاریخچه بررسی'] },
        { id: 'ads', icon: '📢', label: 'آگهی‌ها', items: ['همه آگهی‌های من', 'ثبت آگهی جدید', 'پیش‌نویس‌ها', 'آگهی‌های فعال', 'آگهی‌های آرشیو شده'] },
        { id: 'search', icon: '🔍', label: 'جستجوی آگهی', items: ['همه آگهی‌ها', 'علاقه‌مندی‌ها', 'مقایسه آگهی‌ها'] },
        { id: 'negotiations', icon: '🤝', label: 'مذاکرات', items: ['مذاکرات دریافتی', 'مذاکرات ارسالی', 'پیشنهادهای قیمت'] },
        { id: 'orders', icon: '📦', label: 'سفارش‌ها', items: ['سفارش‌های خرید', 'سفارش‌های فروش', 'سفارش‌های در حال انجام', 'سفارش‌های تکمیل‌شده', 'سفارش‌های لغوشده'] },
        { id: 'wallet', icon: '💰', label: 'کیف پول', items: ['موجودی', 'تراکنش‌ها', 'واریز', 'برداشت', 'گزارش مالی'] },
        { id: 'escrow', icon: '🔒', label: 'معاملات امانی', items: ['معاملات فعال', 'تاریخچه معاملات', 'وضعیت آزادسازی وجه'] },
        { id: 'contracts', icon: '📄', label: 'قراردادها', items: ['قراردادهای فعال', 'قراردادهای تکمیل‌شده', 'دانلود قراردادها'] },
        { id: 'messages', icon: '💬', label: 'پیام‌ها', items: ['گفتگوها', 'فایل‌های ارسالی', 'آرشیو پیام‌ها'] },
        { id: 'ratings', icon: '⭐', label: 'امتیازات', items: ['امتیاز من', 'نظرات کاربران', 'تاریخچه امتیازها'] },
        { id: 'disputes', icon: '⚖', label: 'شکایات و داوری', items: ['ثبت شکایت', 'شکایت‌های من', 'پرونده‌های داوری'] },
        { id: 'documents', icon: '📁', label: 'اسناد', items: ['مدارک من', 'فایل‌های بارگذاری‌شده', 'قراردادها'] },
        { id: 'notifications', icon: '🔔', label: 'اعلان‌ها', items: ['اعلان‌های سیستم', 'پیامک‌ها', 'اطلاعیه‌ها'] },
        { id: 'support', icon: '❓', label: 'پشتیبانی', items: ['ثبت تیکت', 'تیکت‌های من', 'سوالات متداول'] },
      ],
    },

    init() {
      this._applyLocalTokenFromStorage();
      this.navGroups = this.getVisibleNavGroups();
      this.loadSidebarMenuConfig();
      this.fetchRoleOptions();
      this.fetchPermissionOptions();
      this.setupCrudNotifications();
      this.fetchCurrentUser();
      this.fetchDashboardStats();
      this.fetchRecentActivity();
      this.fetchBrokerRegistrationStatus();
    },

    _applyLocalTokenFromStorage() {
      const token = localStorage.getItem('auth_token');
      if (token) {
        axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
      } else {
        delete axios.defaults.headers.common['Authorization'];
      }
    },

    get activeGroupLabel() {
      const g = this.navGroups.find((g) => g.id === this.activeGroupId);
      return g ? g.label : '';
    },
    get activeGroupIcon() {
      const g = this.navGroups.find((g) => g.id === this.activeGroupId);
      return g ? g.icon : '📄';
    },

    toggleGroup(id) {
      Object.keys(this.openGroups).forEach((key) => {
        this.openGroups[key] = key === id ? !this.openGroups[key] : false;
      });
    },

    toggleSidebarRoleKey(roleKey) {
      this.activeSidebarRoleKey = this.activeSidebarRoleKey === roleKey ? null : roleKey;
    },

    isGroupActive(id) {
      return this.activeGroupId === id;
    },

    selectItem(groupId, item) {
      this.activeGroupId = groupId;
      this.activeItem = item;
      Object.keys(this.openGroups).forEach((key) => {
        this.openGroups[key] = key === groupId;
      });
      this.sidebarOpen = false;

      if (groupId === 'messages') {
        if (item === 'گفتگوها') {
          this.fetchChatRooms();
        } else if (item === 'آرشیو پیام‌ها') {
          this.fetchArchivedRooms();
        }
      }
      if (groupId === 'users') {
        this.userPage = 1;
        this.fetchUsers();
      }
    },

    async fetchChatRooms() {
      this.loadingChatRooms = true;
      try {
        const { data } = await axios.get('/api/v1/chat/rooms');
        this.chatRooms = data.data ?? data;
      } catch (err) {
        console.error('خطا در بارگذاری گفتگوها:', err);
        this.chatRooms = [];
      } finally {
        this.loadingChatRooms = false;
      }
    },

    async fetchUsers() {
      this.usersLoading = true;
      try {
        const searchValue = typeof this.userSearch === 'string' ? this.userSearch.trim() : '';
        const { data } = await axios.get('/api/v1/users', {
          params: {
            page: this.userPage,
            per_page: this.usersPerPage,
            search: searchValue || undefined,
          },
        });
        const payload = data?.data ?? [];
        this.users = Array.isArray(payload) ? payload : [];
        this.userPage = data?.meta?.current_page ?? data?.current_page ?? this.userPage;
        this.userLastPage = data?.meta?.last_page ?? data?.lastPage ?? this.userLastPage;
        this.usersPerPage = data?.meta?.per_page ?? data?.per_page ?? this.usersPerPage;
        this.usersTotal = data?.meta?.total ?? data?.total ?? this.users.length;
      } catch (err) {
        console.error('خطا در بارگذاری کاربران:', err);
        this.users = [];
        this.usersTotal = 0;
      } finally {
        this.usersLoading = false;
      }
    },

    debounceFetchUsers() {
      if (this.userSearchTimer) {
        clearTimeout(this.userSearchTimer);
      }
      this.userSearchTimer = setTimeout(() => {
        this.userPage = 1;
        this.fetchUsers();
      }, 450);
    },

    openCreateUser() {
      this.userFormMode = 'create';
      this.userFormOpen = true;
      this.userFormTab = 'general';
      this.selectedRoles = [];
      this.selectedPermissions = [];
      this.sidebarPreviewRole = '';
      this.userForm = {
        id: null,
        name: '',
        email: '',
        mobile: '',
        password: '',
        password_confirmation: '',
        status: 'active',
        is_verified: false,
        is_suspended: false,
        moderation_note: '',
      };
    },

    openEditUser(user) {
      this.userFormMode = 'edit';
      this.userFormOpen = true;
      this.userFormTab = 'general';
      this.selectedRoles = Array.isArray(user.roles) ? user.roles.slice() : [];
      this.selectedPermissions = Array.isArray(user.permissions) ? user.permissions.slice() : [];
      this.sidebarPreviewRole = Array.isArray(user.roles) && user.roles.length ? user.roles[0] : '';
      this.userForm = {
        id: user.id,
        name: user.name || '',
        email: user.email || '',
        mobile: user.mobile || '',
        password: '',
        password_confirmation: '',
        status: user.status || 'active',
        is_verified: !!user.is_verified,
        is_suspended: !!user.is_suspended,
        moderation_note: user.moderation_note || '',
      };
    },

    openUserProfile(user) {
      this.selectedUserProfileId = user.id;
      this.userProfileOpen = true;
      this.userProfileTab = 'details';
      this.userProfileDetails = null;
      this.userProfileActivity = [];
      this.userProfileWallet = null;
      this.fetchUserProfile(user.id);
    },

    async fetchUserProfile(userId) {
      this.userProfileLoading = true;
      try {
        const { data } = await axios.get(`/api/v1/users/${userId}`);
        const payload = data?.data ?? {};
        this.userProfileDetails = payload;
        this.userProfileActivity = payload.activity_logs ?? [];
        this.userProfileWallet = payload.wallet ?? null;
      } catch (err) {
        console.error('خطا در بارگذاری پروفایل کاربر:', err);
        this.userProfileDetails = null;
        this.userProfileActivity = [];
        this.userProfileWallet = null;
      } finally {
        this.userProfileLoading = false;
      }
    },

    closeUserProfile() {
      this.userProfileOpen = false;
      this.userProfileDetails = null;
      this.userProfileActivity = [];
      this.userProfileWallet = null;
      this.selectedUserProfileId = null;
    },

    async toggleUserSuspension(user) {
      if (!user?.id) {
        return;
      }
      const action = user.is_suspended ? 'unsuspend' : 'suspend';
      try {
        await axios.post(`/api/v1/users/${user.id}/moderate`, { action });
        this.fetchUsers();
      } catch (err) {
        console.error('خطا در تغییر وضعیت تعلیق:', err);
      }
    },

    async saveUser() {
      try {
        const payload = {
          name: this.userForm.name,
          email: this.userForm.email || null,
          mobile: this.userForm.mobile || null,
          status: this.userForm.status,
          is_verified: this.userForm.is_verified,
          is_suspended: this.userForm.is_suspended,
          moderation_note: this.userForm.moderation_note,
          roles: Array.isArray(this.selectedRoles) ? this.selectedRoles : [],
          permissions: Array.isArray(this.selectedPermissions) ? this.selectedPermissions : [],
        };

        if (this.userForm.password) {
          payload.password = this.userForm.password;
          payload.password_confirmation = this.userForm.password_confirmation;
        }

        if (this.userFormMode === 'edit' && this.userForm.id) {
          await axios.put(`/api/v1/users/${this.userForm.id}`, payload);
        } else {
          await axios.post('/api/v1/users', payload);
        }

        this.userFormOpen = false;
        this.fetchUsers();
      } catch (err) {
        console.error('خطا در ذخیره کاربر:', err);
      }
    },

    async deleteUser(user) {
      if (!user || !user.id) {
        return;
      }

      if (!confirm(`آیا از حذف کاربر "${user.name}" مطمئن هستید؟`)) {
        return;
      }

      try {
        await axios.delete(`/api/v1/users/${user.id}`);
        if (this.users.length === 1 && this.userPage > 1) {
          this.userPage -= 1;
        }
        this.fetchUsers();
      } catch (err) {
        console.error('خطا در حذف کاربر:', err);
      }
    },

    closeUserForm() {
      this.userFormOpen = false;
    },

    setUserPage(page) {
      if (page < 1 || page > this.userLastPage || page === this.userPage) {
        return;
      }
      this.userPage = page;
      this.fetchUsers();
    },

    async fetchRoleOptions() {
      try {
        const { data } = await axios.get('/api/v1/user-management/roles');
        this.availableRoles = Array.isArray(data?.data) ? data.data : [];
      } catch (err) {
        console.error('خطا در بارگذاری نقش‌ها:', err);
        this.availableRoles = [];
      }
    },

    async fetchPermissionOptions() {
      try {
        const { data } = await axios.get('/api/v1/user-management/permissions');
        this.availablePermissions = Array.isArray(data?.data) ? data.data : [];
      } catch (err) {
        console.error('خطا در بارگذاری دسترسی‌ها:', err);
        this.availablePermissions = [];
      }
    },

    getSidebarRoleKey() {
      if (!this.sidebarPreviewRole) {
        return null;
      }
      return this.normalizeRoleName(this.sidebarPreviewRole);
    },

    getRoleMenuEditing() {
      const roleKey = this.getSidebarRoleKey();
      if (!roleKey) {
        return [];
      }
      return Array.isArray(this.sidebarMenuEditing?.[roleKey]) ? this.sidebarMenuEditing[roleKey] : [];
    },

    toggleSidebarGroupForSelectedRole(groupId) {
      const roleKey = this.getSidebarRoleKey();
      if (!roleKey) return;
      const group = (this.sidebarMenuEditing[roleKey] || []).find((g) => g.id === groupId);
      if (group) {
        group.visible = !group.visible;
      }
    },

    toggleSidebarItemForSelectedRole(groupId, itemName) {
      const roleKey = this.getSidebarRoleKey();
      if (!roleKey) return;
      const group = (this.sidebarMenuEditing[roleKey] || []).find((g) => g.id === groupId);
      if (!group) return;
      const item = Array.isArray(group.items) ? group.items.find((i) => i.name === itemName) : null;
      if (item) {
        item.visible = !item.visible;
      }
    },

    async saveSidebarMenuConfigForSelectedRole() {
      const roleKey = this.getSidebarRoleKey();
      if (!roleKey) {
        this.showToast('برای ذخیره منو، یک نقش انتخاب کنید.', 'error');
        return;
      }

      try {
        const updatedConfig = { ...this.sidebarMenuConfig };
        updatedConfig[roleKey] = (this.sidebarMenuEditing[roleKey] || []).filter((g) => g.visible).map((g) => ({
          id: g.id,
          icon: g.icon,
          label: g.label,
          items: (g.items || []).filter((item) => item.visible).map((item) => item.name),
        }));

        const { data } = await axios.post('/api/v1/user-management/sidebar-menus', { config: updatedConfig }, { headers: { 'X-No-Crud-Toast': true } });
        this.sidebarMenuConfig = data?.data ?? updatedConfig;
        this.sidebarMenuConfigText = JSON.stringify(this.sidebarMenuConfig, null, 2);
        this.initSidebarMenuEditing();
        this.showToast('تنظیمات منوی سایدبار ذخیره شد.', 'success');
      } catch (err) {
        console.error('خطا در ذخیره تنظیمات منوی سایدبار:', err);
        this.showToast('خطا در ذخیره تنظیمات منوی سایدبار.', 'error');
      }
    },

    async fetchArchivedRooms() {
      this.loadingChatRooms = true;
      try {
        const { data } = await axios.get('/api/v1/chat/rooms/archived');
        this.archivedRooms = data.data ?? data;
      } catch (err) {
        console.error('خطا در بارگذاری آرشیو گفتگوها:', err);
        this.archivedRooms = [];
      } finally {
        this.loadingChatRooms = false;
      }
    },

    async selectChatRoom(room) {
      this.selectedChatRoom = room;
      this.messageDraft = '';
      await this.fetchMessages(room.id);
    },

    async fetchMessages(roomId) {
      if (!roomId) {
        this.messages = [];
        return;
      }
      this.loadingMessages = true;
      try {
        const { data } = await axios.get(`/api/v1/chat/rooms/${roomId}/messages`);
        this.messages = data.data ?? data;
      } catch (err) {
        console.error('خطا در دریافت پیام‌ها:', err);
        this.messages = [];
      } finally {
        this.loadingMessages = false;
      }
    },

    async sendChatMessage() {
      if (!this.selectedChatRoom || (!this.messageDraft.trim() && !this.attachmentFile)) {
        return;
      }

      const formData = new FormData();
      formData.append('message', this.messageDraft.trim() || '');
      formData.append('message_type', this.attachmentFile ? 'file' : 'text');

      if (this.attachmentFile) {
        formData.append('attachment', this.attachmentFile);
      }

      try {
        await axios.post(`/api/v1/chat/rooms/${this.selectedChatRoom.id}/messages`, formData, {
          headers: { 'Content-Type': 'multipart/form-data' },
        });
        this.messageDraft = '';
        this.attachmentFile = null;
        await this.fetchMessages(this.selectedChatRoom.id);
        await this.fetchChatRooms();
      } catch (err) {
        console.error('خطا در ارسال پیام:', err);
      }
    },

    async archiveSelectedRoom() {
      if (!this.selectedChatRoom) {
        return;
      }
      try {
        await axios.post(`/api/v1/chat/rooms/${this.selectedChatRoom.id}/archive`);
        this.selectedChatRoom = null;
        this.messages = [];
        await this.fetchChatRooms();
        await this.fetchArchivedRooms();
      } catch (err) {
        console.error('خطا در بایگانی گفتگو:', err);
      }
    },

    async markSelectedRoomRead() {
      if (!this.selectedChatRoom) {
        return;
      }
      try {
        await axios.post(`/api/v1/chat/rooms/${this.selectedChatRoom.id}/mark-read`);
      } catch (err) {
        console.error('خطا در علامت‌گذاری به‌عنوان خوانده‌شده:', err);
      }
    },

    handleAttachmentChange(event) {
      this.attachmentFile = event.target.files?.[0] ?? null;
    },

    chatRoomTitle(room) {
      return room?.name || `گفتگو #${room?.id}`;
    },

    formatRoomDate(value) {
      if (!value) {
        return '';
      }
      return new Date(value).toLocaleString('fa-IR');
    },

    formatToman(n) { return Number(n || 0).toLocaleString('en-US') + ' تومان'; },

    normalizeRoleName(role) {
      return String(role || '').trim().toLowerCase().replace(/[_\s]+/g, '-');
    },

    getCurrentUserRoleKey() {
      const roles = Array.isArray(this.currentUserRoles) ? this.currentUserRoles : [];
      const normalized = roles.map((role) => this.normalizeRoleName(role));
      if (this.isSuperAdmin || normalized.includes('super-admin') || normalized.includes('super-admin')) {
        return 'super-admin';
      }
      if (normalized.includes('admin')) {
        return 'admin';
      }
      if (normalized.includes('operator')) {
        return 'operator';
      }
      if (normalized.includes('finance') || normalized.includes('financial') || normalized.includes('accountant')) {
        return 'finance';
      }
      return 'user';
    },

    getVisibleNavGroups() {
      const roleKey = this.getCurrentUserRoleKey();
      const configured = this.sidebarMenuConfig?.[roleKey];
      const baseGroups = this.roleMenus[roleKey] || this.roleMenus.user;
      const showUsers = roleKey === 'super-admin';

      if (Array.isArray(configured) && configured.length) {
        return configured
          .map((group) => {
            const baseGroup = baseGroups.find((g) => g.id === group.id) || {};
            const items = group.id === 'users' && showUsers
              ? ['کاربران']
              : (Array.isArray(group.items) && group.items.length ? group.items : (baseGroup.items ?? []));
            return {
              id: group.id ?? baseGroup.id,
              icon: group.icon ?? baseGroup.icon ?? '',
              label: group.label ?? baseGroup.label ?? group.id ?? '',
              items,
            };
          })
          .filter((group) => showUsers || group.id !== 'users');
      }

      return showUsers
        ? baseGroups.map((group) => {
            if (group.id === 'users') {
              return { ...group, items: ['کاربران'] };
            }
            return group;
          })
        : baseGroups.filter((group) => group.id !== 'users');
    },

    applyRoleBasedMenu() {
      this.navGroups = this.getVisibleNavGroups();
      if (!this.navGroups.some((group) => group.id === this.activeGroupId)) {
        this.activeGroupId = 'dashboard';
        this.activeItem = 'نمای کلی';
      }
    },


    async loadSidebarMenuConfig() {
      try {
        const { data } = await axios.get('/api/v1/user-management/sidebar-menus');
        this.sidebarMenuConfig = data?.data ?? {};

        // If no saved config exists, show a sensible default for the current role
        if (!this.sidebarMenuConfig || Object.keys(this.sidebarMenuConfig).length === 0) {
          const roleKey = this.getCurrentUserRoleKey();
          this.sidebarMenuConfigText = JSON.stringify({ [roleKey]: this.getVisibleNavGroups() }, null, 2);
        } else {
          this.sidebarMenuConfigText = JSON.stringify(this.sidebarMenuConfig, null, 2);
        }

        this.applyRoleBasedMenu();
        this.initSidebarMenuEditing();
      } catch (err) {
        this.sidebarMenuConfig = {};
        const roleKey = this.getCurrentUserRoleKey();
        this.sidebarMenuConfigText = JSON.stringify({ [roleKey]: this.getVisibleNavGroups() }, null, 2);
        this.initSidebarMenuEditing();
      }
    },

    initSidebarMenuEditing() {
      this.sidebarMenuEditing = {};
      const allRoleKeys = Object.keys(this.roleMenus || {});
      allRoleKeys.forEach((roleKey) => {
        const base = Array.isArray(this.roleMenus[roleKey]) ? this.roleMenus[roleKey] : [];
        const saved = Array.isArray(this.sidebarMenuConfig?.[roleKey]) ? this.sidebarMenuConfig[roleKey] : [];

        // map base groups
          const mapped = base.map((g) => {
          const savedGroup = saved.find((sg) => sg.id === g.id) || null;
          const groupVisible = saved.length ? !!savedGroup : true;
          const savedItems = savedGroup?.items || [];
          return {
            id: g.id,
            icon: g.icon,
            label: g.label,
            visible: groupVisible,
            expanded: false,
            items: (Array.isArray(g.items) ? g.items : []).map((it) => ({ name: it, visible: savedGroup ? savedItems.includes(it) : true })),
          };
        });

        // include any saved-only groups
        saved.forEach((sg) => {
          if (!mapped.find((m) => m.id === sg.id)) {
            mapped.push({ id: sg.id, icon: sg.icon || '📁', label: sg.label || sg.id, visible: true, expanded: false, items: (Array.isArray(sg.items) ? sg.items : []).map((it) => ({ name: it, visible: true })) });
          }
        });

        this.sidebarMenuEditing[roleKey] = mapped;
      });
    },

    setupCrudNotifications() {
      axios.interceptors.response.use(
        (response) => {
          const method = String(response.config.method || '').toLowerCase();
          const skipToast = response.config.headers?.['X-No-Crud-Toast'];
          if (!skipToast && ['post', 'put', 'patch', 'delete'].includes(method)) {
            const message = response.data?.message || this.getAutoCrudMessage(method, response.config.url);
            if (message) {
              this.showToast(message, 'success');
            }
          }
          return response;
        },
        (error) => {
          const response = error.response;
          if (response) {
            const method = String(response.config?.method || '').toLowerCase();
            const skipToast = response.config?.headers?.['X-No-Crud-Toast'];
            if (!skipToast && ['post', 'put', 'patch', 'delete'].includes(method)) {
              let message = 'در انجام عملیات خطا رخ داد. لطفاً دوباره تلاش کنید.';
              if (response.data?.message) {
                message = response.data.message;
              } else if (response.status === 422) {
                message = 'اطلاعات وارد شده معتبر نیست.';
              } else if (response.status === 403) {
                message = 'شما اجازه انجام این عملیات را ندارید.';
              }
              this.showToast(message, 'error');
            }
          }
          return Promise.reject(error);
        }
      );
    },

    getAutoCrudMessage(method, url) {
      const action = {
        post: 'با موفقیت ثبت شد.',
        put: 'با موفقیت به‌روزرسانی شد.',
        patch: 'با موفقیت به‌روزرسانی شد.',
        delete: 'با موفقیت حذف شد.',
      }[method] || 'عملیات با موفقیت انجام شد.';

      if (!url) {
        return action;
      }

      if (url.includes('/users') && method === 'post') {
        return 'کاربر جدید با موفقیت ایجاد شد.';
      }
      if (url.includes('/users') && ['put', 'patch'].includes(method)) {
        return 'اطلاعات کاربر با موفقیت به‌روزرسانی شد.';
      }
      if (url.includes('/users') && method === 'delete') {
        return 'کاربر با موفقیت حذف شد.';
      }
      if (url.includes('/user-management/sidebar-menus')) {
        return 'پیکربندی سایدبار با موفقیت ذخیره شد.';
      }
      return action;
    },


    async saveSidebarMenuConfig() {
      try {
        const parsed = {};
        Object.keys(this.sidebarMenuEditing || {}).forEach((roleKey) => {
          const groups = (this.sidebarMenuEditing[roleKey] || []).filter((g) => g.visible).map((g) => ({ id: g.id, icon: g.icon, label: g.label, items: (g.items || []).filter((it) => it.visible).map((it) => it.name) }));
          parsed[roleKey] = groups;
        });

        const { data } = await axios.post('/api/v1/user-management/sidebar-menus', { config: parsed }, { headers: { 'X-No-Crud-Toast': true } });
        this.sidebarMenuConfig = data?.data ?? parsed;
        this.sidebarMenuConfigText = JSON.stringify(this.sidebarMenuConfig, null, 2);
        this.initSidebarMenuEditing();
        this.applyRoleBasedMenu();
        this.showToast('پیکربندی سایدبار ذخیره شد', 'success');
      } catch (err) {
        this.showToast(err?.response?.data?.message || 'خطا در ذخیره پیکربندی سایدبار', 'error');
      }
    },

    async logout() {
      try {
        await axios.post('/api/v1/auth/logout');
      } catch (err) {
        // ignore logout failures; still clear local state
      }
      localStorage.removeItem('auth_token');
      localStorage.removeItem('user_authenticated');
      delete axios.defaults.headers.common['Authorization'];
      window.location.href = '/users/login';
    },

    async fetchCurrentUser() {
      this.loadingUser = true;
      try {
        const { data } = await axios.get('/api/v1/auth/me');
        const u = data?.user ?? data?.data ?? data;
        const roleNames = Array.isArray(data?.role_names) ? data.role_names : (Array.isArray(u?.roles) ? u.roles.map((role) => role?.name || role) : []);
        const isSuperAdmin = !!(data?.is_super_admin || u?.is_super_admin || roleNames.some((role) => String(role?.name || role).toLowerCase() === 'super admin'));
        this.currentUserRoles = roleNames;
        this.user = {
          name: u.name || '',
          email: u.email || '',
          avatarInitial: (u.name || '?')[0],
          verified: !!u.verified,
          vip: !!u.vip,
          score: u.score ?? 0,
          walletBalance: u.wallet_balance ?? 0,
        };
        this.currentUserId = u.id ?? u.user?.id ?? 0;
        this.isSuperAdmin = isSuperAdmin;
        this.applyRoleBasedMenu();
        await this.loadSidebarMenuConfig();
      } catch (err) {
        const status = err?.response?.status;
        if (status === 401 || status === 403) {
          localStorage.removeItem('auth_token');
          localStorage.removeItem('user_authenticated');
          delete axios.defaults.headers.common['Authorization'];
          window.location.href = '/users/login';
          return;
        }
        console.error('خطا در دریافت اطلاعات کاربر:', err);
      } finally {
        this.loadingUser = false;
      }
    },

    async fetchBrokerRegistrationStatus() {
      try {
        const { data } = await axios.get('/api/v1/auth/broker-registration-status');
        this.brokerRegistrationEnabled = data?.enabled ?? true;
      } catch (err) {
        console.error('خطا در دریافت وضعیت عضویت اربران:', err);
      }
    },

    async toggleBrokerRegistration() {
      this.togglingBrokerRegistration = true;
      try {
        const { data } = await axios.post('/api/v1/auth/broker-registration-toggle', {
          enabled: !this.brokerRegistrationEnabled,
        });
        this.brokerRegistrationEnabled = !!data?.enabled;
        this.showToast(data?.message || 'تغییر وضعیت عضویت انجام شد', 'success');
      } catch (err) {
        const msg = err?.response?.data?.message || 'خطا در تغییر وضعیت عضویت';
        this.showToast(msg, 'error');
      } finally {
        this.togglingBrokerRegistration = false;
      }
    },

    showToast(message, type = 'info') {
      const bg = type === 'success' ? '#16a34a' : (type === 'error' ? '#dc2626' : '#0ea5a0');
      Toastify({
        text: message,
        duration: 4500,
        gravity: 'top',
        position: 'center',
        close: true,
        style: { background: bg, color: '#fff' }
      }).showToast();
    },

    async fetchDashboardStats() {
      const USE_TEST_DATA = true;
      const API_BASE = 'https://api.example.com';
      this.loadingStats = true;

      if (USE_TEST_DATA) {
        await new Promise((r) => setTimeout(r, 450));
        this.stats = [
          { label: 'آگهی‌های فعال', value: '۱۲', bg: 'bg-teal-50 text-teal-600', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M9 8h6M5 4h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V5a1 1 0 011-1z"/></svg>' },
          { label: 'موجودی کیف پول', value: '۴۲.۵ میلیون', bg: 'bg-emerald-50 text-emerald-600', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.66 0-3 .9-3 2s1.34 2 3 2 3 .9 3 2-1.34 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 10v2"/></svg>' },
          { label: 'امتیاز من', value: '۸۵۰', bg: 'bg-amber-50 text-amber-600', icon: '<svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.05 2.93a1 1 0 011.9 0l1.36 2.76 3.04.44a1 1 0 01.56 1.7l-2.2 2.15.52 3.03a1 1 0 01-1.45 1.05L10 12.6l-2.72 1.43a1 1 0 01-1.45-1.05l.52-3.03-2.2-2.15a1 1 0 01.56-1.7l3.04-.44 1.36-2.76z"/></svg>' },
          { label: 'مذاکرات باز', value: '۴', bg: 'bg-sky-50 text-sky-600', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a2 2 0 01-2-2v-1"/></svg>' },
          { label: 'سفارش‌های در جریان', value: '۲', bg: 'bg-purple-50 text-purple-600', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>' },
          { label: 'پیام‌های خوانده‌نشده', value: '۶', bg: 'bg-rose-50 text-rose-600', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' },
        ];
        this.loadingStats = false;
        return;
      }

      try {
        const { data } = await axios.get(`${API_BASE}/api/v1/dashboard/stats`);
        this.stats = data.data ?? data;
      } catch (err) {
        console.error('خطا در دریافت آمار داشبورد:', err);
        this.stats = [];
      } finally {
        this.loadingStats = false;
      }
    },

    async fetchRecentActivity() {
      const USE_TEST_DATA = true;
      const API_BASE = 'https://api.example.com';
      this.loadingActivity = true;

      if (USE_TEST_DATA) {
        await new Promise((r) => setTimeout(r, 500));
        this.activity = [
          { text: 'آگهی «وام مسکن - بانک ملی» با موفقیت ثبت شد', time: '۱۰ دقیقه پیش', bg: 'bg-teal-50 text-teal-600', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>' },
          { text: 'پیشنهاد قیمت جدید برای آگهی «وام خودرو - بانک ملت» دریافت شد', time: '۲ ساعت پیش', bg: 'bg-sky-50 text-sky-600', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a2 2 0 01-2-2v-1"/></svg>' },
          { text: 'واریز ۵,۰۰۰,۰۰۰ تومانی به کیف پول شما تایید شد', time: 'دیروز', bg: 'bg-emerald-50 text-emerald-600', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.66 0-3 .9-3 2s1.34 2 3 2 3 .9 3 2-1.34 2-3 2"/></svg>' },
          { text: 'مدارک احراز هویت شما تایید شد', time: '۲ روز پیش', bg: 'bg-amber-50 text-amber-600', icon: '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>' },
        ];
        this.loadingActivity = false;
        return;
      }

      try {
        const { data } = await axios.get(`${API_BASE}/api/v1/dashboard/activity`);
        this.activity = data.data ?? data;
      } catch (err) {
        console.error('خطا در دریافت فعالیت‌های اخیر:', err);
        this.activity = [];
      } finally {
        this.loadingActivity = false;
      }
    },
  };
}
</script>

</body>
</html>
