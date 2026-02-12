@extends('layouts.admin')

@section('content')
<div class="page-header d-print-none mb-4">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title" style="color:#014BAA;">
                    <i class="bi bi-bar-chart-fill me-2"></i> Real-time Quick Count
                </h2>
                <div class="text-muted mt-1">Live monitoring of election results and vote distribution.</div>
            </div>
            
            
        </div>
    </div>
</div>

<div class="modal modal-blur fade" id="resetDataModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-exclamation-triangle text-danger fs-1 mb-2"></i>
                <h3>Are you sure?</h3>
                <div class="text-muted">You are about to <b>reset all votes data</b>. This action is permanent and cannot be recovered.</div>
            </div>
            <div class="modal-footer">
                <div class="w-100">
                    <div class="row">
                        <div class="col">
                            <button type="button" class="btn w-100" data-bs-dismiss="modal">Cancel</button>
                        </div>
                        <div class="col">
                            <form action="{{ route('voters.deleteAll') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">Reset All</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row row-cards mb-4">
    <div class="col-sm-6 col-lg-4">
        <div class="card card-sm border-0 shadow-sm bg-primary text-primary-fg">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="bg-white-lt text-white avatar shadow">
                            <i class="bi bi-envelope-check-fill fs-2"></i>
                        </span>
                    </div>
                    <div class="col">
                        <div class="font-weight-medium">Total Votes Received</div>
                        <div class="text-white h1 mb-0 fw-bold">{{ $totalVotes }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row row-cards">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-bottom">
                <h3 class="card-title">Vote Distribution Graph</h3>
            </div>
            <div class="card-body">
                <div id="chart" style="min-height: 400px;"></div>
            </div>
        </div>
    </div>
</div>

            <div class="col-auto ms-auto d-print-none mt-3 ">
                <div class="btn-list justify-content-end">
                    <button onclick="window.print()" class="btn btn-teal">
                        <i class="bi bi-printer me-2"></i> Print Report
                    </button>
                    <!-- <form action="{{ route('admin.candidates.reset') }}" method="POST" onsubmit="return confirm('This will erase ALL votes. Are you sure?')">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-2"></i> Reset Data
                        </button>
                    </form> -->
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#resetDataModal" title="Delete">
                        <i class="bi bi-trash"></i> Reset Data
                    </button>
                </div>
            </div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script type="module">
    document.addEventListener('DOMContentLoaded', function() {
        const labelKandidat = @json($names);
        const dataSuara = @json($votes);

        var options = {
            series: [{
                name: 'Total Votes',
                data: dataSuara
            }],
            chart: {
                height: 400,
                type: 'bar',
                fontFamily: 'inherit',
                animations: {
                    enabled: true,
                    easing: 'bounce', 
                    speed: 1000
                },
                toolbar: { show: false }
            },
            // Warna-warna cerah Tabler
            colors: ['#206bc4', '#d63939', '#2fb344', '#f59f00', '#6346d1'],
            plotOptions: {
                bar: {
                    columnWidth: '50%',
                    distributed: true,
                    borderRadius: 10,
                    dataLabels: { position: 'top' }
                }
            },
            dataLabels: {
                enabled: true,
                offsetY: -25,
                style: { 
                    fontSize: '14px',
                    colors: ['#333'] 
                }
            },
            legend: { show: false },
            xaxis: {
                categories: labelKandidat,
                labels: { 
                    style: { 
                        fontWeight: 600,
                        fontSize: '12px'
                    } 
                },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                labels: {
                    style: { colors: '#616876' }
                }
            },
            grid: {
                strokeDashArray: 4,
            },
            tooltip: {
                theme: 'dark',
                y: {
                    formatter: function(val) { return val + " Votes" }
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();
    });
</script>
@endsection