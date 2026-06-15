# RESPONSIVE DESIGN IMPLEMENTATION PLAN
## PKL Subuh Berkah - Mobile-First Approach

### PRIORITY 1: PEMBELI (Most Used)
#### Files to Update:
1. ✅ `resources/css/responsive-utilities.css` - DONE
2. 🔄 `resources/views/master/masterPembeli.blade.php`
   - Mobile-first navigation (bottom nav)
   - Responsive header
   - Touch-friendly buttons

3. 🔄 `resources/views/pembeli/shop/index.blade.php`
   - Product grid (2 cols mobile, 3-4 cols desktop)
   - Filter sidebar (drawer on mobile)
   
4. 🔄 `resources/views/pembeli/shop/show.blade.php`
   - Product detail responsive
   - Image gallery mobile-friendly
   
5. 🔄 `resources/views/pembeli/cart.blade.php`
   - Cart items stacked on mobile
   - Summary sticky on mobile

6. 🔄 `resources/views/pembeli/checkout/index.blade.php`
   - Form optimized for mobile
   - Payment section responsive

7. 🔄 `resources/views/pembeli/orders/index.blade.php` & `show.blade.php`
   - Order list cards
   - Order detail responsive

### PRIORITY 2: PEDAGANG/USER
#### Files to Update:
8. 🔄 `resources/views/master/masterUser.blade.php`
   - Sidebar drawer on mobile
   - Top header with menu toggle

9. 🔄 `resources/views/user/dashboard.blade.php`
   - Stats cards responsive grid
   - Charts responsive

10. 🔄 `resources/views/user/produk/index.blade.php`
    - Product table → cards on mobile
    
11. 🔄 `resources/views/user/produk/create.blade.php` & `edit.blade.php`
    - Form responsive
    - Image upload touch-friendly

12. 🔄 `resources/views/user/konfirmasiKehadiran.blade.php`
    - QR scanner mobile-optimized

### PRIORITY 3: ADMIN
#### Files to Update:
13. 🔄 `resources/views/master/masterAdmin.blade.php`
    - Similar to masterUser

14. 🔄 `resources/views/admin/dashboard.blade.php`
    - Drag-drop touch-friendly
    - Modal responsive

15. 🔄 `resources/views/admin/lapak.blade.php`
    - Lapak management responsive

16. Other admin pages...

### KEY RESPONSIVE PATTERNS:

#### 1. Navigation
- **Mobile**: Bottom navigation bar (60px height)
- **Tablet**: Bottom nav or top nav
- **Desktop**: Sidebar + top header

#### 2. Layout
- **Mobile**: Single column, full-width
- **Tablet**: 2 columns where appropriate
- **Desktop**: 3-4 columns, sidebar layouts

#### 3. Tables
- **Mobile**: Convert to cards or horizontal scroll
- **Desktop**: Full table view

#### 4. Forms
- **Mobile**: Stacked, full-width inputs, min 44px height
- **Desktop**: Multi-column where appropriate

#### 5. Modals/Drawers
- **Mobile**: Slide from bottom, full width
- **Desktop**: Center modal, max-width

#### 6. Touch Targets
- Minimum 44x44px for all interactive elements
- Spacing between elements min 8px

### BREAKPOINTS (Tailwind):
- sm: 640px
- md: 768px
- lg: 1024px
- xl: 1280px
- 2xl: 1536px

### STATUS:
- ✅ CSS Utilities Created
- 🔄 In Progress
- ⏳ Pending
