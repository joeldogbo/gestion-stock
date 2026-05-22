@extends('layouts.app')
@section('title', 'Catégories')
@section('page-title', 'Catégories')

@section('content')

    {{-- HEADER --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 28px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 style="color: #000000; font-size: 1.75rem; font-weight: 700; margin-bottom: 6px;">Catégories</h1>
            <p style="color: #4a4a4a; margin: 0;">
                <i class="fas fa-folder-tree" style="color: #00AEEF; margin-right: 6px;"></i>
                {{ $categories->count() }} catégorie(s) — {{ $categories->sum('equipements_count') }} équipement(s) total
            </p>
        </div>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('categories.create') }}"
               style="background: #00AEEF; border: none; border-radius: 12px; padding: 10px 24px; color: white; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s ease;">
                <i class="fas fa-plus-circle"></i> Nouvelle catégorie
            </a>
        @endif
    </div>

    {{-- GRID CATÉGORIES --}}
    @if($categories->isEmpty())
        <div style="text-align: center; padding: 80px 20px;">
            <i class="fas fa-folder-open" style="font-size: 56px; color: #e9ecef; margin-bottom: 16px; display: block;"></i>
            <p style="color: #4a4a4a; font-size: 1rem;">Aucune catégorie enregistrée.</p>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('categories.create') }}" style="color: #00AEEF; font-weight: 600; text-decoration: none;">
                    <i class="fas fa-plus-circle"></i> Créer la première catégorie
                </a>
            @endif
        </div>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
            @foreach($categories as $cat)
                <div style="background: #FFFFFF; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); overflow: hidden; transition: transform 0.2s ease, box-shadow 0.2s ease;"
                     onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 24px rgba(0,0,0,0.10)'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(0,0,0,0.05)'">

                    {{-- BANDE COULEUR --}}
                    <div style="height: 6px; background: {{ $cat->color ?? '#00AEEF' }};"></div>

                    <div style="padding: 20px 22px;">
                        {{-- ICONE + NOM --}}
                        <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 14px;">
                            <div style="width: 52px; height: 52px; border-radius: 16px; background: {{ $cat->color ?? '#00AEEF' }}22; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; flex-shrink: 0;">
                                {{ $cat->icon ?? '📦' }}
                            </div>
                            <div>
                                <h3 style="font-size: 1rem; font-weight: 700; color: #000000; margin: 0 0 4px;">{{ $cat->name }}</h3>
                                @if($cat->description)
                                    <p style="font-size: 0.78rem; color: #4a4a4a; margin: 0; line-height: 1.4;">{{ Str::limit($cat->description, 60) }}</p>
                                @endif
                            </div>
                        </div>

                        {{-- STATS --}}
                        <div style="display: flex; gap: 10px; margin-bottom: 16px;">
                            <div style="flex: 1; background: #f8fafc; border-radius: 12px; padding: 10px 14px; text-align: center;">
                                <div style="font-size: 1.3rem; font-weight: 700; color: {{ $cat->color ?? '#00AEEF' }};">
                                    {{ $cat->equipements_count }}
                                </div>
                                <div style="font-size: 0.7rem; color: #4a4a4a; margin-top: 2px;">Équipement(s)</div>
                            </div>
                            <div style="flex: 1; background: #f8fafc; border-radius: 12px; padding: 10px 14px; text-align: center;">
                                <div style="font-size: 0.85rem; font-weight: 700; color: #000000;">
                                    {{ number_format($cat->total_stock_value, 0, ',', ' ') }}
                                </div>
                                <div style="font-size: 0.7rem; color: #4a4a4a; margin-top: 2px;">FCFA stock</div>
                            </div>
                        </div>

                        {{-- ACTIONS --}}
                        @if(auth()->user()->isAdmin())
                            <div style="display: flex; gap: 8px;">
                                <a href="{{ route('categories.edit', $cat) }}"
                                   style="flex: 1; text-align: center; background: white; border: 1.5px solid #e9ecef; border-radius: 10px; padding: 7px 12px; color: #4a4a4a; font-size: 0.78rem; font-weight: 500; text-decoration: none; transition: all 0.2s ease;"
                                   onmouseover="this.style.borderColor='#00AEEF';this.style.color='#00AEEF'"
                                   onmouseout="this.style.borderColor='#e9ecef';this.style.color='#4a4a4a'">
                                    <i class="fas fa-edit"></i> Éditer
                                </a>

                                @if($cat->equipements_count == 0)
                                    <form method="POST" action="{{ route('categories.destroy', $cat) }}"
                                          onsubmit="return confirm('Supprimer la catégorie « {{ $cat->name }} » ?')"
                                          style="flex: 1;">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                style="width: 100%; background: white; border: 1.5px solid #dc3545; border-radius: 10px; padding: 7px 12px; color: #dc3545; font-size: 0.78rem; font-weight: 500; cursor: pointer; transition: all 0.2s ease;"
                                                onmouseover="this.style.background='#dc3545';this.style.color='white'"
                                                onmouseout="this.style.background='white';this.style.color='#dc3545'">
                                            <i class="fas fa-trash-alt"></i> Supprimer
                                        </button>
                                    </form>
                                @else
                                    <span style="flex: 1; text-align: center; background: #f8fafc; border: 1.5px solid #e9ecef; border-radius: 10px; padding: 7px 12px; color: #adb5bd; font-size: 0.78rem;"
                                          title="Impossible de supprimer : contient des équipements">
                                        <i class="fas fa-lock"></i> Verrouillé
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

@endsection
