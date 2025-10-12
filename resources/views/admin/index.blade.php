@extends('layout.admin.Master')

@section('title', 'Dashboard - Jaipur Jazbaa Admin')

@section('description', 'Admin dashboard for managing Jaipur Jazbaa e-commerce platform')

@section('content')
<div class="tf-section-2 mb-30">
    <div class="flex gap20 flex-wrap-mobile">
        <div class="w-full">
            <div class="wg-chart-default mb-20">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap14">
                        <div class="image ic-bg">
                            <i class="icon-shopping-bag"></i>
                        </div>
                        <div>
                            <div class="body-text mb-2">Total Orders</div>
                            <h4>{{count($orders)}}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="wg-chart-default mb-20">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap14">
                        <div class="image ic-bg">
                            <i class="icon-dollar-sign"></i>
                        </div>
                        <div>
                            <div class="body-text mb-2">Total Amount</div>
                        <h4>₹{{ number_format($orders->sum('total_amount'), 2) }}</h4>

                        </div>
                    </div>
                </div>
            </div>

            <div class="wg-chart-default mb-20">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap14">
                        <div class="image ic-bg">
                            <i class="icon-shopping-bag"></i>
                        </div>
                        <div>
                            <div class="body-text mb-2">Pending Orders</div>
                            <h4>{{$pendingOrdersCount}}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="wg-chart-default">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap14">
                        <div class="image ic-bg">
                            <i class="icon-dollar-sign"></i>
                        </div>
                        <div>
                            <div class="body-text mb-2">Pending Orders Amount</div>
                            <h4>{{$pendingTotal}}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full">
            <div class="wg-chart-default mb-20">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap14">
                        <div class="image ic-bg">
                            <i class="icon-shopping-bag"></i>
                        </div>
                        <div>
                            <div class="body-text mb-2">Delivered Orders</div>
                            <h4>0</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="wg-chart-default mb-20">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap14">
                        <div class="image ic-bg">
                            <i class="icon-dollar-sign"></i>
                        </div>
                        <div>
                            <div class="body-text mb-2">Delivered Orders Amount</div>
                            <h4>₹0.00</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="wg-chart-default mb-20">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap14">
                        <div class="image ic-bg">
                            <i class="icon-shopping-bag"></i>
                        </div>
                        <div>
                            <div class="body-text mb-2">Canceled Orders</div>
                            <h4>{{$cancelledOrdersCount}}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="wg-chart-default">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap14">
                        <div class="image ic-bg">
                            <i class="icon-dollar-sign"></i>
                        </div>
                        <div>
                            <div class="body-text mb-2">Canceled Orders Amount</div>
                            <h4>₹{{$cancelledTotal}}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>

@endsection

@section('additional_js')
<script>
    (function ($) {
        var tfLineChart = (function () {
            var chartBar = function () {
                var options = {
                    series: [{
                        name: 'Total',
                        data: [0.00, 0.00, 0.00, 0.00, 0.00, 18735, 15900, 0.00, 0.00, 0.00, 0.00, 21900]
                    }, {
                        name: 'Pending',
                        data: [0.00, 0.00, 0.00, 0.00, 0.00, 18735, 15900, 0.00, 0.00, 0.00, 0.00, 21900]
                    },
                    {
                        name: 'Delivered',
                        data: [0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00]
                    }, {
                        name: 'Canceled',
                        data: [0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00]
                    }],
                    chart: {
                        type: 'bar',
                        height: 325,
                        toolbar: {
                            show: false,
                        },
                    },
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: '10px',
                            endingShape: 'rounded'
                        },
                    },
                    dataLabels: {
                        enabled: false
                    },
                    legend: {
                        show: false,
                    },
                    colors: ['#2377FC', '#FFA500', '#078407', '#FF0000'],
                    stroke: {
                        show: false,
                    },
                    xaxis: {
                        labels: {
                            style: {
                                colors: '#212529',
                            },
                        },
                        categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    },
                    yaxis: {
                        show: false,
                    },
                    fill: {
                        opacity: 1
                    },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return "₹ " + val + ""
                            }
                        }
                    }
                };

                chart = new ApexCharts(
                    document.querySelector("#line-chart-8"),
                    options
                );
                if ($("#line-chart-8").length > 0) {
                    chart.render();
                }
            };

            return {
                init: function () { },
                load: function () {
                    chartBar();
                },
                resize: function () { },
            };
        })();

        jQuery(document).ready(function () { });

        jQuery(window).on("load", function () {
            tfLineChart.load();
        });

        jQuery(window).on("resize", function () { });
    })(jQuery);
</script>
@endsection
