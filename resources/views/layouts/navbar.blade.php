<nav class="navbar navbar-expand-lg navbar-dark shadow-lg sticky-top custom-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center fw-bold fs-3 text-white" href="/dashboard">
            <div class="logo-box me-2">TM</div>
            Task Manager
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
            <div class="navbar-actions d-flex align-items-center gap-3 mt-3 mt-lg-0">
                <div class="welcome-user">
                    Welcome,
                    <span class="user-name">{{ Auth::user()->name }}</span>
                </div>

                <a href="/dashboard" class="nav-btn dashboard-btn">
                    <i class="bi bi-speedometer2 me-1"></i>
                    Dashboard
                </a>

                <a href="/reports" class="nav-btn report-btn">
                    <i class="bi bi-graph-up-arrow me-1"></i>
                    Reports
                </a>

                @if(Auth::user()->hasRole('super_admin', 'admin'))
                    <a href="/admin/dashboard" class="nav-btn admin-btn">
                        <i class="bi bi-people-fill me-1"></i>
                        Admin
                    </a>
                @endif

                @if(Auth::user()->hasRole('super_admin'))
                    <a href="/admin/users" class="nav-btn admin-btn">
                        <i class="bi bi-person-gear me-1"></i>
                        Users
                    </a>
                @endif

                <a href="/logout" class="nav-btn logout-btn">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<style>
    .custom-navbar{
        background: linear-gradient(135deg, #0f172a, #1e293b);
        padding: 15px 0;
    }

    .logo-box{
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg,#3b82f6,#06b6d4);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: bold;
        color: white;
        box-shadow: 0 4px 10px rgba(59,130,246,0.5);
    }

    .welcome-user{
        color: #fff;
        font-size: 16px;
        font-weight: 500;
        background: rgba(255,255,255,0.08);
        padding: 10px 18px;
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
        backdrop-filter: blur(8px);
    }

    .user-name{
        color: #38bdf8;
        font-weight: bold;
    }

    .nav-btn{
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        color: white;
        display: inline-flex;
        align-items: center;
    }

    .dashboard-btn{
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.2);
    }

    .dashboard-btn:hover{
        background: #2563eb;
        transform: translateY(-2px);
        color: white;
    }

    .report-btn{
        background: linear-gradient(135deg,#14b8a6,#22c55e);
        border: 1px solid rgba(255,255,255,0.22);
        box-shadow: 0 4px 14px rgba(20,184,166,0.35);
    }

    .report-btn:hover{
        transform: translateY(-2px) scale(1.03);
        color: white;
        box-shadow: 0 8px 20px rgba(34,197,94,0.38);
    }

    .admin-btn{
        background: linear-gradient(135deg,#f59e0b,#d97706);
        box-shadow: 0 4px 12px rgba(245,158,11,0.4);
    }

    .admin-btn:hover{
        transform: translateY(-2px) scale(1.03);
        color: white;
    }

    .logout-btn{
        background: linear-gradient(135deg,#ef4444,#dc2626);
        box-shadow: 0 4px 12px rgba(239,68,68,0.4);
    }

    .logout-btn:hover{
        transform: translateY(-2px) scale(1.03);
        color: white;
    }

    @media (max-width: 991.98px){
        .custom-navbar .container{
            align-items: flex-start;
        }

        .navbar-brand{
            font-size: 1.4rem !important;
        }

        .navbar-toggler{
            margin-top: 6px;
        }

        .navbar-collapse{
            width: 100%;
        }

        .navbar-actions{
            width: 100%;
            flex-direction: column;
            align-items: stretch !important;
            gap: 12px !important;
            padding-top: 12px;
        }

        .welcome-user,
        .nav-btn{
            width: 100%;
            justify-content: center;
            text-align: center;
        }
    }
</style>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
