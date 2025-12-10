<div class="mb-3">
    <label>Nombre:</label>
    <input type="text" name="nombre" 
           class="form-control @error('nombre') is-invalid @enderror"
           value="{{ old('nombre', $cliente->nombre ?? '') }}" required>

    @error('nombre')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label>RUT</label>
    <input type="text" name="rut" id="rut" class="form-control" maxlength="12" value="{{ old('rut', $cliente->rut ?? '') }}">
</div>

<script>
function formatRut(rut) {
    rut = rut.replace(/[^\dkK]/g, '').replace(/^0+/, '');
    if (rut.length <= 1) return rut;
    let body = rut.slice(0, -1);
    let dv = rut.slice(-1);
    body = body.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    return body + '-' + dv;
}

document.getElementById('rut').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\./g, '').replace(/-/g, '');
    e.target.value = formatRut(value);
});
</script>

<div class="mb-3">
    <label>Correo:</label>
    <input type="email" name="correo"
           class="form-control @error('correo') is-invalid @enderror"
           value="{{ old('correo', $cliente->correo ?? '') }}">

    @error('correo')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label>Teléfono</label>
    <input type="text" name="telefono" id="telefono" class="form-control" maxlength="12" value="{{ old('telefono', $cliente->telefono ?? '+569') }}">
</div>

<script>
document.getElementById('telefono').addEventListener('input', function(e) {
    let value = e.target.value;

    // Forzar el prefijo +569
    if (!value.startsWith('+569')) {
        value = '+569' + value.replace(/^\+569/, '');
    }

    // Solo números después de +569 y máximo 8 dígitos
    let rest = value.slice(4).replace(/\D/g, '').slice(0,8);
    e.target.value = '+569' + rest;
});
</script>


<div class="mb-3">
    <label>Rubro</label>
    <select name="rubro" class="form-control">
        <option value="">Seleccione un rubro</option>
        <option value="Comercio" {{ old('rubro', $cliente->rubro ?? '') == 'Comercio' ? 'selected' : '' }}>Comercio</option>
        <option value="Servicios" {{ old('rubro', $cliente->rubro ?? '') == 'Servicios' ? 'selected' : '' }}>Servicios</option>
        <option value="Industria" {{ old('rubro', $cliente->rubro ?? '') == 'Industria' ? 'selected' : '' }}>Industria</option>
        <option value="Agricultura" {{ old('rubro', $cliente->rubro ?? '') == 'Agricultura' ? 'selected' : '' }}>Agricultura</option>
        <option value="Construcción" {{ old('rubro', $cliente->rubro ?? '') == 'Construcción' ? 'selected' : '' }}>Construcción</option>
        <!-- Agrega más rubros según lo que necesites -->
    </select>
</div>
