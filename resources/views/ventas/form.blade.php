<div class="mb-3">
    <label>Cliente</label>
    <select name="cliente_id" 
            class="form-control @error('cliente_id') is-invalid @enderror">
        <option value="">Seleccione un cliente</option>

        @foreach ($clientes as $cliente)
            <option value="{{ $cliente->id }}"
                {{ old('cliente_id', $venta->cliente_id ?? '') == $cliente->id ? 'selected' : '' }}>
                {{ $cliente->nombre }}
            </option>
        @endforeach
    </select>

    @error('cliente_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label>Monto</label>
    <input type="text" name="monto" id="monto" class="form-control" value="{{ old('monto', $venta->monto ?? '') }}">
</div>

<script>
document.getElementById('monto').addEventListener('input', function(e) {
    let value = e.target.value.replace(/[^0-9]/g, '');
    if (value === '') {
        e.target.value = '';
        return;
    }
    value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    e.target.value = value;
});

document.querySelector('form').addEventListener('submit', function(e) {
    var montoInput = document.getElementById('monto');
    if (montoInput) {
        var raw = montoInput.value.replace(/\./g, '');
        montoInput.value = raw;
    }
});
</script>

<div class="mb-3">
    <label>Fecha</label>
    <input type="date" name="fecha" 
           class="form-control @error('fecha') is-invalid @enderror"
           value="{{ old('fecha', $venta->fecha ?? '') }}">

    @error('fecha')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label>Estado</label>
    <select name="estado" 
            class="form-control @error('estado') is-invalid @enderror">
        <option value="pendiente" {{ old('estado', $venta->estado ?? '') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
        <option value="pagada" {{ old('estado', $venta->estado ?? '') == 'pagada' ? 'selected' : '' }}>Pagada</option>
        <option value="cancelada" {{ old('estado', $venta->estado ?? '') == 'cancelada' ? 'selected' : '' }}>Cancelada</option>
    </select>

    @error('estado')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
