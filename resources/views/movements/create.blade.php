@extends('layouts.app')
@section('title', 'Nouveau mouvement')
@section('page-title', 'Enregistrer un mouvement')

@section('content')
<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h1 style="color: #000000; font-size: 1.75rem; font-weight: 700; margin-bottom: 6px;">Enregistrer un mouvement</h1>
        <p style="color: #4a4a4a; margin: 0;">Entrée, sortie ou ajustement de stock</p>
    </div>
    <a href="{{ route('movements.index') }}" style="background: white; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 10px 20px; color: #4a4a4a; text-decoration: none; font-weight: 500; transition: all 0.2s ease;">
        <i class="fas fa-arrow-left" style="margin-right: 6px;"></i> Retour
    </a>
</div>

<div style="max-width: 680px;">
    <form method="POST" action="{{ route('movements.store') }}">
        @csrf
        <div style="background: #FFFFFF; border-radius: 24px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); overflow: hidden;">
            <div style="padding: 20px 24px; border-bottom: 1px solid #e9ecef; background: #FFFFFF;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-exchange-alt" style="color: #00AEEF; font-size: 1.2rem;"></i>
                    <div style="font-weight: 600; color: #000000;">Détails du mouvement</div>
                </div>
            </div>
            <div style="padding: 28px 24px;">

                {{-- Type --}}
                <div style="margin-bottom: 24px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333333;">Type de mouvement *</label>
                    <div style="display: flex; gap: 8px; width: 100%;">
                        <button type="button" 
                                class="toggle-btn {{ old('type', $type) == 'in' ? 'active' : '' }}" 
                                onclick="setType('in')" 
                                style="flex: 1; padding: 10px 16px; border-radius: 12px; font-weight: 600; transition: all 0.2s ease; cursor: pointer; border: 1.5px solid #e9ecef; background: white; {{ old('type', $type) == 'in' ? 'background: #00AEEF; color: white; border-color: #00AEEF;' : 'color: #4a4a4a;' }}">
                            <i class="fas fa-arrow-down" style="margin-right: 6px;"></i> Entrée
                        </button>
                        <button type="button" 
                                class="toggle-btn {{ old('type', $type) == 'out' ? 'active' : '' }}" 
                                onclick="setType('out')" 
                                style="flex: 1; padding: 10px 16px; border-radius: 12px; font-weight: 600; transition: all 0.2s ease; cursor: pointer; border: 1.5px solid #e9ecef; background: white; {{ old('type', $type) == 'out' ? 'background: #FF6A00; color: white; border-color: #FF6A00;' : 'color: #4a4a4a;' }}">
                            <i class="fas fa-arrow-up" style="margin-right: 6px;"></i> Sortie
                        </button>
                        <button type="button" 
                                class="toggle-btn {{ old('type') == 'adjustment' ? 'active' : '' }}" 
                                onclick="setType('adjustment')" 
                                style="flex: 1; padding: 10px 16px; border-radius: 12px; font-weight: 600; transition: all 0.2s ease; cursor: pointer; border: 1.5px solid #e9ecef; background: white; {{ old('type') == 'adjustment' ? 'background: #4a4a4a; color: white; border-color: #4a4a4a;' : 'color: #4a4a4a;' }}">
                            <i class="fas fa-sliders-h" style="margin-right: 6px;"></i> Ajustement
                        </button>
                    </div>
                    <input type="hidden" name="type" id="type-input" value="{{ old('type', $type ?? 'in') }}">
                    @error('type')<div style="color: #dc3545; font-size: 0.8rem; margin-top: 6px;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                </div>

                {{-- Produit --}}
                <div style="margin-bottom: 24px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333333;">Produit *</label>
                    <select name="equipment_id" id="product-select" required onchange="updateStockInfo()" 
                            style="width: 100%; padding: 12px 14px; border: 1.5px solid #e9ecef; border-radius: 12px; font-size: 0.95rem; transition: all 0.2s ease; background: white;">
                        <option value="">-- Sélectionner un produit --</option>
                        @foreach($products as $p)
                        <option value="{{ $p->id }}"
                            data-stock="{{ $p->current_stock }}"
                            data-unit="{{ $p->unit }}"
                            data-threshold="{{ $p->alert_threshold }}"
                            {{ old('equipment_id', $product?->id) == $p->id ? 'selected' : '' }}>
                            {{ $p->name }} — stock : {{ $p->current_stock }} {{ $p->unit }}
                        </option>
                        @endforeach
                    </select>
                    @error('equipment_id')<div style="color: #dc3545; font-size: 0.8rem; margin-top: 6px;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror

                    <div id="stock-info" style="display: none; margin-top: 12px; background: #FFF8F0; border-left: 4px solid #FF6A00; border-radius: 12px; padding: 12px 16px; font-size: 0.85rem;">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                            <i class="fas fa-boxes" style="color: #FF6A00;"></i>
                            <strong style="color: #333333;">Stock actuel :</strong>
                            <strong id="stock-current" style="color: #00AEEF;">—</strong>
                            <span id="stock-unit" style="color: #4a4a4a;"></span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <i class="fas fa-exclamation-triangle" style="color: #FF6A00;"></i>
                            <strong style="color: #333333;">Seuil d'alerte :</strong>
                            <span id="stock-threshold" style="color: #FF6A00; font-weight: 500;">—</span>
                        </div>
                    </div>
                </div>

                {{-- Quantité --}}
                <div style="margin-bottom: 24px;">
                    <label id="qty-label" style="display: block; margin-bottom: 8px; font-weight: 600; color: #333333;">Quantité *</label>
                    <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" required
                           style="width: 100%; padding: 12px 14px; border: 1.5px solid #e9ecef; border-radius: 12px; font-size: 0.95rem; transition: all 0.2s ease;">
                    <div class="form-hint" id="qty-hint" style="font-size: 0.75rem; color: #4a4a4a; margin-top: 6px;">
                        <i class="fas fa-info-circle" style="font-size: 10px;"></i> Nombre d'unités à traiter
                    </div>
                    @error('quantity')<div style="color: #dc3545; font-size: 0.8rem; margin-top: 6px;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                </div>

                {{-- Motif --}}
                <div style="margin-bottom: 24px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333333;">Motif / Observation *</label>
                    <textarea name="reason" rows="3" placeholder="Ex: Livraison fournisseur, distribution service RH..." required
                              style="width: 100%; padding: 12px 14px; border: 1.5px solid #e9ecef; border-radius: 12px; font-size: 0.95rem; resize: vertical; transition: all 0.2s ease;">{{ old('reason') }}</textarea>
                    @error('reason')<div style="color: #dc3545; font-size: 0.8rem; margin-top: 6px;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>@enderror
                </div>

                {{-- Référence doc --}}
                <div style="margin-bottom: 24px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333333;">N° Document (optionnel)</label>
                    <input type="text" name="reference_doc" value="{{ old('reference_doc') }}" placeholder="Ex: BL-2025-042, BC-2025-001"
                           style="width: 100%; padding: 12px 14px; border: 1.5px solid #e9ecef; border-radius: 12px; font-size: 0.95rem; transition: all 0.2s ease;">
                    <div class="form-hint" style="font-size: 0.75rem; color: #4a4a4a; margin-top: 6px;">
                        <i class="fas fa-file-alt"></i> Numéro de bon de livraison, commande, etc.
                    </div>
                </div>

                {{-- Prix unitaire --}}
                <div id="price-group" style="margin-bottom: 0; {{ old('type', $type ?? 'in') != 'in' ? 'display: none;' : '' }}">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #333333;">Prix unitaire (FCFA)</label>
                    <input type="number" name="unit_price" value="{{ old('unit_price') }}" min="0" step="1" placeholder="Laisser vide pour utiliser le prix d'achat du produit"
                           style="width: 100%; padding: 12px 14px; border: 1.5px solid #e9ecef; border-radius: 12px; font-size: 0.95rem; transition: all 0.2s ease;">
                    <div class="form-hint" style="font-size: 0.75rem; color: #4a4a4a; margin-top: 6px;">
                        <i class="fas fa-info-circle"></i> Requis uniquement pour les entrées de stock
                    </div>
                </div>

            </div>
        </div>

        <div style="display: flex; gap: 12px; margin-top: 24px;">
            <button type="submit" class="btn-submit" style="background: #00AEEF; border: none; border-radius: 12px; padding: 12px 28px; color: white; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: all 0.2s ease;">
                <i class="fas fa-check-circle" style="margin-right: 8px;"></i> Confirmer le mouvement
            </button>
            <a href="{{ route('movements.index') }}" style="background: white; border: 1.5px solid #e9ecef; border-radius: 12px; padding: 12px 24px; color: #4a4a4a; text-decoration: none; font-weight: 500; transition: all 0.2s ease;">
                <i class="fas fa-times"></i> Annuler
            </a>
        </div>
    </form>
</div>

<style>
    .toggle-btn {
        transition: all 0.2s ease;
    }
    
    .toggle-btn:hover:not(.active) {
        background: #f8fafc;
        border-color: #00AEEF;
        transform: translateY(-1px);
    }
    
    .btn-submit:hover {
        background: #0095d4;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(0, 174, 239, 0.3);
    }
    
    select:focus, input:focus, textarea:focus {
        outline: none;
        border-color: #00AEEF;
        box-shadow: 0 0 0 3px rgba(0, 174, 239, 0.1);
    }
    
    .btn-submit:active {
        transform: translateY(0);
    }
    
    a:hover:not(.btn-submit) {
        background: #f8fafc;
        border-color: #00AEEF;
        transform: translateY(-1px);
    }
</style>

@push('scripts')
<script>
function setType(t) {
    const typeInput = document.getElementById('type-input');
    typeInput.value = t;
    
    const buttons = document.querySelectorAll('.toggle-btn');
    buttons.forEach(btn => {
        btn.classList.remove('active');
        btn.style.background = 'white';
        btn.style.color = '#4a4a4a';
        btn.style.border = '1.5px solid #e9ecef';
    });
    
    let activeBtn = null;
    if (t === 'in') {
        activeBtn = buttons[0];
        activeBtn.style.background = '#00AEEF';
        activeBtn.style.color = 'white';
        activeBtn.style.borderColor = '#00AEEF';
    } else if (t === 'out') {
        activeBtn = buttons[1];
        activeBtn.style.background = '#FF6A00';
        activeBtn.style.color = 'white';
        activeBtn.style.borderColor = '#FF6A00';
    } else {
        activeBtn = buttons[2];
        activeBtn.style.background = '#4a4a4a';
        activeBtn.style.color = 'white';
        activeBtn.style.borderColor = '#4a4a4a';
    }
    activeBtn.classList.add('active');
    
    const priceGroup = document.getElementById('price-group');
    priceGroup.style.display = t === 'in' ? 'block' : 'none';
    
    const qtyLabel = document.getElementById('qty-label');
    const qtyHint = document.getElementById('qty-hint');
    const quantityInput = document.getElementById('quantity');
    
    if (t === 'adjustment') {
        qtyLabel.innerHTML = 'Nouveau stock total *';
        qtyHint.innerHTML = '<i class="fas fa-info-circle"></i> Entrez la nouvelle quantité totale après ajustement';
        quantityInput.min = '0';
    } else {
        qtyLabel.innerHTML = 'Quantité *';
        qtyHint.innerHTML = '<i class="fas fa-info-circle"></i> Nombre d\'unités à ' + (t === 'in' ? 'ajouter' : 'retirer');
        quantityInput.min = '1';
    }
    
    updateStockInfo();
}

function updateStockInfo() {
    const select = document.getElementById('product-select');
    const option = select.options[select.selectedIndex];
    const info = document.getElementById('stock-info');
    const type = document.getElementById('type-input').value;
    
    if (option && option.value) {
        const currentStock = parseFloat(option.dataset.stock);
        const unit = option.dataset.unit;
        const threshold = parseFloat(option.dataset.threshold);
        
        document.getElementById('stock-current').textContent = currentStock;
        document.getElementById('stock-unit').textContent = unit;
        document.getElementById('stock-threshold').textContent = threshold + ' ' + unit;
        
        info.style.display = 'block';
        
        if (type === 'out' && currentStock <= threshold) {
            info.style.background = '#FFF5F5';
            info.style.borderLeftColor = '#dc3545';
        } else {
            info.style.background = '#FFF8F0';
            info.style.borderLeftColor = '#FF6A00';
        }
    } else {
        info.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const defaultType = document.getElementById('type-input').value;
    setType(defaultType);
    updateStockInfo();
    
    const quantityInput = document.getElementById('quantity');
    const typeInput = document.getElementById('type-input');
    const productSelect = document.getElementById('product-select');
    
    quantityInput.addEventListener('change', function() {
        if (typeInput.value === 'out') {
            const option = productSelect.options[productSelect.selectedIndex];
            if (option && option.value) {
                const currentStock = parseFloat(option.dataset.stock);
                const quantity = parseFloat(this.value);
                if (quantity > currentStock) {
                    this.setCustomValidity('La quantité ne peut pas dépasser le stock disponible (' + currentStock + ' ' + option.dataset.unit + ')');
                } else {
                    this.setCustomValidity('');
                }
            }
        } else {
            this.setCustomValidity('');
        }
    });
});
</script>
@endpush
@endsection