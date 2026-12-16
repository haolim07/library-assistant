
@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('page-title', 'Dashboard')

@section('page-description', 'Overview of your library management system')

@section('content')

    <!-- ========================================
         Welcome Banner
    ========================================= -->

    <section class="admin-welcome">

        <div class="admin-welcome-content">

            <span class="admin-welcome-label">
                Library Management Portal
            </span>

            <h2>
                Welcome, {{ Auth::user()->name }}!
            </h2>

            <p>
                Manage your library knowledge, resources
                and user support system.
            </p>

            <div class="admin-welcome-date">

                <svg width="18" height="18"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                    <path d="M16 3v4M8 3v4M3 10h18"/>

                </svg>

                <span>
                    {{ now('Asia/Kuala_Lumpur')->format('l, d F Y') }}
                </span>

            </div>

        </div>

    </section>

    <!-- ========================================
         System Overview
    ========================================= -->

    <section class="admin-section">

        <div class="admin-section-heading">

            <h2>System Overview</h2>

            <p>View the latest statistics from your library system.</p>

        </div>

        <div class="admin-stats-grid">

            <!-- Total Users -->
            <div class="admin-stat-card">

                <div class="admin-stat-icon blue">

                    <svg width="24" height="24"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>

                    </svg>

                </div>

                <div class="admin-stat-info">

                    <span class="admin-stat-label">
                        Total Users
                    </span>

                    <h3>{{ number_format($totalUsers) }}</h3>

                    <p>Registered accounts</p>

                </div>

            </div>

            <!-- Total Students -->
            <div class="admin-stat-card">

                <div class="admin-stat-icon green">

                    <svg width="24" height="24"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M22 10 12 5 2 10l10 5 10-5Z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        <path d="M22 10v6"/>

                    </svg>

                </div>

                <div class="admin-stat-info">

                    <span class="admin-stat-label">
                        Total Students
                    </span>

                    <h3>{{ number_format($totalStudents) }}</h3>

                    <p>Registered student accounts</p>

                </div>

            </div>

            <!-- Administrators -->
            <div class="admin-stat-card">

                <div class="admin-stat-icon orange">

                    <svg width="24" height="24"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11"/>
                        <path d="m9 12 2 2 4-4"/>

                    </svg>

                </div>

                <div class="admin-stat-info">

                    <span class="admin-stat-label">
                        Administrators
                    </span>

                    <h3>{{ number_format($totalAdmins) }}</h3>

                    <p>Administrator accounts</p>

                </div>

            </div>

            <!-- Total FAQs -->
            <div class="admin-stat-card">

                <div class="admin-stat-icon purple">

                    <svg width="24" height="24"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <circle cx="12" cy="12" r="10"/>
                        <path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3"/>
                        <path d="M12 17h.01"/>

                    </svg>

                </div>

                <div class="admin-stat-info">

                    <span class="admin-stat-label">
                        Total FAQs
                    </span>

                    <h3>{{ number_format($totalFaqs) }}</h3>

                    <p>Library FAQ entries</p>

                </div>

            </div>

            <!-- E-Resources -->
            <div class="admin-stat-card">

                <div class="admin-stat-icon cyan">

                    <svg width="24" height="24"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M2 4h6a4 4 0 0 1 4 4v13a3 3 0 0 0-3-3H2z"/>
                        <path d="M22 4h-6a4 4 0 0 0-4 4v13a3 3 0 0 1 3-3h7z"/>

                    </svg>

                </div>

                <div class="admin-stat-info">

                    <span class="admin-stat-label">
                        E-Resources
                    </span>

                    <h3>{{ number_format($totalResources) }}</h3>

                    <p>Registered electronic resources</p>

                </div>

            </div>

            <!-- Resource Categories -->
            <div class="admin-stat-card">

                <div class="admin-stat-icon pink">

                    <svg width="24" height="24"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="m12 2 10 5-10 5L2 7l10-5Z"/>
                        <path d="m2 12 10 5 10-5"/>
                        <path d="m2 17 10 5 10-5"/>

                    </svg>

                </div>

                <div class="admin-stat-info">

                    <span class="admin-stat-label">
                        Categories
                    </span>

                    <h3>{{ number_format($totalCategories) }}</h3>

                    <p>E-Resource categories</p>

                </div>

            </div>

        </div>

    </section>

    <!-- ========================================
         Quick Actions
    ========================================= -->

    <section class="admin-panel">

        <div class="admin-panel-heading">

            <h2>Quick Actions</h2>

            <p>Quick access to library management functions.</p>

        </div>

        <div class="admin-quick-actions">

            <!-- Manage Knowledge -->
            <div class="admin-action-card disabled"
                 aria-disabled="true">

                <div class="admin-action-icon">

                    <svg width="24" height="24"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                        <path d="M9 10h6M12 7v6"/>

                    </svg>

                </div>

                <h3>Manage Knowledge</h3>

                <p>Add and update library knowledge.</p>

                <span class="admin-status-badge">
                    Coming Soon
                </span>

            </div>

            <!-- Upload Document -->
            <div class="admin-action-card disabled"
                 aria-disabled="true">

                <div class="admin-action-icon">

                    <svg width="24" height="24"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <path d="m17 8-5-5-5 5"/>
                        <path d="M12 3v12"/>

                    </svg>

                </div>

                <h3>Upload Document</h3>

                <p>Upload and process library documents.</p>

                <span class="admin-status-badge">
                    Coming Soon
                </span>

            </div>

            <!-- Review Questions -->
            <div class="admin-action-card disabled"
                 aria-disabled="true">

                <div class="admin-action-icon">

                    <svg width="24" height="24"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                        <path d="M9 9h6M9 13h4"/>

                    </svg>

                </div>

                <h3>Review Questions</h3>

                <p>Review unanswered chatbot questions.</p>

                <span class="admin-status-badge">
                    Coming Soon
                </span>

            </div>

            <!-- View Analytics -->
            <div class="admin-action-card disabled"
                 aria-disabled="true">

                <div class="admin-action-icon">

                    <svg width="24" height="24"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M3 3v18h18"/>
                        <path d="M8 16v-3M13 16V8M18 16V5"/>

                    </svg>

                </div>

                <h3>View Analytics</h3>

                <p>Monitor chatbot usage and performance.</p>

                <span class="admin-status-badge">
                    Coming Soon
                </span>

            </div>

        </div>

    </section>

    <!-- ========================================
         Management Modules
    ========================================= -->

    <section class="admin-panel">

        <div class="admin-panel-heading">

            <h2>Management Modules</h2>

            <p>Manage different components of the library system.</p>

        </div>

        @php
            $modules = [
                [
                    'name' => 'Knowledge Base Management',
                    'description' => 'Create, update and manage library knowledge entries.',
                ],
                [
                    'name' => 'Document Upload & Processing',
                    'description' => 'Upload and process documents for the knowledge base.',
                ],
                [
                    'name' => 'Unanswered Question Tracking',
                    'description' => 'Identify questions that the chatbot cannot answer.',
                ],
                [
                    'name' => 'Knowledge Review Reminder',
                    'description' => 'Review outdated knowledge and maintain accurate information.',
                ],
                [
                    'name' => 'Chatbot Analytics',
                    'description' => 'Monitor chatbot usage and response performance.',
                ],
                [
                    'name' => 'User Management',
                    'description' => 'View and manage registered user accounts.',
                ],
            ];
        @endphp

        <div class="admin-module-list">

            @foreach($modules as $module)

                <div class="admin-module-row">

                    <div class="admin-module-icon">

                        <svg width="22" height="22"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="14" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>

                        </svg>

                    </div>

                    <div class="admin-module-info">

                        <h3>{{ $module['name'] }}</h3>

                        <p>{{ $module['description'] }}</p>

                    </div>

                    <span class="admin-status-badge">
                        Coming Soon
                    </span>

                </div>

            @endforeach

        </div>

    </section>

    <!-- ========================================
         Recent Activity
    ========================================= -->

    <section class="admin-panel">

        <div class="admin-panel-heading">

            <h2>Recent Activity</h2>

            <p>Monitor recent administrative activities.</p>

        </div>

        <div class="admin-empty-state">

            <div class="admin-empty-icon">

                <svg width="42" height="42"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <rect x="8" y="3" width="8" height="4" rx="1"/>
                    <path d="M16 5h3a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h3"/>
                    <path d="M8 12h8M8 16h8"/>

                </svg>

            </div>

            <h3>Activity tracking is not available yet.</h3>

            <p>
                System activities will appear here
                once activity tracking is implemented.
            </p>

        </div>

    </section>

@endsection
