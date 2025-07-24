<div class="sidebar">
  <ul>
    <li class="@if (Request::routeIs('new-dashboard')) {{'active'}} @endif">
      <a href="{{ route('new-dashboard') }}">
        <span class="menu-icon"><img src="{{ asset('assets/img/icon-home.svg') }}" alt="Icon Dashboard" /></span>
        Dashboard
      </a>
    </li>
    <li class="{{ Request::routeIs('profile.main') ? 'active' : '' }}">
      <a href="{{route('profile.main')}}">
        <span class="menu-icon"><img src="{{ asset('assets/img/icon-user.svg') }}" alt="Icon My Profile" /></span>
        My Profile
      </a>
    </li>
    @if (auth()->user()->is_agent() || auth()->user()->is_landlord())
      <li class="@if(Request::routeIs('new-dashboard.property.list') || Request::routeIs('new-dashboard.property.create') || Request::routeIs('new-dashboard.property.edit') )
            active
        @endif">
        <a href="{{route('new-dashboard.property.list')}}">
          <span class="menu-icon"><img src="{{ asset('assets/img/icon-list.svg') }}" alt="Icon My Profile" /></span>
          My Property List
        </a>
      </li>
    @endif
    @if (!auth()->user()->is_saveuser())    
      <li class="@if (Request::is('new-dashboard/leads')) {{'active'}} @endif">
          <a href="{{ route('new-dashboard.leads.list') }}">
              <span class="menu-icon"><img src="{{ asset('assets/img/icon-leads.svg') }}" alt="Icon Leads" /></span>
              Leads
          </a>
      </li>
    @endif
    <li>
      <a href="#" class="menu-toggle">
        <span class="menu-icon"><img src="{{ asset('assets/img/icon-heart.svg') }}"
            alt="Icon Favorites" /></span>
        Favorites
      </a>
      <ul class="submenu">
        <li class="@if (Request::routeIs('new-dashboard.favorite.properties')) {{'active'}} @endif">
          <a href="{{ route('new-dashboard.favorite.properties') }}">
            <span class="menu-icon"><img src="{{ asset('assets/img/icon-properties.svg') }}"
                alt="Icon Properties" /></span>
            Properties
          </a>
        </li>
        <li class="@if (Request::routeIs('new-dashboard.favorite.professionals')) {{'active'}} @endif">
          <a href="{{ route('new-dashboard.favorite.professionals') }}">
            <span class="menu-icon"><img src="{{ asset('assets/img/icon-professionals.svg') }}"
                alt="Icon Professionals" /></span>
            Professionals
          </a>
        </li>
        <li class="@if (Request::routeIs('new-dashboard.favorite.agents')) {{'active'}} @endif">
          <a href="{{ route('new-dashboard.favorite.agents') }}">
            <span class="menu-icon"><img src="{{ asset('assets/img/icon-agents.svg') }}"
                alt="Icon Agents" /></span>
            Agents
          </a>
        </li>
      </ul>
    </li>
    <li>
      <a href="{{ route('search.results') }}" target="_blank">
        <span class="menu-icon">
          <img src="{{ asset('assets/img/icon-add-search.svg') }}"
            alt="Icon Add New Search to be Saved" /></span>
        Add New Search to be Saved
      </a>
    </li>
    <li>
      <a href="{{route('new-dashboard.property.saved-searches')}}">
        <span class="menu-icon"><img src="{{ asset('assets/img/icon-bookmark.svg') }}"
            alt="Icon Saved Searches" /></span>
        Saved
        Searches
      </a>
    </li>
    <li>
      <a href="{{ route('new-dashboard.shared.properties') }}">
        <span class="menu-icon"><img src="{{ asset('assets/img/icon-shared-properties.svg') }}"
            alt="Icon Shared Properties" /></span>
        Shared Properties
      </a>
    </li>

    <li class="@if (Request::routeIs('new-dashboard.change-passwords')) active @endif">
      <a href="{{ route('new-dashboard.change-passwords') }}">
          <span class="menu-icon">
              <img src="{{ asset('assets/img/icon-change-password.svg') }}" alt="Icon Change Password" />
          </span>
          Change Password
      </a>
    </li>

    @php
      $user = Auth::user();
    @endphp

    @if ($user && in_array($user->email, ['admin.lenoxproperty@yopmail.com', 'admin.lenox@yopmail.com']))
      <li>
          <a href="{{ route('properties.bulk-upload.form') }}">
              <span class="menu-icon">
                  <img src="{{ asset('assets/img/icon-bulk-upload.svg') }}" alt="Icon" />
              </span>
              Bulk Upload
          </a>
      </li>
    @endif

    <li>
      <a href="{{ route('dashboard.logout') }}">
        <span class="menu-icon"><img src="{{ asset('assets/img/icon-log-out.svg') }}"
            alt="Icon Logout" /></span>
        Logout
      </a>
    </li>
  </ul>
</div>