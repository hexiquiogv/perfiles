@extends('layouts.master')

@section('main-content')
<div class="m-2 p-1">
    <div class="card col-md-12 badge badge-light">
        <div class="d-flex justify-content-between mx-2 mt-2 mb-1 col-md-12">
            <div class="h4 pt-2">Ordenes de Servicio - Cotizaciones</div>
            <div class="d-flex justify-content-between col-md-3">
                <div class="d-flex flex-row col-md-11">
                    <span class="p-1 mt-2 h6">Buscar</span>
                    <input type="text" name="search" id="search" class="col-md-10 form-control mt-1">
                </div>
                <div class="d-flex flex-row">
                    <a href="{!! route('mantenimientos.menu') !!}" 
                        class="m-2 p-1 badge-info z-depth-2">
                        <i class="fa fa-undo fa-2x" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="card-block">            
        <div id="table-container" class="p-3 col-md-12">
            <table class="table table-striped col-md-12" cellspacing="0" 
            id="mantenimientos_table" data-form="deleteForm">
                <thead class="">
                    <tr>
                        <th>Id</th>                        
                        <th>UUID</th>

                        <th>Folio</th>                        
                        <th>Unidad</th>
                        <th>Tipo Vehiculo</th>
                        <th>Marca</th>
                        <th>Linea</th>
                        <th>Placas</th>

                        <th>Empresa</th>
                        <th>Sucursal</th>
                        <th>Area</th>
                        <th>Chofer</th>

                        <th>Servicio(s)</th>

                        <th>Fecha Reporte</th>
                        <th>Fecha Estatus</th>
                        
                        <th>Estatus</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts2')
    <script type="text/javascript">
        $(document).ready(function(){
            var mantenimientos_table = $('#mantenimientos_table').DataTable({
                responsive: !0,
                select: !0,
                searching: true,
                processing: true,
                serverSide: false,
                dom: '<"d-flex flex-row-reverse">t<"d-flex justify-content-between" ip>r',
                ajax: {
                        url: "{!! route('cotizaciones.list') !!}",
                },
                
                //scrollX: false,
                columns: [
                    {data:'id', name:'id', searchable:false, orderable:true, width:'8%'},
                    {data:'uuid', name:'uuid', orderable:false, visible:false},

                    {data:'folio', name:'folio'},
                    {data:'vehiculo.no_economico', name:'vehiculo.no_economico'},
                    {data:'vehiculo.tipo_vehiculo.name', name:'vehiculo.tipo_vehiculo.name', class:'text-capitalize'},
                    {data:'vehiculo.marca.name', name:'vehiculo.marca.name', class:'text-capitalize'},
                    {data:'vehiculo.linea.name', name:'vehiculo.linea.name', class:'text-capitalize'},
                    {data:'vehiculo.placa', name:'vehiculo.placa', class:'text-uppercase'},

                    {data:'vehiculo.empresa.name', name:'vehiculo.empresa.name', class:'text-uppercase'},
                    {data:'vehiculo.sucursal.name', name:'vehiculo.sucursal.name', class:'text-uppercase'},
                    {data:'vehiculo.area.name', name:'vehiculo.area.name', class:'text-uppercase'},
                    {data:'fullname', name:'fullname', class:'text-uppercase', orderable:true, visible:true},

                    {data:'servicios', name:'servicios', class:'text-capitalize'},
                    
                    {data:'fecha_reporte', name:'fecha_reporte',
                            width:'12%',
                            render: function(data,style,row,meta){
                                if (data == null) return "";
                                return data.substring(0,10);
                            }
                        },
                    {data:'fecha_estatus', name:'fecha_estatus',
                            width:'12%',
                            render: function(data,style,row,meta){
                                if (data == null) return "";
                                return data.substring(0,10);
                            }
                        },
                    
                    {data:'estatus.name', name:'estatus.name', class:'text-uppercase'},
                    {data: 'acciones', name:'acciones', searchable:false, orderable:false,
                        width:'15%',
                        render: function(data,style,row,meta){
                             return $("<div/>").html(data).text();
                        }
                    }
                ],
                order: [ 0, "desc" ]
            });
        });

        $("#search").on('keyup', function() {
            $("#mantenimientos_table").DataTable().search( this.value ).draw();
        });
    </script>
@endpush