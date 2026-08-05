@extends('core::layouts.master')

@section('title')
    {{ trans_choice('dashboard::general.dashboard',1) }}
@endsection

@section('styles')
<style>


    .dashboard-card{
        border-radius: 16px;
        overflow: hidden;
        transition: 0.3s;
        border: 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }

    .dashboard-card:hover{
        transform: translateY(-2px);
    }

    .info-box{
        min-height: 110px;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }

    .info-box-icon{
        width: 85px;
        font-size: 28px;
    }

    .info-box-content{
        padding: 15px;
    }

    .info-box-text{
        font-size: 15px;
        font-weight: 600;
        padding: 10px;
        margin-bottom: 8px;
    }

    .info-box-number{
        font-size: 24px;
        font-weight: bold;
    }

    .chart-card{
        border-radius: 16px;
        border: 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }

    .chart-card .card-header{
        background: white;
        border-bottom: 1px solid #eee;
        font-weight: bold;
    }

    .chart-wrapper{
        position: relative;
        height: 350px;
        width: 100%;
    }

    @media(max-width: 768px){

        .info-box{
            min-height: 90px;
        }

        .info-box-icon{
            width: 65px;
            font-size: 22px;
        }

        .info-box-number{
            font-size: 18px;
        }

        .chart-wrapper{
            height: 280px;
        }
    }
</style>
@stop

@section('content')

<section class="content-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <h4 class="mb-2">
                {{ trans_choice('dashboard::general.dashboard',1) }}
            </h4>

            <div style="min-width:250px;" class="mb-2">
                <label class="font-weight-bold">
                    {{ trans_choice('loan::general.date', 1) }}
                </label>

                <flat-pickr
                    v-model="endDate"
                    v-on:input="onDateChange"
                    class="form-control">
                </flat-pickr>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div id="app">

        <!-- STATISTICS -->
        <div class="row">

            <!-- TOTAL PACKAGE -->
            <div class="col-lg-3 col-md-6 col-12">
                <div class="info-box">
                    <span class="info-box-icon bg-info elevation-1">
                        <i class="fas fa-boxes"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text">{{ trans_choice('dashboard::general.total_delivery',1) }}</span>
                        <span class="info-box-number">@{{ package_all }}</span>
                    </div>
                </div>
            </div>

            <!-- SUCCESS -->
            <div class="col-lg-3 col-md-6 col-12">
                <div class="info-box">
                    <span class="info-box-icon bg-success elevation-1">
                        <i class="fas fa-check-circle"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text">{{ trans_choice('dashboard::general.total_delivery_completed',1) }}</span>
                        <span class="info-box-number">@{{ packagesuccess }}</span>
                    </div>
                </div>
            </div>

            <!-- DELIVERY -->
            <div class="col-lg-3 col-md-6 col-12">
                <div class="info-box">
                    <span class="info-box-icon bg-warning elevation-1">
                        <i class="fas fa-truck"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text">{{ trans_choice('dashboard::general.total_inprogress',1) }}</span>
                        <span class="info-box-number">@{{ packagedelivery }}</span>
                    </div>
                </div>
            </div>

            <!-- CANCEL -->
            <div class="col-lg-3 col-md-6 col-12">
                <div class="info-box">
                    <span class="info-box-icon bg-danger elevation-1">
                        <i class="fas fa-times-circle"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text">{{ trans_choice('dashboard::general.total_delivery_return',1) }}</span>
                        <span class="info-box-number">@{{ packageCancel }}</span>
                    </div>
                </div>
            </div>

            <!-- RETURN -->
            <div class="col-lg-3 col-md-6 col-12">
                <div class="info-box">
                    <span class="info-box-icon bg-secondary elevation-1">
                        <i class="fas fa-undo"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text">{{ trans_choice('dashboard::general.total_delivery_canceled',1) }}</span>
                        <span class="info-box-number">@{{ packagereturn }}</span>
                    </div>
                </div>
            </div>

            <!-- SERVICE FEE -->
            <div class="col-lg-3 col-md-6 col-12">
                <div class="info-box">
                    <span class="info-box-icon bg-primary elevation-1">
                        <i class="fas fa-dollar-sign"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text">{{ trans_choice('dashboard::general.total_delivery_fee',1) }}</span>
                        <span class="info-box-number">$ @{{ servicefee }}</span>
                    </div>
                </div>
            </div>

            <!-- USD -->
            <div class="col-lg-3 col-md-6 col-12">
                <div class="info-box">
                    <span class="info-box-icon bg-success elevation-1">
                        <i class="fas fa-money-bill-wave"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text">{{ trans_choice('dashboard::general.payment_collected',1) }} USD</span>
                        <span class="info-box-number">$ @{{ amountusd }}</span>
                    </div>
                </div>
            </div>

            <!-- KHR -->
            <div class="col-lg-3 col-md-6 col-12">
                <div class="info-box">
                    <span class="info-box-icon bg-info elevation-1">
                        <i class="fas fa-money-bill"></i>
                    </span>

                    <div class="info-box-content">
                        <span class="info-box-text">{{ trans_choice('dashboard::general.payment_collected',1) }} KHR</span>
                        <span class="info-box-number">៛ @{{ amountkhr }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- CHARTS -->
        <div class="row">

            <!-- PIE CHART -->
            <div class="col-lg-4 col-md-12 mb-4">
                <div class="card chart-card">
                    <div class="card-header">
                        {{ trans_choice('dashboard::general.income_vs_expense',1) }}
                    </div>

                    <div class="card-body">
                        <div class="chart-wrapper">
                            <canvas id="incomeExpenseChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DRIVER -->
            <div class="col-lg-8 col-md-12 mb-4">
                <div class="card chart-card">
                    <div class="card-header">
                        {{ trans_choice('dashboard::general.driver_earnings', 1) }}
                    </div>

                    <div class="card-body">
                        <div class="chart-wrapper">
                           <canvas id="driverEarningChart" 
                                    :data-labels="JSON.stringify(chartLabels)" 
                                    :data-earnings="JSON.stringify(chartDataDriver)">
                            </canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CUSTOMER -->
            <div class="col-lg-12">
                <div class="card chart-card">
                    <div class="card-header">
                        {{ trans_choice('dashboard::general.customer_income', 1) }}
                    </div>

                    <div class="card-body">
                        <div class="chart-wrapper">
                            <canvas id="customerIncomeChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

@endsection

@section('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// 1. Declare chart instances globally so .destroy() can access them safely across Axios requests
let incomeExpenseChart = null;
let driverEarningChart = null;
let customerIncomeChart = null;

var app = new Vue({
    el: '#app',

    data: {
        endDate: "{{ old('endDate', date('Y-m-d')) }}",

        package_all: "{{ old('package_all', $driverlist ? $driverlist->package_all : 0) }}",
        packagesuccess: "{{ old('packagesuccess', $driverlist ? $driverlist->package_success : 0) }}",
        packagedelivery: "{{ old('packagedelivery', $driverlist ? $driverlist->package_delivery : 0) }}",
        packageCancel: "{{ old('packageCancel', $driverlist ? $driverlist->package_Cancel : 0) }}",
        packagereturn: "{{ old('packagereturn', $driverlist ? $driverlist->package_return : 0) }}",

        servicefee: "{{ old('servicefee', $serviceFee ? $serviceFee->service_fee : 0) }}",
        amountusd: "{{ old('amountusd', $Amount ? $Amount->amount_usd : 0) }}",
        amountkhr: "{{ old('amountkhr', $Amount ? $Amount->amount_khr : 0) }}",

        // បញ្ចូលជើងទម្រទិន្នន័យសម្រាប់គូរក្រាហ្វិក (បានបន្ថែមសញ្ញាក្បៀសត្រឹមត្រូវ)
        chartLabels: @json($chartLabels ?? []),
        chartDataDriver: @json($chartDatadriver ?? []),
        chartLabelsClient: @json($chartLabelsClient ?? []),
        chartDataclient: @json($chartDataclient ?? [])
    },

    mounted() {
        this.renderCharts();
    },

    methods: {
        onDateChange() {
            axios.get('dashboard/get_dashboard', {
                params: {
                    end_date: this.endDate
                }
            })
            .then((response) => {
                let d = response.data;

                this.package_all = d.driverlist.package_all ?? 0;
                this.packagesuccess = d.driverlist.package_success ?? 0;
                this.packagedelivery = d.driverlist.package_delivery ?? 0;
                this.packageCancel = d.driverlist.package_Cancel ?? 0;
                this.packagereturn = d.driverlist.package_return ?? 0;

                this.servicefee = d.serviceFee?.service_fee ?? 0;
                this.amountusd = d.amount?.amount_usd ?? 0;
                this.amountkhr = d.amount?.amount_khr ?? 0;

              
              
                this.chartLabels = d.chartLabels ?? [];
                this.chartDataDriver = d.chartDatadriver ?? []; 
                this.chartLabelsClient = d.chartLabelsClient ?? [];
                this.chartDataclient = d.chartDataclient ?? []; 
                this.renderCharts();

                    
            });
        },

        renderCharts() {
            // 1. Destroy old charts
            if (incomeExpenseChart) incomeExpenseChart.destroy();
            if (driverEarningChart) driverEarningChart.destroy();
            if (customerIncomeChart) customerIncomeChart.destroy();

            // 2. PIE CHART
            incomeExpenseChart = new Chart(
                document.getElementById('incomeExpenseChart'),
                {
                    type: 'doughnut',
                    data: {
                        labels: ['Income', 'Expense'],
                        datasets: [{
                            data: [12000, 5000],
                            backgroundColor: ['#28a745', '#dc3545']
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                }
            );

            // 3. DRIVER MONTHLY EARNINGS CHART
            const driverCanvas = document.getElementById('driverEarningChart');
            if (driverCanvas) {
                driverEarningChart = new Chart(
                    driverCanvas,
                    {
                        type: 'bar', 
                        data: {
                            labels: this.chartLabels, 
                            datasets: [{
                                label: 'Earnings ($)', 
                                data: this.chartDataDriver,
                                backgroundColor: '#17A2B8', 
                                borderRadius: 8             
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true 
                                }
                            }
                        }
                    }
                );
            }

            // 4. CUSTOMER CHART
            const customerCanvas = document.getElementById('customerIncomeChart');
            if (customerCanvas) {
                customerIncomeChart = new Chart(
                        customerCanvas,
                        {
                            type: 'line',
                            data: {
                                labels: this.chartLabelsClient, 
                                datasets: [{
                                    label: 'Income ($)',
                                    data: this.chartDataclient, 
                                    borderColor: '#3E3C87',               
                                    backgroundColor: 'rgba(62, 60, 135, 0.15)', 
                                    fill: true,                            
                                    tension: 0.4,                          
                                    borderWidth: 3,                       
                                    
                                   
                                    pointRadius: 6,                    
                                    pointHoverRadius: 8,                   
                                    pointBackgroundColor: '#3E3C87',       
                                    pointBorderColor: '#3E3C87',           
                                    pointBorderWidth: 2                    
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        display: true,                     
                                        position: 'top'
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,                 
                                        grid: {
                                            color: 'rgba(0, 0, 0, 0.05)'   
                                        }
                                    },
                                    x: {
                                        grid: {
                                            display: false                
                                        }
                                    }
                                }
                            }
                        }
                    );
            }
        } // end of renderCharts
    } // end of methods
});
</script>
@endsection