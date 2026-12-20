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

.menu a{
    display:block;
    text-decoration:none;
    color:#000;
    padding:14px 18px;
    margin-bottom:10px;
    border-radius:12px;
    font-size:16px;
    font-weight:500;
    transition:all .3s ease;
}

.menu a:hover,
.menu a.active{
    background:#6c63ff;
    color:#fff;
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

        <a href="{{ url('/dashboard') }}"
           class="{{ request()->is('dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ url('/users') }}"
           class="{{ request()->is('users*') ? 'active' : '' }}">
            Users
        </a>

        <a href="{{ url('/products/products-list') }}"
           class="{{ request()->is('products*') ? 'active' : '' }}">
            Products
        </a>

        <a href="{{ url('/orders') }}"
           class="{{ request()->is('orders*') ? 'active' : '' }}">
            Orders
        </a>

        <a href="{{ url('/customers/customers-list') }}"
           class="{{ request()->is('customers*') ? 'active' : '' }}">
            Customers
        </a>

        <a href="{{ url('/reports') }}"
           class="{{ request()->is('reports*') ? 'active' : '' }}">
            Reports
        </a>

        <a href="{{ url('/activity-logs') }}"
           class="{{ request()->is('activity-logs') ? 'active' : '' }}">
            Activity Logs
        </a>

      <form action="{{ url('/logout') }}" method="POST">
    @csrf
    <a href="#" onclick="this.closest('form').submit(); return false;">Logout</a>
</form>

    </div>

</div>