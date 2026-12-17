        <style>
            .dashboard-sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                width: 238px;
                display: flex;
                flex-direction: column;
                padding: 26px 18px 20px;
                border-right: 1px solid var(--line);
                background: #fff;
            }

            .dashboard-brand,
            .sidebar-link,
            .profile-row {
                display: flex;
                align-items: center;
                text-decoration: none;
            }

            .dashboard-brand:hover {
                color: var(--green-dark);
            }

            .brand-mark {
                display: grid;
                width: 100px;
                height: 86px;
                place-items: center;
                border-radius: 9px;
                margin-top: -60px;
            }

            .brand-mark img {
                display: block;
                /* width: 100%;
                height: 100%; */
                object-fit: contain;
            }


            .sidebar-nav {
                display: grid;
                gap: 5px;
                margin-top: 42px;
            }

            .sidebar-link {
                gap: 12px;
                min-height: 46px;
                padding: 0 13px;
                border-radius: 8px;
                color: #69766f;
                font-size: .88rem;
                font-weight: 750;
            }

            .sidebar-link svg {
                width: 20px;
                height: 20px;
                fill: none;
                stroke: currentColor;
                stroke-width: 1.8;
                stroke-linecap: round;
                stroke-linejoin: round;
            }

            .sidebar-link:hover {
                background: #f4f8f5;
                color: var(--green-dark);
            }

            .sidebar-link.active {
                background: var(--green-soft);
                color: var(--green);
            }

            .sidebar-bottom {
                margin-top: auto;
            }

            .profile-row {
                gap: 10px;
                padding: 14px 8px 0;
                border-top: 1px solid var(--line);
                color: var(--green-dark);
            }

            .profile-avatar {
                display: grid;
                width: 38px;
                height: 38px;
                flex: 0 0 38px;
                place-items: center;
                border-radius: 50%;
                background: #dceee5;
                color: var(--green);
                font-size: .75rem;
                font-weight: 800;
            }

            .profile-meta strong,
            .profile-meta span {
                display: block;
            }

            .profile-meta strong {
                font-size: .82rem;
            }

            .profile-meta span {
                margin-top: 2px;
                color: var(--muted);
                font-size: .72rem;
            }

            @media (max-width: 991.98px) {

                .dashboard-sidebar {
                    width: 82px;
                    align-items: center;
                    padding-inline: 12px;
                }

                .dashboard-brand span:last-child,
                .sidebar-link span,
                .profile-meta {
                    display: none;
                }

                .dashboard-brand {
                    justify-content: center;
                }

                .sidebar-nav {
                    width: 100%;
                }

                .sidebar-link {
                    justify-content: center;
                    padding: 0;
                }

                .profile-row {
                    justify-content: center;
                    padding-inline: 0;
                }
            }

            @media (max-width: 767.98px) {
                .dashboard-main {
                    margin-left: 0;
                }

                .dashboard-sidebar {
                    display: none !important;
                }
            }
        </style>
        <aside class="dashboard-sidebar" aria-label="Dashboard navigation">
            <a class="dashboard-brand" href="{{ route('dashboard') }}">
                <span class="brand-mark" aria-hidden="true">
                    <img src="{{asset('images/Bajeta full identity.svg')}}" alt="" srcset="">
                </span>
            </a>

            <nav class="sidebar-nav">
                <a class="sidebar-link" href="{{ route('dashboard') }}" title="Overview"><i class="bi bi-house-door text-success"> </i><span>Overview</span></a>
                <a class="sidebar-link" href="{{ route('expenses') }}" title="Transactions"><i class="bi bi-currency-dollar"></i><span>Expenses</span></a>
                <a class="sidebar-link" href="{{ route('budgets') }}" title="Budgets"><i class="bi bi-wallet"></i><span>Budgets</span></a>
                <a class="sidebar-link" href="{{ route('goals') }}" title="Goals"><i class="bi bi-bullseye"></i><span>Goals</span></a>
                <a class="sidebar-link" href="{{ route('logout') }}" title="Logout"><i class="bi bi-box-arrow-right"></i><span>Logout</span>
            </a>
            </nav>

            <div class="sidebar-bottom">
                <a class="sidebar-link" href="{{ route('settings') }}" title="Settings"><span>Settings</span></a>
                <div class="profile-row">
                    <span class="profile-avatar">AM</span>
                    <div class="profile-meta"><strong>{{ Auth::user()->name }}</strong><span>Personal account</span></div>
                </div>
            </div>
        </aside>
        <nav class="mobile-nav" aria-label="Mobile navigation">
            <a class="active" href="{{ route('dashboard') }}" aria-label="Overview"><i class="bi bi-house-door"></i></a>
            <a href="{{ route('expenses') }}" aria-label="Expenses"><i class="bi bi-currency-dollar"></i></a>
            <a href="{{ route('budgets') }}" aria-label="Budgets"><i class="bi bi-wallet"></i></a>
            <a href="{{ route('profile') }}" aria-label="Profile"><i class="bi bi-person"></i></a>
        </nav>