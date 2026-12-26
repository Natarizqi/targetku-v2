<script>
document.addEventListener('DOMContentLoaded', () => {
    const chartEl = document.getElementById('dashboard_proker_chart');
    if (!chartEl || typeof ApexCharts === 'undefined') return;

    const getThemeConfig = () => {
        const isDark = document.documentElement.classList.contains('dark');
        return {
            isDark,
            labelColor: isDark ? '#7F8FAD' : '#6B7894',
            gridColor: isDark ? 'rgba(36, 49, 78, 0.7)' : 'rgba(226, 231, 240, 0.9)',
            colors: isDark
                ? ['#5E81D6', '#34D399', '#F5B818', '#64748B']
                : ['#283860', '#15803D', '#F5B818', '#94A3B8'],
        };
    };

    const t = getThemeConfig();
    const chart = new ApexCharts(chartEl, {
        chart: {
            type: 'bar',
            height: 250,
            toolbar: { show: false },
            fontFamily: 'Inter, sans-serif',
            background: 'transparent',
        },
        series: [{
            name: 'Jumlah Program Kerja',
            data: [{{ $berjalan }}, {{ $selesai }}, {{ $pending }}, {{ $tidakAktif }}],
        }],
        xaxis: {
            categories: ['Berjalan', 'Selesai', 'Pending', 'Tidak Aktif'],
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: {
                style: { fontSize: '12px', colors: t.labelColor },
            },
        },
        yaxis: {
            labels: {
                style: { fontSize: '12px', colors: t.labelColor },
                formatter: (val) => Math.round(val),
            },
        },
        plotOptions: {
            bar: {
                borderRadius: 6,
                columnWidth: '42%',
                distributed: true,
            },
        },
        colors: t.colors,
        legend: { show: false },
        dataLabels: { enabled: false },
        tooltip: {
            theme: t.isDark ? 'dark' : 'light',
            y: {
                formatter: (val) => `${val} program kerja`,
            },
        },
        grid: {
            borderColor: t.gridColor,
            strokeDashArray: 4,
        },
    });

    chart.render();

    const observer = new MutationObserver(() => {
        const next = getThemeConfig();
        chart.updateOptions({
            colors: next.colors,
            xaxis: { labels: { style: { colors: next.labelColor } } },
            yaxis: { labels: { style: { colors: next.labelColor } } },
            grid: { borderColor: next.gridColor },
            tooltip: { theme: next.isDark ? 'dark' : 'light' },
        }, false, false);
    });
    observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
});
</script>
