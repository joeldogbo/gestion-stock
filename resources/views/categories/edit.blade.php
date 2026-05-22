@extends('layouts.app')
@section('title', 'Modifier — ' . $category->name)
@section('page-title', 'Modifier la catégorie')

@section('content')

    <div style="max-width: 680px; margin: 0 auto;">

        {{-- HEADER --}}
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <div>
                <h1 style="font-size: 1.5rem; font-weight: 700; color: #000000; margin: 0 0 4px;">
                    {{ $category->icon }} Modifier « {{ $category->name }} »
                </h1>
                <p style="color: #4a4a4a; margin: 0; font-size: 0.85rem;">
                    {{ $category->equipements_count }} équipement(s) dans cette catégorie
                </p>
            </div>
            <a href="{{ route('categories.index') }}"
               style="background: white; border: 1.5px solid #e9ecef; border-radius: 10px; padding: 8px 16px; color: #4a4a4a; font-size: 0.85rem; text-decoration: none; transition: all 0.2s ease;"
               onmouseover="this.style.borderColor='#00AEEF';this.style.color='#00AEEF'"
               onmouseout="this.style.borderColor='#e9ecef';this.style.color='#4a4a4a'">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>

        <form method="POST" action="{{ route('categories.update', $category) }}">
            @csrf @method('PUT')

            <div style="background: #FFFFFF; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); padding: 28px 32px;">

                {{-- APERÇU --}}
                <div id="preview"
                     style="display: flex; align-items: center; gap: 14px; background: #f8fafc; border-radius: 16px; padding: 16px 20px; margin-bottom: 28px; border: 2px dashed {{ $category->color ?? '#00AEEF' }}; transition: all 0.3s ease;">
                    <div id="preview-icon"
                         style="width: 52px; height: 52px; border-radius: 16px; background: {{ $category->color ?? '#00AEEF' }}22; display: flex; align-items: center; justify-content: center; font-size: 1.6rem;">
                        {{ $category->icon ?? '📦' }}
                    </div>
                    <div>
                        <div id="preview-name" style="font-weight: 700; color: #000000; font-size: 1rem;">{{ $category->name }}</div>
                        <div id="preview-desc" style="font-size: 0.78rem; color: #4a4a4a; margin-top: 2px;">{{ $category->description ?? 'Aucune description' }}</div>
                    </div>
                </div>

                {{-- NOM --}}
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; color: #333333; margin-bottom: 8px; font-size: 0.88rem;">
                        Nom de la catégorie <span style="color:#dc3545;">*</span>
                    </label>
                    <input type="text" name="name" id="field-name"
                           value="{{ old('name', $category->name) }}"
                           style="width: 100%; border: 1.5px solid {{ $errors->has('name') ? '#dc3545' : '#e9ecef' }}; border-radius: 12px; padding: 12px 16px; font-size: 0.88rem; outline: none; transition: border-color 0.2s ease;"
                           onfocus="this.style.borderColor='#00AEEF'" onblur="this.style.borderColor='{{ $errors->has('name') ? '#dc3545' : '#e9ecef' }}'"
                           oninput="document.getElementById('preview-name').textContent=this.value||'Nom de la catégorie'"
                           required>
                    @error('name')
                        <p style="color: #dc3545; font-size: 0.78rem; margin-top: 6px;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- DESCRIPTION --}}
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-weight: 600; color: #333333; margin-bottom: 8px; font-size: 0.88rem;">Description</label>
                    <textarea name="description" id="field-desc" rows="3"
                              style="width: 100%; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 16px; font-size: 0.88rem; resize: vertical; outline: none; transition: border-color 0.2s ease;"
                              onfocus="this.style.borderColor='#00AEEF'" onblur="this.style.borderColor='#e9ecef'"
                              oninput="document.getElementById('preview-desc').textContent=this.value||'Aucune description'">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <p style="color: #dc3545; font-size: 0.78rem; margin-top: 6px;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                    @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">

                    {{-- ICÔNE --}}
                    <div>
                        <label style="display: block; font-weight: 600; color: #333333; margin-bottom: 8px; font-size: 0.88rem;">
                            Icône emoji <span style="color:#dc3545;">*</span>
                        </label>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 10px;">
                            @foreach(['🌐','🧵','📡','🛠️','🔋','💻','📦','🖥️','🔌','📶','⚙️','🗄️'] as $emoji)
                                <button type="button"
                                        onclick="selectIcon('{{ $emoji }}')"
                                        style="width: 38px; height: 38px; border-radius: 10px; border: 2px solid {{ old('icon', $category->icon) === $emoji ? '#00AEEF' : '#e9ecef' }}; background: {{ old('icon', $category->icon) === $emoji ? '#f0faff' : 'white' }}; font-size: 1.2rem; cursor: pointer; transition: all 0.2s ease; display: flex; align-items: center; justify-content: center;"
                                        onmouseover="this.style.borderColor='#00AEEF';this.style.background='#f0faff'"
                                        onmouseout="if(document.getElementById('field-icon').value!='{{ $emoji }}'){this.style.borderColor='#e9ecef';this.style.background='white'}">
                                    {{ $emoji }}
                                </button>
                            @endforeach
                        </div>
                        <input type="text" name="icon" id="field-icon"
                               value="{{ old('icon', $category->icon) }}"
                               style="width: 100%; border: 1.5px solid {{ $errors->has('icon') ? '#dc3545' : '#e9ecef' }}; border-radius: 12px; padding: 10px 14px; font-size: 1.1rem; outline: none;"
                               oninput="document.getElementById('preview-icon').textContent=this.value||'📦'" required>
                        @error('icon')
                            <p style="color: #dc3545; font-size: 0.78rem; margin-top: 6px;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    {{-- COULEUR --}}
                    <div>
                        <label style="display: block; font-weight: 600; color: #333333; margin-bottom: 8px; font-size: 0.88rem;">
                            Couleur <span style="color:#dc3545;">*</span>
                        </label>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 10px;">
                            @foreach(['#185FA5','#1D9E75','#7F77DD','#D85A30','#BA7517','#00AEEF','#FF6A00','#6c757d','#28a745','#dc3545'] as $col)
                                <button type="button"
                                        onclick="selectColor('{{ $col }}')"
                                        style="width: 28px; height: 28px; border-radius: 8px; background: {{ $col }}; border: {{ old('color', $category->color) === $col ? '3px solid #000' : '2px solid transparent' }}; cursor: pointer; transition: all 0.2s ease;"
                                        onmouseover="this.style.transform='scale(1.2)'"
                                        onmouseout="this.style.transform='scale(1)'">
                                </button>
                            @endforeach
                        </div>
                        <input type="text" name="color" id="field-color"
                               value="{{ old('color', $category->color) }}"
                               style="width: 100%; border: 1.5px solid {{ $errors->has('color') ? '#dc3545' : '#e9ecef' }}; border-radius: 12px; padding: 10px 14px; font-size: 0.88rem; outline: none;"
                               oninput="updatePreviewColor(this.value)" required>
                        @error('color')
                            <p style="color: #dc3545; font-size: 0.78rem; margin-top: 6px;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- BOUTONS --}}
                <div style="display: flex; gap: 12px; padding-top: 8px; border-top: 1px solid #f0f0f0;">
                    <button type="submit"
                            style="background: #00AEEF; border: none; border-radius: 12px; padding: 12px 28px; font-weight: 600; color: white; cursor: pointer; transition: all 0.2s ease; font-size: 0.9rem;"
                            onmouseover="this.style.background='#0095d4';this.style.transform='translateY(-1px)'"
                            onmouseout="this.style.background='#00AEEF';this.style.transform='translateY(0)'">
                        <i class="fas fa-save" style="margin-right: 6px;"></i> Enregistrer les modifications
                    </button>
                    <a href="{{ route('categories.index') }}"
                       style="background: white; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 24px; font-weight: 500; color: #4a4a4a; text-decoration: none; font-size: 0.9rem; transition: all 0.2s ease;"
                       onmouseover="this.style.borderColor='#adb5bd'" onmouseout="this.style.borderColor='#e9ecef'">
                        Annuler
                    </a>
                </div>

            </div>
        </form>

        {{-- LISTE DES ÉQUIPEMENTS DANS CETTE CATÉGORIE --}}
        @if($category->equipements->count() > 0)
            <div style="margin-top: 24px; background: #FFFFFF; border-radius: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); padding: 24px 28px;">
                <h2 style="font-size: 1rem; font-weight: 700; color: #000000; margin-bottom: 16px;">
                    <i class="fas fa-boxes" style="color: #00AEEF; margin-right: 8px;"></i>
                    Équipements dans cette catégorie ({{ $category->equipements->count() }})
                </h2>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    @foreach($category->equipements->take(8) as $eq)
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 14px; background: #f8fafc; border-radius: 10px;">
                            <div>
                                <span style="font-weight: 600; color: #000000; font-size: 0.88rem;">{{ $eq->name }}</span>
                                <span style="color: #4a4a4a; font-size: 0.75rem; margin-left: 8px;">{{ $eq->reference }}</span>
                            </div>
                            <span style="font-size: 0.78rem; padding: 3px 10px; border-radius: 20px;
                                background: {{ $eq->current_stock == 0 ? '#FFF5F5' : ($eq->current_stock <= $eq->alert_threshold ? '#FFF8F0' : '#E8F6EF') }};
                                color: {{ $eq->current_stock == 0 ? '#dc3545' : ($eq->current_stock <= $eq->alert_threshold ? '#FF6A00' : '#1e6f3f') }};">
                                {{ $eq->current_stock }} {{ $eq->unit }}
                            </span>
                        </div>
                    @endforeach
                    @if($category->equipements->count() > 8)
                        <p style="text-align: center; color: #4a4a4a; font-size: 0.8rem; margin-top: 8px;">
                            + {{ $category->equipements->count() - 8 }} autre(s) équipement(s)
                        </p>
                    @endif
                </div>
            </div>
        @endif

    </div>

@endsection

@push('scripts')
<script>
    function selectIcon(emoji) {
        document.getElementById('field-icon').value = emoji;
        document.getElementById('preview-icon').textContent = emoji;
    }

    function selectColor(color) {
        document.getElementById('field-color').value = color;
        updatePreviewColor(color);
    }

    function updatePreviewColor(color) {
        const icon = document.getElementById('preview-icon');
        icon.style.background = color + '22';
        const preview = document.getElementById('preview');
        preview.style.borderColor = color;
    }
</script>
@endpush
