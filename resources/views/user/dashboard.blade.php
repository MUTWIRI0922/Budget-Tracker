@extends('layouts.app')
@section('title', 'Dashboard - Pennymeter')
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

    .icon-button {
        display: grid;
        width: 42px;
        height: 42px;
        place-items: center;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: #fff;
        color: #65736c;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .summary-card {
        min-width: 0;
        padding: 20px;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: #fff;
    }

    .summary-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: var(--muted);
        font-size: .76rem;
        font-weight: 700;
    }

    .summary-icon {
        display: grid;
        width: 34px;
        height: 34px;
        place-items: center;
        border-radius: 7px;
        background: var(--green-soft);
        color: var(--green);
    }

    .summary-icon svg {
        width: 17px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
    }

    .summary-card strong {
        display: block;
        margin-top: 14px;
        color: var(--green-dark);
        font-size: 1.42rem;
    }

    .summary-change {
        display: block;
        margin-top: 7px;
        color: var(--muted);
        font-size: .72rem;
    }

    .summary-change b {
        color: var(--green);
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

    .transactions-panel {
        grid-column: 1 / -1;
    }

    .transaction-list {
        padding: 0 20px 10px;
    }

    .transaction {
        display: grid;
        grid-template-columns: 42px minmax(0, 1fr) 110px 100px;
        align-items: center;
        gap: 12px;
        min-height: 68px;
        border-top: 1px solid var(--line);
    }

    .transaction:first-child {
        border-top: 0;
    }

    .transaction-icon {
        display: grid;
        width: 38px;
        height: 38px;
        place-items: center;
        border-radius: 8px;
        background: var(--green-soft);
        color: var(--green);
    }

    .transaction-icon svg {
        width: 18px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
    }

    .transaction-name strong,
    .transaction-name span {
        display: block;
    }

    .transaction-name strong {
        color: var(--green-dark);
        font-size: .8rem;
    }

    .transaction-name span,
    .transaction-category {
        color: var(--muted);
        font-size: .72rem;
    }

    .transaction-category {
        padding: 5px 8px;
        justify-self: start;
        border-radius: 6px;
        background: #f4f7f5;
    }

    .transaction-amount {
        justify-self: end;
        color: var(--green-dark);
        font-size: .82rem;
        font-weight: 800;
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

        .header-actions .icon-button {
            display: none;
        }

        .add-button {
            width: 42px;
            min-width: 42px;
            overflow: hidden;
            padding: 0;
            border-radius: 50%;
            font-size: 0;
        }

        .add-button::before {
            content: '+';
            font-size: 1.35rem;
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
            z-index: 20;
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
            color: #7c8982;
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
            <div>
                <span class="dashboard-date">Wednesday, December 2</span>
                <h1>Good morning, Alex</h1>
            </div>
            <div class="header-actions">
                <a href="" class="btn btn-success btn-sm"><i class="bi bi-bell"></i></a>
                <a href="" class="btn btn-success btn-sm"><i class="bi bi-plus"></i> Add expense</a>
            </div>

        </header>

        <section class="summary-grid" aria-label="Financial summary">
            <article class="summary-card">
                <div class="summary-label"><span>Available balance</span><span class="summary-icon"><svg viewBox="0 0 24 24">
                            <path d="M3 7h18v12H3zm0-2h14v2M16 13h5" />
                        </svg></span></div>
                <strong>KSh 24,680</strong>
                <span class="summary-change"><b>+12.5%</b> from last month</span>
            </article>
            <article class="summary-card">
                <div class="summary-label"><span>Spent this month</span><span class="summary-icon"><svg viewBox="0 0 24 24">
                            <path d="M12 2v20M17 5.5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                        </svg></span></div>
                <strong>KSh 8,320</strong>
                <span class="summary-change">54% of monthly budget</span>
            </article>
            <article class="summary-card">
                <div class="summary-label"><span>Monthly savings</span><span class="summary-icon"><svg viewBox="0 0 24 24">
                            <path d="M20 12a8 8 0 1 1-16 0 8 8 0 0 1 16 0ZM12 8v8m4-4H8" />
                        </svg></span></div>
                <strong>KSh 6,250</strong>
                <span class="summary-change"><b>+KSh 860</b> this month</span>
            </article>
        </section>

        <section class="content-grid">
            <article class="panel chart-panel">
                <div class="panel-header">
                    <h2>Spending overview</h2><a href="#">View report</a>
                </div>
                <div class="chart-area">
                    <div class="chart-bars">
                        <div class="bar-group"><span class="bar" style="--bar-height:58%"></span><span class="bar-label">Jul</span></div>
                        <div class="bar-group"><span class="bar" style="--bar-height:72%"></span><span class="bar-label">Aug</span></div>
                        <div class="bar-group"><span class="bar" style="--bar-height:48%"></span><span class="bar-label">Sep</span></div>
                        <div class="bar-group"><span class="bar" style="--bar-height:82%"></span><span class="bar-label">Oct</span></div>
                        <div class="bar-group"><span class="bar active" style="--bar-height:64%"></span><span class="bar-label">Nov</span></div>
                        <div class="bar-group"><span class="bar" style="--bar-height:76%"></span><span class="bar-label">Dec</span></div>
                    </div>
                </div>
            </article>

            <article class="panel budget-panel">
                <div class="panel-header">
                    <h2>Budget progress</h2><a href="#">Manage</a>
                </div>
                <div class="budget-list">
                    <div class="budget-item">
                        <div class="budget-meta"><span class="budget-name">Housing</span><span class="budget-values"><strong>KSh 18k</strong> / 20k</span></div>
                        <div class="progress-track">
                            <div class="progress-fill" style="--progress:90%"></div>
                        </div>
                    </div>
                    <div class="budget-item">
                        <div class="budget-meta"><span class="budget-name">Food & dining</span><span class="budget-values"><strong>KSh 7k</strong> / 12k</span></div>
                        <div class="progress-track">
                            <div class="progress-fill" style="--progress:58%"></div>
                        </div>
                    </div>
                    <div class="budget-item">
                        <div class="budget-meta"><span class="budget-name">Transport</span><span class="budget-values"><strong>KSh 3.8k</strong> / 6k</span></div>
                        <div class="progress-track">
                            <div class="progress-fill" style="--progress:63%"></div>
                        </div>
                    </div>
                    <div class="budget-item">
                        <div class="budget-meta"><span class="budget-name">Entertainment</span><span class="budget-values"><strong>KSh 1.2k</strong> / 4k</span></div>
                        <div class="progress-track">
                            <div class="progress-fill" style="--progress:30%"></div>
                        </div>
                    </div>
                </div>
            </article>

            <article class="panel transactions-panel">
                <div class="panel-header">
                    <h2>Recent expenses</h2><a href="#">See all</a>
                </div>
                <div class="transaction-list">
                    <div class="transaction"><span class="transaction-icon"><svg viewBox="0 0 24 24">
                                <path d="M4 7h16v13H4zM4 10h16M8 14h3" />
                            </svg></span>
                        <div class="transaction-name"><strong>Naivas Supermarket</strong><span>Today, 10:24 AM</span></div><span class="transaction-category">Groceries</span><span class="transaction-amount">- KSh 2,840</span>
                    </div>
                    <div class="transaction"><span class="transaction-icon"><svg viewBox="0 0 24 24">
                                <path d="M3 10h18M5 10v8m4-8v8m6-8v8m4-8v8M3 20h18M12 3l9 5H3l9-5Z" />
                            </svg></span>
                        <div class="transaction-name"><strong>Salary payment</strong><span>December 1, 8:00 AM</span></div><span class="transaction-category">Income</span><span class="transaction-amount">+ KSh 45,000</span>
                    </div>
                    <div class="transaction"><span class="transaction-icon"><svg viewBox="0 0 24 24">
                                <path d="M7 18h10M6 14h12l-1-7H7l-1 7Zm2 4h8M9 7V4h6v3" />
                            </svg></span>
                        <div class="transaction-name"><strong>Java House</strong><span>November 30, 7:42 PM</span></div><span class="transaction-category">Dining</span><span class="transaction-amount">- KSh 1,240</span>
                    </div>
                    <div class="transaction"><span class="transaction-icon"><svg viewBox="0 0 24 24">
                                <path d="M5 16h14l-2-6H7l-2 6Zm3 4h8M8 10l2-4h4l2 4M8 16v4m8-4v4" />
                            </svg></span>
                        <div class="transaction-name"><strong>Uber</strong><span>November 30, 5:18 PM</span></div><span class="transaction-category">Transport</span><span class="transaction-amount">- KSh 680</span>
                    </div>
                </div>
            </article>
        </section>
    </main>


</div>
@endsection