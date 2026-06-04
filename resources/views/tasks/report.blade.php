@extends('layouts.app')

@section('content')

<div class="container py-4">
    <div class="reports-hero d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="reports-label">Task insights</span>
            <h1 class="fw-bold mb-2">
                <i class="bi bi-graph-up-arrow me-2"></i>Reports
            </h1>
            <p class="mb-0">Workflow, overdue, and productivity statistics</p>
        </div>
        <a href="/dashboard" class="btn dashboard-action-btn">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="report-card total-card text-white">
                <div class="report-icon"><i class="bi bi-list-check"></i></div>
                <div>Total Tasks</div>
                <strong>{{ $report['total'] }}</strong>
            </div>
        </div>
        <div class="col-md-4">
            <div class="report-card completed-card text-white">
                <div class="report-icon"><i class="bi bi-check2-circle"></i></div>
                <div>Completed</div>
                <strong>{{ $report['completed'] }}</strong>
            </div>
        </div>
        <div class="col-md-4">
            <div class="report-card overdue-card text-white">
                <div class="report-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <div>Overdue</div>
                <strong>{{ $report['overdue'] }}</strong>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6 mb-4">
            <div class="report-panel">
                <div class="panel-heading">
                    <div class="panel-icon status-icon"><i class="bi bi-kanban-fill"></i></div>
                    <h4>Status Breakdown</h4>
                </div>
                @foreach($report['by_status'] as $status => $total)
                    <div class="breakdown-row">
                        <span>{{ $status }}</span>
                        <strong>{{ $total }}</strong>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="report-panel">
                <div class="panel-heading">
                    <div class="panel-icon priority-icon"><i class="bi bi-flag-fill"></i></div>
                    <h4>Priority Breakdown</h4>
                </div>
                @foreach($report['by_priority'] as $priority => $total)
                    <div class="breakdown-row">
                        <span>{{ $priority }}</span>
                        <strong>{{ $total }}</strong>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<style>
    body{ background: #f1f5f9; }

    .reports-hero{
        background: linear-gradient(135deg,#0f172a,#164e63);
        color: white;
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 18px 36px rgba(15,23,42,0.18);
    }

    .reports-hero p{
        color: rgba(255,255,255,0.78);
    }

    .reports-label{
        display: inline-block;
        color: #67e8f9;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0;
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .dashboard-action-btn{
        background: rgba(255,255,255,0.14);
        border: 1px solid rgba(255,255,255,0.22);
        border-radius: 12px;
        color: white;
        font-weight: 700;
        padding: 11px 18px;
    }

    .dashboard-action-btn:hover{
        background: #2563eb;
        color: white;
        transform: translateY(-2px);
    }

    .report-card{
        position: relative;
        min-height: 170px;
        border-radius: 18px;
        padding: 24px;
        overflow: hidden;
        box-shadow: 0 14px 30px rgba(15,23,42,0.12);
    }

    .report-card::after{
        content: "";
        position: absolute;
        right: -28px;
        bottom: -42px;
        width: 140px;
        height: 140px;
        border-radius: 50%;
        background: rgba(255,255,255,0.16);
    }

    .report-card strong{
        display: block;
        font-size: 2.7rem;
        margin-top: 12px;
        line-height: 1;
    }

    .report-icon{
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: rgba(255,255,255,0.18);
        margin-bottom: 18px;
        font-size: 1.25rem;
    }

    .total-card{ background: linear-gradient(135deg,#2563eb,#06b6d4); }
    .completed-card{ background: linear-gradient(135deg,#16a34a,#22c55e); }
    .overdue-card{ background: linear-gradient(135deg,#dc2626,#f97316); }

    .report-panel{
        height: 100%;
        background: white;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 12px 28px rgba(15,23,42,0.08);
        border: 1px solid rgba(148,163,184,0.18);
    }

    .panel-heading{
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .panel-heading h4{
        margin: 0;
        font-weight: 800;
        color: #0f172a;
    }

    .panel-icon{
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        color: white;
    }

    .status-icon{ background: linear-gradient(135deg,#6366f1,#2563eb); }
    .priority-icon{ background: linear-gradient(135deg,#f59e0b,#ef4444); }

    .breakdown-row{
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 13px 15px;
        margin-bottom: 10px;
        color: #334155;
        font-weight: 600;
    }

    .breakdown-row strong{
        min-width: 38px;
        text-align: center;
        background: #e0f2fe;
        color: #0369a1;
        border-radius: 999px;
        padding: 5px 10px;
    }

    @media (max-width: 767.98px){
        .reports-hero{
            align-items: stretch !important;
            flex-direction: column;
            gap: 18px;
            padding: 22px;
        }

        .dashboard-action-btn{
            width: 100%;
            text-align: center;
        }
    }
</style>

@endsection
