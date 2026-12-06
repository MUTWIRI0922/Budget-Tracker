@extends('layouts.app')
@section('title', 'My budgets - Pennymeter')
@section('content')
<style>
    :root {
        --green: #198754;
        --green-dark: #173828;
        --green-soft: #edf7f2;
        --ink: #17251f;
        --muted: #748179;
        --line: #edf1ee;
    }

    body {
        background: #f7faf8;
    }

    .dashboard-shell {
        min-height: 100vh;
    }

    .dashboard-main {
        min-height: 100vh;
        margin-left: 238px;
        padding: 28px 34px 44px;
    }

    .dashboard-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 28px;
    }

    .dashboard-header h1 {
        margin: 3px 0 0;
        color: var(--green-dark);
        font-size: 1.3rem;
        font-weight: 800;
        letter-spacing: -.02em;
    }

    .dashboard-date {
        color: var(--muted);
        font-size: .78rem;
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .content-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(250px, .75fr);
        gap: 16px;
        margin-top: 16px;
    }

    .panel {
        min-width: 0;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: #fff;
    }

    .panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 20px 12px;
    }

    .panel-header h2 {
        margin: 0;
        color: var(--green-dark);
        font-size: .92rem;
        font-weight: 800;
    }

    .panel-header a {
        color: var(--green);
        font-size: .74rem;
        font-weight: 800;
        text-decoration: none;
    }

    .chart-panel {
        min-height: 310px;
    }

    .chart-area {
        position: relative;
        height: 238px;
        margin: 4px 20px 12px;
        border-bottom: 1px solid var(--line);
        background: repeating-linear-gradient(to bottom, #fff 0, #fff 58px, #edf1ee 59px, #fff 60px);
    }

    .chart-bars {
        position: absolute;
        inset: 18px 10px 0;
        display: flex;
        align-items: flex-end;
        justify-content: space-around;
        gap: 8px;
    }

    .bar-group {
        height: 100%;
        flex: 1;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        position: relative;
    }

    .bar {
        width: min(28px, 62%);
        height: var(--bar-height);
        min-height: 8px;
        border-radius: 5px 5px 0 0;
        background: #bcdaca;
    }

    .bar.active {
        background: var(--green);
    }

    .bar-label {
        position: absolute;
        bottom: -24px;
        color: #98a39e;
        font-size: .66rem;
    }

    .budget-panel {
        padding-bottom: 16px;
    }

    .budget-list {
        display: grid;
        gap: 17px;
        padding: 8px 20px 4px;
    }

    .budget-item {
        display: grid;
        gap: 8px;
    }

    .budget-meta {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
    }

    .budget-name {
        color: var(--green-dark);
        font-size: .78rem;
        font-weight: 800;
    }

    .budget-values {
        color: var(--muted);
        font-size: .68rem;
    }

    .budget-values strong {
        color: var(--green-dark);
    }

    .progress-track {
        height: 7px;
        overflow: hidden;
        border-radius: 20px;
        background: #edf1ee;
    }

    .progress-fill {
        width: var(--progress);
        height: 100%;
        border-radius: 20px;
        background: var(--green);
    }


    .mobile-nav {
        display: none;
    }

    @media (max-width: 767.98px) {
        body {
            padding-bottom: 70px;
        }

        .dashboard-sidebar {
            display: none;
        }

        .dashboard-main {
            margin-left: 0;
            padding: 18px 16px 24px;
        }

        .dashboard-header {
            margin-bottom: 20px;
        }

        .dashboard-header h1 {
            font-size: 1.42rem;
        }

        .dashboard-date {
            display: block;
            margin-bottom: 2px;
        }

        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .summary-card {
            padding: 15px;
        }

        .summary-card:last-child {
            grid-column: 1 / -1;
        }

        .summary-card strong {
            font-size: 1.2rem;
        }

        .content-grid {
            gap: 10px;
            margin-top: 10px;
        }

        .chart-panel {
            min-height: 290px;
        }

        .chart-area {
            height: 218px;
        }

        .transaction {
            grid-template-columns: 42px minmax(0, 1fr) auto;
        }

        .transaction-category {
            display: none;
        }

        .mobile-nav {
            position: fixed;
            z-index: 10001;
            inset: auto 0 0;
            height: 66px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            border-top: 1px solid var(--line);
            background: rgba(255, 255, 255, .98);
        }

        .mobile-nav a {
            display: grid;
            place-items: center;
            color: #00ff77;
            text-decoration: none;
        }

        .mobile-nav a.active {
            color: var(--green);
        }

        .mobile-nav svg {
            width: 21px;
            height: 21px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
        }
    }

    @media (max-width: 430px) {
        .dashboard-sidebar {
            display: none;
        }

        .summary-grid {
            grid-template-columns: 1fr 1fr;
        }

        .summary-card {
            min-height: 130px;
        }

        .summary-card:last-child {
            min-height: 112px;
        }

        .summary-icon {
            width: 30px;
            height: 30px;
        }

        .summary-label {
            gap: 6px;
        }

        .panel-header {
            padding-inline: 14px;
        }

        .chart-area {
            margin-inline: 14px;
        }

        .budget-list,
        .transaction-list {
            padding-inline: 14px;
        }
    }

    @media (max-width: 991.98px) {
        .dashboard-main {
            margin-left: 82px;
        }

        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .summary-card:last-child {
            grid-column: 1 / -1;
        }

        .content-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-shell">
    @include('user.sidebar')

    <main class="dashboard-main">
        <header class="dashboard-header">
            <div class="header-info">
                <span class="dashboard-date">Wednesday, December 2</span>
                <h1>Good morning, Alex</h1>
            </div>
            <div class="header-actions">
                <a href="" class="btn btn-success btn-sm"><i class="bi bi-bell"></i></a>
                <a href="" data-bs-toggle="modal" data-bs-target="#addExpenseModal" class="btn btn-success btn-sm"><i class="bi bi-plus"></i> New Budget</a>
            </div>
        </header>
        <div class="container">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Budget Code</th>
                        <th>Period</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>BAM-001</td>
                        <td>2024-06-01 to 2024-06-30</td>
                        <td>$50.00</td>
                        <td>Active</td>
                        <td>
                            <a href="" class="btn btn-success btn-sm"><i class="bi bi-pencil"></i> Edit</a>
                            <a href="" class="btn btn-warning btn-sm"><i class="bi bi-trash"></i> Delete</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </main>

</div>

@include('user.add-expense')
@endsection