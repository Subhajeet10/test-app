<style>
.sidebar{
    width:250px;
    height:100vh;
    background:#ffffff;
    position:fixed;
    top:0;
    left:0;
    z-index:1000;
    overflow-y:auto;
    box-sizing:border-box;
    border-right:1px solid #e5e7eb;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.logo{
    padding:25px;
    font-size:32px;
    font-weight:700;
    color:#000;
}

.menu{
    padding:10px;
}

.menu a,
.menu summary{
    display:block;
    text-decoration:none;
    color:#000;
    padding:14px 18px;
    margin-bottom:10px;
    border-radius:12px;
    font-size:16px;
    font-weight:500;
    transition:all .3s ease;
    cursor:pointer;
}

.menu a:hover,
.menu a.active,
.menu summary:hover,
.menu details.active > summary{
    background:#6c63ff;
    color:#fff;
}

/* Dropdown groups (Products, Orders) */
.menu details summary{
    list-style:none;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.menu details summary::-webkit-details-marker{ display:none; }
.menu details summary::after{
    content:"\25BE";          /* small down arrow */
    transition:transform .2s ease;
}
.menu details[open] summary::after{ transform:rotate(180deg); }

.submenu{
    margin:0 0 10px 12px;
    padding-left:10px;
    border-left:2px solid #e5e7eb;
}
.submenu a{
    padding:10px 14px;
    margin-bottom:6px;
    font-size:15px;
}

/* Push page content to the right of the sidebar */
.content{
    margin-left:250px;
    min-width:0;
}

@media (max-width: 768px){
    .sidebar{
        position:static;
        width:100%;
        height:auto;
    }

    .content{
        margin-left:0;
    }
}
</style>

<div class="sidebar">

    <div class="logo">
        Admin Panel
    </div>

    <div class="menu">

        <a href="{{ url('/admin/dashboard') }}"
           class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        {{-- Users dropdown --}}
        <details class="{{ request()->is('admin/users*') ? 'active' : '' }}"
                 {{ request()->is('admin/users*') ? 'open' : '' }}>
            <summary>Users</summary>
            <div class="submenu">
                <a href="{{ url('/admin/users') }}"
                   class="{{ request()->is('admin/users', 'admin/users/edit/*') ? 'active' : '' }}">
                    Users list
                </a>
           
            </div>
        </details>

        {{-- Products dropdown --}}
        <details class="{{ request()->is('admin/products*') ? 'active' : '' }}"
                 {{ request()->is('admin/products*') ? 'open' : '' }}>
            <summary>Products</summary>
            <div class="submenu">
                <a href="{{ url('/admin/products/products-list') }}"
                   class="{{ request()->is('admin/products/products-list', 'admin/products/products-edit/*') ? 'active' : '' }}">
                    Products list
                </a>
         
            </div>
        </details>

        {{-- Orders dropdown --}}
        <details class="{{ request()->is('admin/orders*') ? 'active' : '' }}"
                 {{ request()->is('admin/orders*') ? 'open' : '' }}>
            <summary>Orders</summary>
            <div class="submenu">
                <a href="{{ url('/admin/orders/orders-list') }}"
                   class="{{ request()->is('admin/orders/orders-list') ? 'active' : '' }}">
                    Orders list
                </a>
            </div>
        </details>

        {{-- Customers dropdown --}}
        <details class="{{ request()->is('admin/customers*') ? 'active' : '' }}"
                 {{ request()->is('admin/customers*') ? 'open' : '' }}>
            <summary>Customers</summary>
            <div class="submenu">
                <a href="{{ url('/admin/customers/customers-list') }}"
                   class="{{ request()->is('admin/customers/customers-list', 'admin/customers/customers-edit/*') ? 'active' : '' }}">
                    Customers list
                </a>
        
            </div>
        </details>

        <a href="{{ url('/admin/reports') }}"
           class="{{ request()->is('admin/reports*') ? 'active' : '' }}">
            Reports
        </a>

        <a href="{{ url('/admin/activity-logs') }}"
           class="{{ request()->is('admin/activity-logs') ? 'active' : '' }}">
            Activity Logs
        </a>

        <form action="{{ url('/admin/logout') }}" method="POST">
            @csrf
            <a href="#" onclick="this.closest('form').submit(); return false;">Logout</a>
        </form>

    </div>

</div>