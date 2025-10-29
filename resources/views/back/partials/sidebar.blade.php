<div class="vertical-menu">
@php
    // Pour déterminer le préfixe de la route en fonction du type d'utilisateur connecté
    $routePrefix = Auth::guard('web')->check() ? 'personnel' : 'utilisateur';
@endphp
                <div data-simplebar class="h-100">

                    <!--- Sidemenu -->
                    <div id="sidebar-menu">
                        <!-- Left Menu Start -->
                        <ul class="metismenu list-unstyled" id="side-menu">
                            <li class="menu-title" key="t-menu">MENU</li>
 @can('admin-access')
                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="bx bx-home-circle"></i>
                                    <span key="t-dashboards">DASHBOARD</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="{{route('dashboard')}}" key="t-default">ACCUEIL</a></li>
                                  
                                </ul>
                            </li>

                
                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="bx bx-list-check"></i>
                                    <span key="t-tasks">ADMINISTRATION</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="tasks-list.html" key="t-task-list">Not defined</a></li>
                                    <li><a href="tasks-kanban.html" key="t-kanban-board">Not defined</a></li>
                                    <li><a href="tasks-create.html" key="t-create-task">Not denifed</a></li>
                                </ul>
                            </li>
                        @endcan
                        <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="bx bxs-group me-2"></i>
                                    <span key="t-dashboards">ENFANT</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                <li><a href="{{route($routePrefix.'.children.create')}}" key="t-blog">Ajouter</a></li>
                                <li><a href="{{route($routePrefix.'.children.index')}}" key="t-view">Liste</a></li>
                                </ul>
                            </li>
                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="bx bxs-user-detail"></i>
                                    <span key="t-dashboards">RENDEZ-VOUS</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="{{route($routePrefix.'.appointment.index')}}" key="t-tui-calendar">Rendez-vous</a></li>
                                    <li><a href="{{route($routePrefix.'.appointment.create')}}" key="t-full-calendar">Prendre </a></li>
                                   
                                </ul>
                            </li>
                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="bx bx-message-dots"></i>
                                    <span key="t-dashboards">MESSAGERIE</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    
                                    <li><a href="{{ route('notifications.index') }}" key="t-full-calendar">Mes messages </a></li>
                                   
                                </ul>
                            </li>

                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="bx bx-id-card"></i>
                                    <span key="t-dashboards">PRE-CONSULTATION</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                <li><a href="{{route($routePrefix.'.consultation.create')}}" key="t-jobs">Ajouter</a></li>
                                <li><a href="{{route($routePrefix.'.consultation.index')}}" key="t-view">Liste</a></li>
                                </ul>
                            </li>

                    @can('admin-access')
                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="bx bxs-user"></i>
                                <span key="t-dashboards">TUTEUR</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                            <li><a href="{{route($routePrefix.'.guardian.create')}}" key="t-jobs">Ajouter</a></li>
                            <li><a href="{{route($routePrefix.'.guardian.index')}}" key="t-view">Liste</a></li>
                            </ul>
                        </li>
                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="bx bxs-user-plus"></i>
                                <span key="t-invoices">UTILISATEURS</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="false">
                            <li><a href="{{ route('user.index') }}" key="t-blog">Utilisateur</a></li>
                                <li><a href="{{ route('user.create') }}" key="t-jobs">Ajouter</a></li>
                                
                            </ul>
                        </li>
                    @endcan
                    


                        </ul>
                    </div>
                    <!-- Sidebar -->
                </div>
            </div>