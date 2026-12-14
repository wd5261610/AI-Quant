<!-- App Sidebar -->
<div class="modal fade panelbox panelbox-left" id="sidebarPanel" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body p-0">
                <!-- profile box -->
                <div class="profileBox pt-2 pb-2">
                    <div class="image-wrapper">
                        <ion-icon name="person-circle" style="height: 40px; width: 40px;"></ion-icon>
                    </div>
                    <div class="in">
                        <strong  style="color: white;">XTRADE</strong>
                         @auth
                         <div class="text-muted">{{ __('Referral ID') }}: {{ Auth::user()->username }}</div>
                         @endauth
                    </div>
                    <a href="#" class="btn btn-link btn-icon sidebar-close" data-bs-dismiss="modal">
                        <ion-icon name="close-outline"></ion-icon>
                    </a>
                </div>
                <!-- * profile box -->
                
                 @auth
                <!-- balance -->
                <div class="sidebar-balance">
                    <div class="listview-title">{{ __('Balance') }}</div>
                    <div class="in">
                        <h1 class="amount">{{ @$general->currency_sym }} {{ showAmount(@$user->balance) }}</h1>
                    </div>
                </div>
                <!-- * balance -->
                @endauth

               

                <!-- menu -->
                <div class="listview-title mt-1">{{ __('Menu') }}</div>
                <ul class="listview flush transparent no-line image-listview">
                    <li>
                        <a href="{{route('user.dashboard')}}" class="item">
                            <div class="icon-box bg-primary">
                                <ion-icon name="pie-chart-outline"></ion-icon>
                            </div>
                            <div class="in">
                                {{ __('Dashboard') }}
                                <span class="badge badge-danger">1</span>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="" class="item">
                            <div class="icon-box bg-primary">
                                <ion-icon name="document-text-outline"></ion-icon>
                            </div>
                            <div class="in">
                                {{ __('Pages') }}
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="" class="item">
                            <div class="icon-box bg-primary">
                                <ion-icon name="apps-outline"></ion-icon>
                            </div>
                            <div class="in">
                                {{ __('Components') }}
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="" class="item">
                            <div class="icon-box bg-primary">
                                <ion-icon name="card-outline"></ion-icon>
                            </div>
                            <div class="in">
                                {{ __('My Cards') }}
                            </div>
                        </a>
                    </li>
                </ul>
                <!-- * menu -->

                <!-- others -->
                <div class="listview-title mt-1">{{ __('Others') }}</div>
                <ul class="listview flush transparent no-line image-listview">
                    <li>
                        <a href="" class="item">
                            <div class="icon-box bg-primary">
                                <ion-icon name="settings-outline"></ion-icon>
                            </div>
                            <div class="in">
                                {{ __('Settings') }}
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="" class="item">
                            <div class="icon-box bg-primary">
                                <ion-icon name="chatbubble-outline"></ion-icon>
                            </div>
                            <div class="in">
                                {{ __('Support') }}
                            </div>
                        </a>
                    </li>
                    
                    @auth
                    <li>
                        <a href="{{route('user.logout')}}" class="item">
                            <div class="icon-box bg-primary">
                                <ion-icon name="log-out-outline"></ion-icon>
                            </div>
                            <div class="in">
                                {{ __('Logout') }}
                            </div>
                        </a>
                    </li>
                     @endauth

                </ul>
                <!-- * others -->


            </div>
        </div>
    </div>
</div>
<!-- * App Sidebar -->
