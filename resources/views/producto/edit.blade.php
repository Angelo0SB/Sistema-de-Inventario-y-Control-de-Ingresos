@extends('plantilla.app')
@section('contenido')
<div class="app-content mt-3">
    <!--begin::Container-->
    <div class="container-fluid">
        <!--begin::Row-->
        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header">
                        <h3 class="card-title">Productos</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <form method="post" action="{{route('productos.update', ['producto'=>$registro])}}">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="nombre">Nombre</label>
                                        <input type="text" class="form-control" name="nombre"
                                            placeholder="Ingrese nombre" required value="{{$registro->nombre}}">
                                        @error('nombre')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="codigo">Código</label>
                                        <input type="text" class="form-control" name="codigo"
                                            placeholder="Ingrese código" required value="{{$registro->codigo}}">
                                        @error('codigo')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="descripcion">Descripción</label>
                                        <input type="text" class="form-control" name="descripcion"
                                            placeholder="Ingrese descripción" required value="{{$registro->descripcion}}">
                                        @error('descripcion')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="categoria_id">Categoría</label>
                                        <select name="categoria_id" class="form-control">
                                            @foreach($categorias as $cat)
                                                @if($registro->categoria->id == $cat->id)
                                                <option value="{{$cat->id}}" selected>{{$cat->nombre}}</option>
                                                @else
                                                <option value="{{$cat->id}}">{{$cat->nombre}}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        @error('categoria_id')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="precio_venta">Precio Venta</label>
                                        <input type="text" class="form-control" name="precio_venta"
                                            placeholder="Ingrese precio venta" required value="{{$registro->precio_venta}}">
                                        @error('precio_venta')
                                        <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 mt-2">
                                <div class="form-group">
                                    <button class="btn btn-primary" type="submit">Guardar</button>
                                    <button class="btn btn-secondary" type="reset">Cancelar</button>
                                </div>
                            </div>

                        </form>


                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer clearfix">
                        <a href="{{route('productos.index')}}">Regresar</a>
                    </div>
                </div>
                <!-- /.card -->
            </div>
        </div>
        <!--end::Row-->
    </div>
    <!--end::Container-->
</div>
@endsection
@push('scripts')
<script>
document.getElementById("liAlmacen").classList.add("menu-open");
document.getElementById("aProducto").classList.add("active");
</script>
@endpush