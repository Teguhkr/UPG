@extends('layouts/layoutMaster')

@section('title', 'Dashboard Admin')

@section('vendor-style')
  @vite(['resources/assets/vendor/libs/apex-charts/apex-charts.scss'])
@endsection

@section('vendor-script')
  @vite(['resources/assets/vendor/libs/apex-charts/apexcharts.js'])
@endsection

@section('content')
<div class="row g-6 mb-6">
  <div class="col-sm-6 col-xl-3">
    <a href="{{ route('admin.articles.index') }}" class="card h-100 text-decoration-none upg-kpi-link">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <span class="text-body-secondary small">Total Artikel</span>
          <h4 class="mb-0 mt-1 fw-bold">{{ number_format($stats['articles']) }}</h4>
          <small class="text-success d-block">{{ number_format($stats['total_article_hits']) }} total dibaca</small>
          <small class="text-primary fw-semibold d-inline-flex align-items-center gap-1 mt-2">
            Kelola artikel <i class="icon-base ti tabler-arrow-right icon-xs"></i>
          </small>
        </div>
        <div class="avatar avatar-md">
          <span class="avatar-initial rounded bg-label-primary"><i class="icon-base ti tabler-news icon-md"></i></span>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-xl-3">
    <a href="{{ route('admin.downloads.index') }}" class="card h-100 text-decoration-none upg-kpi-link">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <span class="text-body-secondary small">Dokumen Unduh</span>
          <h4 class="mb-0 mt-1 fw-bold">{{ number_format($stats['downloads']) }}</h4>
          <small class="text-primary d-block">{{ number_format($stats['total_download_hits']) }} kali diunduh</small>
          <small class="text-primary fw-semibold d-inline-flex align-items-center gap-1 mt-2">
            Kelola dokumen <i class="icon-base ti tabler-arrow-right icon-xs"></i>
          </small>
        </div>
        <div class="avatar avatar-md">
          <span class="avatar-initial rounded bg-label-info"><i class="icon-base ti tabler-download icon-md"></i></span>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-xl-3">
    <a href="{{ route('admin.faqs.index') }}" class="card h-100 text-decoration-none upg-kpi-link">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <span class="text-body-secondary small">FAQ &amp; Contoh Kasus</span>
          <h4 class="mb-0 mt-1 fw-bold">{{ number_format($stats['faqs']) }}</h4>
          <small class="text-body-secondary d-block">{{ number_format($stats['media']) }} item media</small>
          <small class="text-primary fw-semibold d-inline-flex align-items-center gap-1 mt-2">
            Kelola FAQ <i class="icon-base ti tabler-arrow-right icon-xs"></i>
          </small>
        </div>
        <div class="avatar avatar-md">
          <span class="avatar-initial rounded bg-label-warning"><i class="icon-base ti tabler-help-circle icon-md"></i></span>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-xl-3">
    <a href="{{ route('admin.inquiries.index', ['status' => 'baru']) }}" class="card h-100 text-decoration-none upg-kpi-link {{ $stats['new_inquiries'] > 0 ? 'border-danger border-opacity-50' : '' }}">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <span class="text-body-secondary small">Konsultasi Baru</span>
          <h4 class="mb-0 mt-1 fw-bold {{ $stats['new_inquiries'] > 0 ? 'text-danger' : '' }}">{{ number_format($stats['new_inquiries']) }}</h4>
          <small class="text-danger d-block">Perlu ditindaklanjuti</small>
          <small class="text-danger fw-semibold d-inline-flex align-items-center gap-1 mt-2">
            Buka filter Baru <i class="icon-base ti tabler-arrow-right icon-xs"></i>
          </small>
        </div>
        <div class="avatar avatar-md">
          <span class="avatar-initial rounded bg-label-danger"><i class="icon-base ti tabler-mail icon-md"></i></span>
        </div>
      </div>
    </a>
  </div>
</div>

<div class="row g-6">
  <div class="col-lg-7">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Distribusi Artikel per Kategori</h5>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-sm btn-primary">+ Tambah Artikel</a>
      </div>
      <div class="card-body">
        <div id="categoryArticlesChart"></div>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Dokumen Paling Banyak Diunduh</h5>
        <a href="{{ route('admin.downloads.index') }}" class="small">Kelola</a>
      </div>
      <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
          <tbody>
            @foreach($topDownloads as $dl)
              <tr>
                <td class="ps-4">
                  <div class="fw-medium small text-truncate" style="max-width: 240px;">{{ $dl->title }}</div>
                  <small class="text-body-secondary">{{ $dl->category->name ?? '' }}</small>
                </td>
                <td class="text-end pe-4">
                  <span class="badge bg-label-primary">{{ number_format($dl->download_count) }}x</span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Artikel Terbaru Diperbarui</h5>
        <a href="{{ route('admin.articles.index') }}" class="small">Semua Artikel</a>
      </div>
      <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
          <tbody>
            @foreach($recentArticles as $art)
              <tr>
                <td class="ps-4">
                  <a href="{{ route('admin.articles.edit', $art) }}" class="fw-medium text-heading">{{ \Illuminate\Support\Str::limit($art->title, 48) }}</a>
                  <small class="d-block text-body-secondary">{{ $art->category->name ?? '' }}</small>
                </td>
                <td class="text-end pe-4">
                  <span class="badge {{ $art->is_published ? 'bg-label-success' : 'bg-label-secondary' }}">
                    {{ $art->is_published ? 'Terbit' : 'Draft' }}
                  </span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Konsultasi Masuk Terbaru</h5>
        <a href="{{ route('admin.inquiries.index') }}" class="small">Semua Pesan</a>
      </div>
      <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
          <tbody>
            @forelse($recentInquiries as $inq)
              <tr>
                <td class="ps-4">
                  <div class="fw-medium">{{ $inq->subject }}</div>
                  <small class="text-body-secondary">{{ $inq->name }} ({{ $inq->email }})</small>
                </td>
                <td class="text-end pe-4">
                  <span class="badge bg-label-{{ $inq->status === 'selesai' ? 'success' : ($inq->status === 'diproses' ? 'warning' : 'danger') }}">
                    {{ ucfirst($inq->status) }}
                  </span>
                </td>
              </tr>
            @empty
              <tr><td class="text-center py-4 text-body-secondary">Belum ada pesan konsultasi masuk.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const el = document.querySelector('#categoryArticlesChart');
  if (!el || typeof ApexCharts === 'undefined') return;

  const data = @json($categoryChart);
  const buildThemeOptions = () => {
    const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
    const labelColor = isDark ? '#c4d9e8' : '#4a6478';
    const gridColor = isDark ? 'rgba(148, 163, 184, 0.16)' : '#e6eef4';
    return {
      colors: [isDark ? '#5cc4ff' : '#0272bd'],
      xaxis: {
        categories: data.map(i => i.name),
        labels: { style: { colors: labelColor, fontSize: '12px' } },
        axisBorder: { color: gridColor },
        axisTicks: { color: gridColor }
      },
      yaxis: {
        labels: { style: { colors: labelColor, fontSize: '12px' } }
      },
      grid: { borderColor: gridColor },
      dataLabels: { enabled: true, style: { colors: ['#ffffff'] } },
      tooltip: { theme: isDark ? 'dark' : 'light' }
    };
  };

  const chart = new ApexCharts(el, {
    chart: { type: 'bar', height: 290, toolbar: { show: false }, background: 'transparent' },
    series: [{ name: 'Jumlah Artikel', data: data.map(i => i.count) }],
    plotOptions: { bar: { borderRadius: 6, columnWidth: '45%' } },
    ...buildThemeOptions()
  });
  chart.render();

  const observer = new MutationObserver(() => {
    chart.updateOptions(buildThemeOptions(), false, false);
  });
  observer.observe(document.documentElement, { attributes: true, attributeFilter: ['data-bs-theme'] });
});
</script>
@endsection

