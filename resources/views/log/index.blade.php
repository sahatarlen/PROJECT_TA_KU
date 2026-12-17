<div class="col-lg-12">
    {{-- Memeriksa apakah variabel $logs ada dan memiliki konten --}}
    @if (isset($logs))

        <div class="mb-4 d-flex gap-3 align-items-center">
            <label for="range" class="form-label mb-0">Periode:</label>
            <select id="range" class="form-select" style="width:auto;">
                <option value="all">Semua</option>
                <option value="today">Hari Ini</option>
                <option value="week">Minggu Ini</option>
                <option value="month" selected>Bulan Ini</option>
                <option value="year">Tahun Ini</option>
                <option value="custom">Pilih Tanggal</option>
            </select>
            <input type="date" id="start" class="form-control" style="width:auto; display:none;" />
            <input type="date" id="end" class="form-control" style="width:auto; display:none;" />
            <button id="print-filter" class="btn btn-outline-secondary">Cetak</button>
            <div class="ms-auto">Auto-refresh: <input id="logs-autorefresh" type="checkbox" checked></div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Total Akses</h5>
                        <p id="totalAkses" class="card-text display-4">{{ $totalAkses }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Akses Diberikan</h5>
                        <p id="aksesGranted" class="card-text display-4 text-success">{{ $aksesGranted }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Akses Ditolak</h5>
                        <p id="aksesDenied" class="card-text display-4 text-danger">{{ $aksesDenied }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-4 text-center">
            <h5 id="current-time">Waktu Sekarang: Memuat...</h5>
        </div>

        {{-- DataTables CSS/JS --}}
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

        <div class="table-responsive">
            <table id="logsTable" class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">ID Jari</th>
                        <th scope="col">Status</th>
                        <th scope="col">Waktu Akses</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        <script>
            function formatParams(params){
                return Object.keys(params).map(k=>encodeURIComponent(k)+'='+encodeURIComponent(params[k])).join('&');
            }

            let table = null;
            function initTable(){
                if(table) table.destroy();
                table = $('#logsTable').DataTable({
                    ajax: {
                        url: '/logs/json',
                        data: function(d){
                            const range = $('#range').val();
                            const start = $('#start').val();
                            const end = $('#end').val();
                            return { range, start, end };
                        },
                        dataSrc: 'data'
                    },
                    columns: [
                        { data: 'id' },
                        { data: 'finger' },
                        { data: 'status', render: function(data){ return data=='GRANTED'?'<span class="badge text-bg-success">Akses Diberikan</span>':'<span class="badge text-bg-danger">Akses Ditolak</span>'; } },
                        { data: 'created_at' }
                    ],
                    pageLength: 10,
                    dom: 'Bfrtip',
                    buttons: [ 'copy', 'csv', 'excel', 'pdf', 'print' ],
                    language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' }
                });
            }

            $(document).ready(function(){
                initTable();

                $('#range').on('change', function(){
                    if(this.value === 'custom'){
                        $('#start,#end').show();
                    }else{
                        $('#start,#end').hide();
                    }
                    refreshAll();
                });

                $('#start,#end').on('change', refreshAll);

                $('#print-filter').on('click', function(){
                    const params = { range: $('#range').val(), start: $('#start').val(), end: $('#end').val() };
                    const url = '/logs/print?'+formatParams(params);
                    window.open(url, '_blank');
                });

                // Auto-refresh
                let timer = null;
                function setAuto(enabled){
                    if(timer) clearInterval(timer);
                    if(enabled) timer = setInterval(function(){ table.ajax.reload(null, false); fetchSummary(); }, 15000);
                }
                $('#logs-autorefresh').on('change', function(){ setAuto(this.checked); });
                setAuto($('#logs-autorefresh').is(':checked'));

                // Update time
                function updateTime(){ const now=new Date(); $('#current-time').text('Waktu Sekarang: '+now.toLocaleString('id-ID')); }
                setInterval(updateTime,1000); updateTime();

                // Summary fetch
                async function fetchSummary(){
                    const params = { range: $('#range').val(), start: $('#start').val(), end: $('#end').val() };
                    const res = await fetch('/logs/summary?'+formatParams(params));
                    if(res.ok){
                        const json = await res.json();
                        $('#totalAkses').text(json.total || 0);
                        $('#aksesGranted').text(json.granted || 0);
                        $('#aksesDenied').text(json.denied || 0);
                    }
                }

                function refreshAll(){ table.ajax.reload(null,false); fetchSummary(); }
                // initial summary
                fetchSummary();
            });
        </script>

    @else
        <div class="alert alert-warning text-center" role="alert">
            <h4 class="alert-heading">Belum Ada Aktivitas Log</h4>
            <p>Pastikan ESP32 terhubung dan mengirim data, atau cek koneksi database Anda.</p>
        </div>
    @endif
</div>