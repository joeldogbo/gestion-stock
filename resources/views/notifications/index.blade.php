@extends('layouts.app')
@section('title', 'Notifications')
@section('page-title', 'Journal d\'activité')

@section('content')

    {{-- HEADER --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 style="font-size: 1.75rem; font-weight: 700; color: #000000; margin: 0 0 6px;">
                <i class="fas fa-bell" style="color: #00AEEF; margin-right: 10px;"></i>Journal d'activité
            </h1>
            <p style="color: #4a4a4a; margin: 0; font-size: 0.88rem;">
                @if(auth()->user()->isAdmin())
                    Toutes les actions de l'équipe
                @elseif(auth()->user()->isSuperviseur())
                    Vos actions + celles des commerciaux
                @else
                    Vos propres actions
                @endif
            </p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            {{-- Filtre --}}
            <a href="{{ route('notifications.index', ['filter' => 'all']) }}"
               style="padding: 8px 16px; border-radius: 10px; font-size: 0.82rem; font-weight: 500; text-decoration: none; border: 1.5px solid {{ $filter !== 'unread' ? '#00AEEF' : '#e9ecef' }}; background: {{ $filter !== 'unread' ? '#00AEEF' : 'white' }}; color: {{ $filter !== 'unread' ? 'white' : '#4a4a4a' }}; transition: all 0.2s;">
                Toutes
            </a>
            <a href="{{ route('notifications.index', ['filter' => 'unread']) }}"
               style="padding: 8px 16px; border-radius: 10px; font-size: 0.82rem; font-weight: 500; text-decoration: none; border: 1.5px solid {{ $filter === 'unread' ? '#FF6A00' : '#e9ecef' }}; background: {{ $filter === 'unread' ? '#FF6A00' : 'white' }}; color: {{ $filter === 'unread' ? 'white' : '#4a4a4a' }}; transition: all 0.2s;">
                Non lues
            </a>
        </div>
    </div>

    {{-- LISTE --}}
    @if($logs->isEmpty())
        <div style="text-align: center; padding: 80px 20px; background: #fff; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
            <i class="fas fa-bell-slash" style="font-size: 56px; color: #e9ecef; margin-bottom: 16px; display: block;"></i>
            <p style="color: #4a4a4a; font-size: 1rem; margin: 0;">Aucune notification pour le moment.</p>
        </div>
    @else
        <div style="display: flex; flex-direction: column; gap: 10px;">
            @foreach($logs as $log)
                <div style="background: #FFFFFF; border-radius: 16px; box-shadow: 0 2px 6px rgba(0,0,0,0.04); padding: 16px 20px; display: flex; align-items: flex-start; gap: 16px; border-left: 4px solid {{ $log->action_color }}; transition: box-shadow 0.2s;"
                     onmouseover="this.style.boxShadow='0 6px 18px rgba(0,0,0,0.08)'"
                     onmouseout="this.style.boxShadow='0 2px 6px rgba(0,0,0,0.04)'">

                    {{-- Icône action --}}
                    <div style="width: 44px; height: 44px; border-radius: 14px; background: {{ $log->action_color }}18; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="{{ $log->action_icon }}" style="color: {{ $log->action_color }}; font-size: 1.1rem;"></i>
                    </div>

                    {{-- Contenu --}}
                    <div style="flex: 1; min-width: 0;">
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 4px;">
                            <span style="font-size: 0.72rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: {{ $log->action_color }};">
                                <i class="{{ $log->model_icon }}"></i> {{ $log->model_type }}
                            </span>
                            <span style="font-size: 0.72rem; background: {{ $log->action_color }}18; color: {{ $log->action_color }}; padding: 2px 8px; border-radius: 20px; font-weight: 600;">
                                {{ ucfirst($log->action) }}
                            </span>
                            @if(!$log->is_read)
                                <span style="width: 8px; height: 8px; background: #FF6A00; border-radius: 50%; display: inline-block;" title="Non lu"></span>
                            @endif
                        </div>
                        <p style="font-size: 0.88rem; color: #000000; font-weight: 500; margin: 0 0 4px;">{{ $log->model_name }}</p>
                        <p style="font-size: 0.82rem; color: #4a4a4a; margin: 0;">{{ $log->description }}</p>
                    </div>

                    {{-- Meta : qui + quand --}}
                    <div style="text-align: right; flex-shrink: 0; min-width: 140px;">
                        <div style="font-size: 0.78rem; font-weight: 600; color: #000000;">
                            <i class="fas fa-user-circle" style="color: #00AEEF;"></i>
                            {{ $log->user->name ?? 'Système' }}
                        </div>
                        <div style="font-size: 0.72rem; color: #4a4a4a; margin-top: 2px;">
                            <i class="far fa-clock"></i>
                            {{ $log->created_at->diffForHumans() }}
                        </div>
                        <div style="font-size: 0.68rem; color: #adb5bd; margin-top: 2px;">
                            {{ $log->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- PAGINATION --}}
        @if($logs->hasPages())
            <div style="margin-top: 20px;">
                {{ $logs->links() }}
            </div>
        @endif
    @endif

@endsection
