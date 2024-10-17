<div wire:ignore.self class="col-lg-8 d-flex align-items-stretch">
    <div class="card w-100 overflow-hidden">
    <div class="card-body">
        <div class="d-flex align-items-center">
          <div>
              <h5 class="card-title fw-semibold">Occupancy Statistics</h5>                        
          </div>
        </div>
    </div>
    <div id="salary" class="mb-7 pb-8 mx-n4"></div>
    </div>
</div>

@push('scripts')
<script src="{{asset('assets/libs/apexcharts/dist/apexcharts.min.js')}}"></script>
<script>

    document.addEventListener("DOMContentLoaded", function () {
     var options = {
        series: [
            {
                name: "Yearly Sales",
                data: [20, 15, 30, 25, 10, 15],
            },
        ],

        chart: {
            toolbar: {
                show: false,
            },
            height: 250,
            type: "bar",
            fontFamily: "inherit",
            foreColor: "#adb0bb",
        },
        colors: ["var(--bs-primary-bg-subtle)", "var(--bs-primary-bg-subtle)", "var(--bs-primary)", "var(--bs-primary-bg-subtle)", "var(--bs-primary-bg-subtle)", "var(--bs-primary-bg-subtle)"],
        plotOptions: {
            bar: {
                borderRadius: 5,
                columnWidth: "45%",
                distributed: true,
                endingShape: "rounded",
            },
        },

        dataLabels: {
            enabled: false,
        },
        legend: {
            show: false,
        },
        grid: {
            yaxis: {
                lines: {
                    show: false,
                },
            },
            xaxis: {
                lines: {
                    show: false,
                },
            },
        },
        xaxis: {
            categories: [["Apr"], ["May"], ["June"], ["July"], ["Aug"], ["Sept"]],
            axisBorder: {
                show: false,
            },
            axisTicks: {
                show: false,
            },
        },
        yaxis: {
            labels: {
                show: false,
            },
        },
        tooltip: {
            theme: "dark",
        },
    };

    var chart = new ApexCharts(document.querySelector("#salary"), options);
    chart.render();
})

</script>
@endpush